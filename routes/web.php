<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Student Routes
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    
    // Service Records
    Route::get('/service/create', [StudentDashboardController::class, 'createService'])->name('service.create');
    Route::post('/service', [StudentDashboardController::class, 'storeService'])->name('service.store');
    Route::get('/service/{serviceRecord}', [StudentDashboardController::class, 'showService'])->name('service.show');
    
    // Notifications
    Route::get('/notifications', [StudentDashboardController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [StudentDashboardController::class, 'markNotificationRead'])->name('notifications.mark-read');
    Route::post('/notifications/read-all', [StudentDashboardController::class, 'markAllNotificationsRead'])->name('notifications.mark-all-read');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Verification Queue
    Route::get('/verification-queue', [AdminDashboardController::class, 'verificationQueue'])->name('verification-queue');
    Route::get('/record/{serviceRecord}', [AdminDashboardController::class, 'showRecord'])->name('record.show');
    Route::post('/record/{serviceRecord}/approve', [AdminDashboardController::class, 'approveRecord'])->name('record.approve');
    Route::post('/record/{serviceRecord}/reject', [AdminDashboardController::class, 'rejectRecord'])->name('record.reject');
    
    // Students Management
    Route::get('/students', [AdminDashboardController::class, 'students'])->name('students');
    Route::get('/student/{user}', [AdminDashboardController::class, 'studentDetail'])->name('student.detail');
    
    // All Records
    Route::get('/all-records', [AdminDashboardController::class, 'allRecords'])->name('all-records');
    
    // Reports
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::post('/reports/generate', [AdminDashboardController::class, 'generateReport'])->name('reports.generate');
});
