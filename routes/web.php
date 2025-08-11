<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DepartmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Admin routes with role middleware
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    
    // Department management routes
    Route::resource('departments', DepartmentController::class);
    
    // Report Type management routes
    Route::get('/report-types', [AdminController::class, 'reportTypes'])->name('report-types');
    Route::get('/report-types/create', [AdminController::class, 'createReportType'])->name('report-types.create');
    Route::post('/report-types', [AdminController::class, 'storeReportType'])->name('report-types.store');
    Route::get('/report-types/{reportType}/edit', [AdminController::class, 'editReportType'])->name('report-types.edit');
    Route::put('/report-types/{reportType}', [AdminController::class, 'updateReportType'])->name('report-types.update');
    Route::delete('/report-types/{reportType}', [AdminController::class, 'deleteReportType'])->name('report-types.delete');
    
    // Report management routes
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::get('/reports/{report}', [AdminController::class, 'showReport'])->name('reports.show');
    Route::post('/reports/{report}/approve', [AdminController::class, 'approveReport'])->name('reports.approve');
    Route::post('/reports/{report}/reject', [AdminController::class, 'rejectReport'])->name('reports.reject');
    
    // Report Type Dashboard
    Route::get('/report-types/{reportType}/dashboard', [AdminController::class, 'reportTypeDashboard'])->name('report-types.dashboard');
    
    // User Impersonation
    Route::post('/impersonate/{user}', [AdminController::class, 'impersonateUser'])->name('impersonate');
});

// Stop impersonation route (accessible to all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::post('/stop-impersonation', [AdminController::class, 'stopImpersonation'])->name('stop-impersonation');
    
    // User report routes
    Route::get('/reports', [App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create/{reportType}', [App\Http\Controllers\ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports/store/{reportType}', [App\Http\Controllers\ReportController::class, 'store'])->name('reports.store');
    Route::get('/my-reports', [App\Http\Controllers\ReportController::class, 'myReports'])->name('reports.my-reports');
    Route::get('/reports/{report}/show', [App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/download', [App\Http\Controllers\ReportController::class, 'download'])->name('reports.download');
});

// Manager routes with role middleware
Route::middleware(['auth', 'role:manager,admin'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', function () {
        return view('manager.dashboard');
    })->name('dashboard');
});

// Routes with permission middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/users', function () {
        return view('users.index');
    })->middleware('permission:users.read');
    
    Route::post('/users', function () {
        // Create user logic
    })->middleware('permission:users.create');
});
