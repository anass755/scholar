<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TeacherController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Teacher routes
    Route::prefix('teacher')->middleware('role:teacher,substitute')->group(function () {
        Route::get('/profile', [TeacherController::class, 'profile']);
        Route::put('/profile', [TeacherController::class, 'updateProfile']);
        Route::get('/my-classes', [TeacherController::class, 'myClasses']);
        Route::get('/my-timetable', [TeacherController::class, 'myTimetable']);
        Route::post('/timetable', [TeacherController::class, 'createTimetable']);
        Route::get('/students/{class}/{division}', [TeacherController::class, 'getStudents']);
        Route::post('/attendance', [TeacherController::class, 'markAttendance']);
        Route::get('/attendance/{date}', [TeacherController::class, 'getAttendance']);
        Route::get('/notifications', [TeacherController::class, 'getNotifications']);
        Route::put('/notifications/{id}/read', [TeacherController::class, 'markNotificationRead']);
        Route::get('/free-periods', [TeacherController::class, 'getFreePeriods']);
        Route::post('/request-substitute', [TeacherController::class, 'requestSubstitute']);
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard']);
        Route::get('/teachers', [AdminController::class, 'getTeachers']);
        Route::post('/teachers', [AdminController::class, 'createTeacher']);
        Route::put('/teachers/{id}', [AdminController::class, 'updateTeacher']);
        Route::delete('/teachers/{id}', [AdminController::class, 'deleteTeacher']);
        Route::get('/students', [AdminController::class, 'getStudents']);
        Route::post('/students', [AdminController::class, 'createStudent']);
        Route::put('/students/{id}', [AdminController::class, 'updateStudent']);
        Route::delete('/students/{id}', [AdminController::class, 'deleteStudent']);
        Route::get('/classes', [AdminController::class, 'getClasses']);
        Route::post('/classes', [AdminController::class, 'createClass']);
        Route::put('/classes/{id}', [AdminController::class, 'updateClass']);
        Route::delete('/classes/{id}', [AdminController::class, 'deleteClass']);
        Route::get('/timetables/pending', [AdminController::class, 'getPendingTimetables']);
        Route::put('/timetables/{id}/approve', [AdminController::class, 'approveTimetable']);
        Route::put('/timetables/{id}/reject', [AdminController::class, 'rejectTimetable']);
        Route::get('/attendance', [AdminController::class, 'getAttendance']);
        Route::get('/free-periods', [AdminController::class, 'getFreePeriods']);
        Route::post('/assign-substitute', [AdminController::class, 'assignSubstitute']);
        Route::get('/subjects', [AdminController::class, 'getSubjects']);
        Route::post('/subjects', [AdminController::class, 'createSubject']);
        Route::put('/subjects/{id}', [AdminController::class, 'updateSubject']);
        Route::delete('/subjects/{id}', [AdminController::class, 'deleteSubject']);
        Route::get('/parent-notifications', [AdminController::class, 'getParentNotifications']);
        Route::get('/parent-notifications/{type}', [AdminController::class, 'getParentNotificationsByType']);
        Route::post('/resend-notification/{id}', [AdminController::class, 'resendNotification']);
        Route::put('/notification-settings', [AdminController::class, 'updateNotificationSettings']);
        Route::get('/notification-settings', [AdminController::class, 'getNotificationSettings']);
    });
});
