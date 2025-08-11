<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportType;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display available report types for user's department
     */
    public function index(): View
    {
        $user = auth()->user();
        
        if (!$user->department_id) {
            return view('reports.index', ['reportTypes' => collect()]);
        }

        // Get active report types that specifically target this department
        $reportTypes = ReportType::where('is_active', true)
            ->whereJsonContains('target_departments', $user->department_id)
            ->orderBy('name')
            ->paginate(15);

        return view('reports.index', compact('reportTypes'));
    }

    /**
     * Show form for uploading a report
     */
    public function create(ReportType $reportType): View
    {
        $user = auth()->user();
        
        // Check if user's department is eligible for this report type
        if (!$this->canUserSubmitReport($user, $reportType)) {
            abort(403, '您的部門無權限提交此報表');
        }

        return view('reports.create', compact('reportType'));
    }

    /**
     * Store uploaded report
     */
    public function store(Request $request, ReportType $reportType): RedirectResponse
    {
        $user = auth()->user();
        
        if (!$this->canUserSubmitReport($user, $reportType)) {
            abort(403, '您的部門無權限提交此報表');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'report_date' => 'required|date',
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB max
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,png',
                'extensions:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,png'
            ],
        ]);

        // Additional security check for file extension and MIME type
        $file = $request->file('file');
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'png'];
        $allowedMimeTypes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'application/x-rar-compressed',
            'application/x-rar',
            'image/png',
        ];

        $fileExtension = strtolower($file->getClientOriginalExtension());
        $fileMimeType = $file->getMimeType();

        if (!in_array($fileExtension, $allowedExtensions)) {
            return redirect()->back()
                ->withErrors(['file' => '不支援的檔案格式。僅支援：PDF, Word, Excel, PowerPoint, ZIP, RAR, PNG'])
                ->withInput();
        }

        if (!in_array($fileMimeType, $allowedMimeTypes)) {
            return redirect()->back()
                ->withErrors(['file' => '檔案類型不符。請確保檔案未被修改。'])
                ->withInput();
        }

        // Store the uploaded file
        $filename = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('reports', $filename, 'local');

        // Create report record
        Report::create([
            'report_type_id' => $reportType->id,
            'user_id' => $user->id,
            'department_id' => $user->department_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'report_date' => $request->report_date,
            'status' => 'pending',
        ]);

        return redirect()->route('reports.my-reports')
            ->with('success', '報表上傳成功，等待審核');
    }

    /**
     * Display user's submitted reports
     */
    public function myReports(): View
    {
        $reports = Report::with(['reportType'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('reports.my-reports', compact('reports'));
    }

    /**
     * Show a specific report
     */
    public function show(Report $report): View
    {
        // Check if user owns this report or is admin
        if ($report->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, '無權限查看此報表');
        }

        return view('reports.show', compact('report'));
    }

    /**
     * Download report file
     */
    public function download(Report $report): Response
    {
        // Check if user owns this report or is admin
        if ($report->user_id !== auth()->id() && !auth()->user()->hasRole('admin')) {
            abort(403, '無權限下載此檔案');
        }

        if (!Storage::disk('local')->exists($report->file_path)) {
            abort(404, '檔案不存在');
        }

        return Storage::disk('local')->download(
            $report->file_path,
            $report->original_filename
        );
    }

    /**
     * Check if user can submit report for given report type
     */
    private function canUserSubmitReport($user, ReportType $reportType): bool
    {
        if (!$user->department_id || !$reportType->is_active) {
            return false;
        }

        // Only allow if user's department is specifically targeted
        if (is_null($reportType->target_departments) || empty($reportType->target_departments)) {
            return false;
        }

        // Check if user's department is in target departments
        return in_array($user->department_id, $reportType->target_departments);
    }
}
