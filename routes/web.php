<?php

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeoController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentReadinessController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventChangeRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ─── Public / Auth ──────────────────────────────────────────────────────────
Route::get('/', fn () => redirect()->route('login'));

// Login
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Forgot password (no auth needed)
Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('forgot-password');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('forgot-password.submit');

// Register / sign up (no auth needed)
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');


// ─── Authenticated routes ────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Change password (any authenticated user)
    Route::get('/change-password',  [AuthController::class, 'showChangePassword'])->name('change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change-password.submit');

    // Notifications
    Route::get('/notifications',                               [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read',         [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all',                     [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Calendar
    Route::middleware('role:GM,Sales,Operations,Admin')->group(function () {
        Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    });

    // Events
    Route::middleware('role:GM,Sales,Admin,Customer')->group(function () {
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/{event}', [EventController::class, 'show'])->whereNumber('event')->name('events.show');
    });
    Route::middleware('role:GM,Sales,Admin')->group(function () {
        Route::resource('events', EventController::class)->except(['index', 'show']);
        // Quick status update from event list
        Route::patch('/events/{event}/status', [EventController::class, 'updateStatus'])->name('events.status');
    });
    Route::middleware('role:Customer,Sales,Admin')->group(function () {
        Route::get('/change-requests', [EventChangeRequestController::class, 'index'])->name('change-requests.index');
    });
    Route::middleware('role:Customer')->group(function () {
        Route::post('/events/{event}/change-requests', [EventChangeRequestController::class, 'store'])->name('change-requests.store');
    });
    Route::middleware('role:Sales,Admin')->group(function () {
        Route::patch('/change-requests/{changeRequest}', [EventChangeRequestController::class, 'update'])->name('change-requests.update');
    });

    // BEO
    Route::middleware('role:GM,Sales,Admin')->group(function () {
        Route::get('/beo',                                    [BeoController::class, 'index'])->name('beo.index');
        Route::get('/beo/create/{event}',                     [BeoController::class, 'create'])->name('beo.create');
        Route::post('/beo/store/{event}',                     [BeoController::class, 'store'])->name('beo.store');
        Route::get('/beo/{beo}/distribute',                   [BeoController::class, 'showDistribute'])->name('beo.distribute');
        Route::post('/beo/{beo}/distribute',                  [BeoController::class, 'distribute'])->name('beo.distribute.submit');
    });
    Route::middleware('role:GM,Sales,Admin,Operations')->group(function () {
        Route::get('/beo/{beo}',                    [BeoController::class, 'show'])->name('beo.show');
        Route::get('/beo/{beo}/download',           [BeoController::class, 'downloadPdf'])->name('beo.download');
        Route::get('/beo/{beo}/attachment/{index}', [BeoController::class, 'downloadAttachment'])->name('beo.attachment');
    });

    // Department Readiness
    Route::middleware('role:Operations')->group(function () {
        Route::get('/my-beos',                                     [DepartmentReadinessController::class, 'myBeos'])->name('readiness.my-beos');
        Route::post('/readiness/{readiness}/acknowledge',          [DepartmentReadinessController::class, 'acknowledge'])->name('readiness.acknowledge');
        Route::patch('/readiness/{readiness}/status',              [DepartmentReadinessController::class, 'markStatus'])->name('readiness.status');
    });
    Route::middleware('role:Sales,GM,Admin')->group(function () {
        Route::get('/readiness', [DepartmentReadinessController::class, 'dashboard'])->name('readiness.dashboard');
    });

    // Payments
    Route::middleware('role:Accounts,GM,Admin')->group(function () {
        Route::get('/payments',                        [PaymentController::class, 'index'])->name('payments.index');
        Route::patch('/payments/{payment}/status',     [PaymentController::class, 'updateStatus'])->name('payments.status');
    });
    Route::middleware('role:Accounts,Admin')->group(function () {
        Route::get('/events/{event}/payments/create',  [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/events/{event}/payments',        [PaymentController::class, 'store'])->name('payments.store');
    });

    // Reports
    Route::middleware('role:GM,Accounts,Admin')->group(function () {
        Route::get('/reports',                  [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/daily-forecast',   [ReportController::class, 'dailyForecast'])->name('reports.daily-forecast');
        Route::get('/reports/monthly-revenue',  [ReportController::class, 'monthlyRevenue'])->name('reports.monthly-revenue');
        Route::get('/reports/kpi',              [ReportController::class, 'kpiReport'])->name('reports.kpi');
        Route::patch('/reports/kpi/target',       [ReportController::class, 'updateKpiTarget'])->name('reports.kpi.target');
    });

    // Audit Log
    Route::middleware('role:GM,Admin')->group(function () {
        Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit.index');
    });

    // User Management (Admin only)
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
    });
});
