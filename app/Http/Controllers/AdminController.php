<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Report;
use App\Models\ReportType;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users(): View
    {
        $users = User::with(['roles', 'department'])->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function createUser(): View
    {
        $departments = Department::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();
        return view('admin.create-user', compact('departments', 'roles'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'department_id' => 'nullable|exists:departments,id',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'department_id' => $request->department_id,
        ]);

        // Sync roles
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        }

        return redirect()->route('admin.users')->with('success', '使用者新增成功');
    }

    public function editUser(User $user): View
    {
        $departments = Department::orderBy('name')->get();
        $roles = Role::orderBy('name')->get();
        return view('admin.edit-user', compact('user', 'departments', 'roles'));
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'department_id' => 'nullable|exists:departments,id',
            'roles' => 'array',
            'roles.*' => 'exists:roles,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
        ]);

        // Sync roles
        if ($request->has('roles')) {
            $user->roles()->sync($request->roles);
        } else {
            $user->roles()->sync([]);
        }

        return redirect()->route('admin.users')->with('success', '使用者更新成功');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', '使用者刪除成功');
    }

    // Report Type Management
    public function reportTypes(): View
    {
        $reportTypes = ReportType::orderBy('name')->paginate(15);
        return view('admin.report-types', compact('reportTypes'));
    }

    public function createReportType(): View
    {
        $departments = Department::orderBy('name')->get();
        return view('admin.create-report-type', compact('departments'));
    }

    public function storeReportType(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|in:yearly,half_yearly,seasonal,bi_monthly,monthly,weekly,irregular',
            'target_departments' => 'array',
            'target_departments.*' => 'exists:departments,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'instructions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        ReportType::create([
            'name' => $request->name,
            'description' => $request->description,
            'frequency' => $request->frequency,
            'target_departments' => $request->target_departments,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'instructions' => $request->instructions,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.report-types')->with('success', '報表類型新增成功');
    }

    public function editReportType(ReportType $reportType): View
    {
        $departments = Department::orderBy('name')->get();
        return view('admin.edit-report-type', compact('reportType', 'departments'));
    }

    public function updateReportType(Request $request, ReportType $reportType): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'frequency' => 'required|in:yearly,half_yearly,seasonal,bi_monthly,monthly,weekly,irregular',
            'target_departments' => 'array',
            'target_departments.*' => 'exists:departments,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
            'instructions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $reportType->update([
            'name' => $request->name,
            'description' => $request->description,
            'frequency' => $request->frequency,
            'target_departments' => $request->target_departments,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'instructions' => $request->instructions,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.report-types')->with('success', '報表類型更新成功');
    }

    public function deleteReportType(ReportType $reportType): RedirectResponse
    {
        if ($reportType->reports()->count() > 0) {
            return redirect()->route('admin.report-types')->with('error', '此報表類型仍有報表資料，無法刪除');
        }

        $reportType->delete();
        return redirect()->route('admin.report-types')->with('success', '報表類型刪除成功');
    }

    // Report Management
    public function reports(): View
    {
        $reports = Report::with(['reportType', 'user', 'department'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.reports', compact('reports'));
    }

    public function showReport(Report $report): View
    {
        return view('admin.show-report', compact('report'));
    }

    public function approveReport(Report $report): RedirectResponse
    {
        $report->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', '報表已核准');
    }

    public function rejectReport(Request $request, Report $report): RedirectResponse
    {
        $request->validate([
            'review_notes' => 'required|string|max:1000',
        ]);

        $report->update([
            'status' => 'rejected',
            'review_notes' => $request->review_notes,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', '報表已否決');
    }

    // User Impersonation
    public function impersonateUser(User $user): RedirectResponse
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(403, '無權限執行此操作');
        }

        // Store the original admin user ID in session
        session(['impersonating' => true, 'original_user' => auth()->id()]);
        
        // Login as the target user
        auth()->login($user);

        return redirect()->route('home')->with('success', "已切換為使用者: {$user->name}");
    }

    public function stopImpersonation(): RedirectResponse
    {
        if (!session('impersonating') || !session('original_user')) {
            return redirect()->route('home');
        }

        // Get the original admin user
        $originalUser = User::find(session('original_user'));
        
        if (!$originalUser) {
            session()->forget(['impersonating', 'original_user']);
            return redirect()->route('login');
        }

        // Clear impersonation session data
        session()->forget(['impersonating', 'original_user']);
        
        // Login back as admin
        auth()->login($originalUser);

        return redirect()->route('admin.users')->with('success', '已返回管理員身分');
    }

    // Report Type Dashboard
    public function reportTypeDashboard(ReportType $reportType): View
    {
        // Get all departments that can submit this report
        $targetDepartmentIds = $reportType->target_departments ?? [];
        
        if (empty($targetDepartmentIds)) {
            // No departments can submit this report
            $departments = collect();
        } else {
            // Get departments with their submission status
            $departments = Department::whereIn('id', $targetDepartmentIds)
                ->withCount(['users as users_count'])
                ->get()
                ->map(function ($dept) use ($reportType) {
                    // Get latest submission for this department
                    $latestReport = Report::where('report_type_id', $reportType->id)
                        ->where('department_id', $dept->id)
                        ->latest('created_at')
                        ->first();
                    
                    // Count total submissions
                    $totalSubmissions = Report::where('report_type_id', $reportType->id)
                        ->where('department_id', $dept->id)
                        ->count();

                    // Count by status
                    $statusCounts = Report::where('report_type_id', $reportType->id)
                        ->where('department_id', $dept->id)
                        ->selectRaw('status, COUNT(*) as count')
                        ->groupBy('status')
                        ->pluck('count', 'status')
                        ->toArray();

                    $dept->latest_report = $latestReport;
                    $dept->total_submissions = $totalSubmissions;
                    $dept->pending_count = $statusCounts['pending'] ?? 0;
                    $dept->approved_count = $statusCounts['approved'] ?? 0;
                    $dept->rejected_count = $statusCounts['rejected'] ?? 0;
                    $dept->has_submitted = $totalSubmissions > 0;
                    
                    return $dept;
                });
        }

        return view('admin.report-type-dashboard', compact('reportType', 'departments'));
    }
}
