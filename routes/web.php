<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\DepartmentController as AdminDepartmentController;
use App\Http\Controllers\Admin\DocumentController as AdminDocumentController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\NoticeController as AdminNoticeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Authentication routes (login, logout, password reset, profile and password
| updates) are registered automatically by Laravel Fortify.
| Run `php artisan route:list` to see every route.
|
*/

Route::redirect('/', '/dashboard');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    // Module 1: Internal Announcements & Notice Board
    Route::resource('notices', NoticeController::class);

    // Module 2: Employee Directory
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');

    // Module 3: Document Management & Sharing
    Route::resource('documents', DocumentController::class)->only([
        'index', 'create', 'store', 'show', 'destroy',
    ]);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');

    // Administration (Administrators Only)
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('employees', AdminEmployeeController::class)->except(['show', 'destroy']);
        Route::patch('/employees/{employee}/toggle-active', [AdminEmployeeController::class, 'toggleActive'])
            ->name('employees.toggle-active');

        Route::resource('departments', AdminDepartmentController::class)->except(['show']);

        Route::get('/notices', AdminNoticeController::class)->name('notices.index');
        Route::get('/documents', AdminDocumentController::class)->name('documents.index');
    });
});
