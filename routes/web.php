<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\TrackController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/password/reset', [AuthController::class, 'showResetPasswordForm'])->name('password.request');
Route::post('/password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.reset.submit');

Route::get('/complaints', [ComplaintController::class, 'index'])->name('complaints.index');

Route::get('/track', [TrackController::class, 'showForm'])->name('track');
Route::post('/track', [TrackController::class, 'checkStatus'])->name('track.check');

Route::view('/help', 'help')->name('help');

Route::get('/', function () {
    if (auth()->check()) {
        return app(ComplaintController::class)->home(request());
    }

    return view('welcome');
})->name('dashboard');

// complaint
// Authentication based on roles
Route::middleware('auth')->group(function () {
    Route::get('/notifications/{id}/open', [NotificationController::class, 'open'])->name('notifications.open');

    Route::middleware('staff')->group(function () {
        Route::get('/staff/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
        Route::get('/staff/assigned-complaints', [StaffController::class, 'assignedComplaints'])->name('staff.assigned');
        Route::get('/staff/profile', [ProfileController::class, 'show'])->name('staff.profile');
        Route::post('/staff/profile/avatar', [ProfileController::class, 'updatePicture'])->name('staff.profile.avatar');
        Route::get('/staff/notifications', [StaffController::class, 'notifications'])->name('staff.notifications');
        Route::get('/staff/update-status', [StaffController::class, 'updateStatusPage'])->name('staff.update-status.page');
        Route::post('/staff/update-status', [StaffController::class, 'updateStatus'])->name('staff.update-status');
        Route::get('/staff/complaints/{id}/view', [StaffController::class, 'viewComplaint'])->name('staff.complaints.view');
        Route::get('/staff/complaints/{id}/edit', [StaffController::class, 'editComplaint'])->name('staff.complaints.edit');
        Route::post('/staff/complaints/{id}/update', [StaffController::class, 'updateComplaint'])->name('staff.complaints.update');
    });

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.picture.update');
    Route::delete('/profile/picture', [ProfileController::class, 'deletePicture'])->name('profile.picture.delete');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');

    Route::get('/settings', [StudentController::class, 'settings'])->name('settings');
    Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('settings.update');
    Route::post('/user/theme', [UserController::class, 'updateTheme'])->name('user.theme');

    Route::get('/student/notifications', [ComplaintController::class, 'studentNotifications'])->name('student.notifications');

    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('password.update');

    Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
    Route::resource('complaints', ComplaintController::class)->except(['create', 'index']);

    // Add web-based notification routes for fallback
    Route::put('/notifications/settings', [App\Http\Controllers\Api\NotificationController::class, 'updateSettings'])->name('notifications.settings.update');
    Route::get('/notifications/settings', [App\Http\Controllers\Api\NotificationController::class, 'getSettings'])->name('notifications.settings.get');
    Route::get('/courier/test-connection', [App\Http\Controllers\Api\CourierController::class, 'testConnection'])->name('courier.test');
});

// Admin routes - protected by admin middleware
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [ComplaintController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/notifications', [ComplaintController::class, 'adminNotifications'])->name('admin.notifications');
    Route::get('/manage-complaints', [ComplaintController::class, 'manage'])->name('admin.manage');
    Route::get('/assign', [ComplaintController::class, 'assign'])->name('admin.assign');
    Route::get('/update', [ComplaintController::class, 'updateComplaints'])->name('admin.update');
    Route::get('/reports', [ComplaintController::class, 'reports'])->name('admin.reports');
    Route::get('/settings', [ComplaintController::class, 'settings'])->name('admin.settings');
    Route::post('/settings/preferences', [SettingsController::class, 'updatePreferences'])->name('admin.settings.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updatePicture'])->name('admin.profile.avatar');
    Route::get('/profile', [ProfileController::class, 'show'])->name('admin.profile');

    Route::get('/registrations', [AdminController::class, 'registrations'])->name('admin.registrations');
    Route::post('/registrations/add', [AdminController::class, 'addRegistration'])->name('admin.registrations.add');

    Route::get('/staff', [AdminController::class, 'staff'])->name('admin.staff');
    Route::post('/staff/add', [AdminController::class, 'addStaff'])->name('admin.staff.add');
    Route::get('/staff/{user}/edit', [AdminController::class, 'editStaff'])->name('admin.staff.edit');
    Route::post('/staff/{user}/update', [AdminController::class, 'updateStaff'])->name('admin.staff.update');
    Route::delete('/staff/{user}', [AdminController::class, 'deleteStaff'])->name('admin.staff.destroy');

    Route::get('/complaints/{complaint}/detail', [ComplaintController::class, 'adminComplaintDetail'])->name('admin.complaint.detail');
    Route::match(['get', 'post'], '/complaints/{complaint}/assign', [ComplaintController::class, 'adminComplaintAssign'])->name('admin.complaint.assign');
    Route::match(['get', 'post'], '/complaints/{complaint}/update', [ComplaintController::class, 'adminComplaintUpdate'])->name('admin.complaint.update');
});