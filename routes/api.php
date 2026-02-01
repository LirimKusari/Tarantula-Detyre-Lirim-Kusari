<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Assignment\AssignmentController;
use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Course\CourseController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Gradebook\GradebookController;
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\Submission\SubmissionController;
use Illuminate\Support\Facades\Route;

// Public auth routes
Route::controller(AuthenticationController::class)
    ->prefix('auth')->group(function(){
        Route::post('/register', 'register');
        Route::post('/login', 'login');
        Route::post('/forgot-password', 'forgotPassword');
        Route::post('/reset-password', 'resetPassword');
        Route::get('/email/verify', 'verifyEmail')->name('verification.verify');
    });

// Protected auth routes
Route::middleware(['auth:sanctum', 'extract.token.claims'])
    ->controller(AuthenticationController::class)
    ->prefix('auth')->group(function(){
        Route::get('/user', 'user');
        Route::post('/logout', 'logout');
        Route::post('/email/resend', 'resendVerificationEmail');
    });

// Protected routes - all authenticated users
Route::middleware(['auth:sanctum', 'extract.token.claims'])->group(function(){
    // Dashboard
    Route::prefix('dashboard')->controller(DashboardController::class)->group(function(){
        Route::get('/student', 'student')->middleware('role:student');
        Route::get('/professor', 'professor')->middleware('role:professor,ta,admin');
    });

    // Courses
    Route::prefix('courses')->controller(CourseController::class)->group(function(){
        Route::get('/', 'index');
        Route::get('/available', 'available')->middleware('role:student');
        Route::post('/', 'store')->middleware('role:professor,admin');
        Route::get('/{course}', 'show')->where('course', '[0-9]+');
        Route::patch('/{course}', 'update')->where('course', '[0-9]+')->middleware('role:professor,admin');
        Route::delete('/{course}', 'destroy')->where('course', '[0-9]+')->middleware('role:professor,admin');
        Route::post('/{course}/enroll', 'enroll')->where('course', '[0-9]+')->middleware('role:student');
        Route::post('/{course}/drop', 'drop')->where('course', '[0-9]+')->middleware('role:student');
        Route::get('/{course}/enrollments', 'enrollments')->where('course', '[0-9]+')->middleware('role:professor,ta,admin');
    });

    // Assignments
    Route::prefix('assignments')->controller(AssignmentController::class)->group(function(){
        Route::get('/', 'index');
        Route::post('/', 'store')->middleware('role:professor,admin');
        Route::post('/bulk-grade', 'bulkGrade')->middleware('role:professor,ta,admin');
        Route::patch('/submissions/{submission}/grade', 'gradeSubmission')->where('submission', '[0-9]+')->middleware('role:professor,ta,admin');
        Route::get('/{assignment}/submissions', 'submissions')->where('assignment', '[0-9]+')->middleware('role:professor,ta,admin');
        Route::get('/{assignment}', 'show')->where('assignment', '[0-9]+');
        Route::patch('/{assignment}', 'update')->where('assignment', '[0-9]+')->middleware('role:professor,admin');
        Route::delete('/{assignment}', 'destroy')->where('assignment', '[0-9]+')->middleware('role:professor,admin');
    });

    // Submissions
    Route::prefix('submissions')->controller(SubmissionController::class)->group(function(){
        Route::get('/', 'index')->middleware('role:student');
        Route::post('/', 'store')->middleware('role:student');
    });

    // Gradebook
    Route::prefix('gradebook')->controller(GradebookController::class)->group(function(){
        Route::get('/', 'index')->middleware('role:professor,ta,admin');
        Route::get('/export', 'export')->middleware('role:professor,ta,admin');
    });

    // Notifications
    Route::prefix('notifications')->controller(NotificationController::class)->group(function(){
        Route::get('/', 'index');
        Route::get('/unread-count', 'unreadCount');
        Route::patch('/read-all', 'markAllAsRead');
        Route::get('/preferences', 'preferences');
        Route::patch('/preferences', 'updatePreference');
        Route::post('/', 'send')->middleware('role:professor,admin');
        Route::patch('/{id}/read', 'markAsRead')->where('id', '[0-9]+');
    });

    // Admin
    Route::prefix('admin')->controller(AdminController::class)->middleware('role:admin')->group(function(){
        Route::get('/users', 'users');
        Route::patch('/users/{user}', 'updateUser')->where('user', '[0-9]+');
        Route::patch('/users/{user}/role', 'changeRole')->where('user', '[0-9]+');
        Route::post('/courses/{course}/bulk-enroll', 'bulkEnroll')->where('course', '[0-9]+');
        Route::post('/courses/{course}/bulk-drop', 'bulkDrop')->where('course', '[0-9]+');
        Route::get('/courses/{course}/analytics', 'courseAnalytics')->where('course', '[0-9]+');
        Route::get('/analytics', 'systemAnalytics');
    });
});
