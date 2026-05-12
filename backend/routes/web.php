<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ChatController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Teachers
    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store');
    Route::get('/teachers/{id}/edit', [AdminController::class, 'editTeacher'])->name('teachers.edit');
    Route::put('/teachers/{id}', [AdminController::class, 'updateTeacher'])->name('teachers.update');
    Route::delete('/teachers/{id}', [AdminController::class, 'destroyTeacher'])->name('teachers.destroy');
    
    // Students
    Route::get('/students', [AdminController::class, 'students'])->name('students');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{id}/edit', [AdminController::class, 'editStudent'])->name('students.edit');
    Route::put('/students/{id}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{id}', [AdminController::class, 'destroyStudent'])->name('students.destroy');
    Route::get('/students/{id}/attendance', [AdminController::class, 'studentAttendance'])->name('students.attendance');
    
    // Classes
    Route::get('/classes', [AdminController::class, 'classes'])->name('classes');
    Route::post('/classes', [AdminController::class, 'storeClass'])->name('classes.store');
    Route::get('/classes/{id}/edit', [AdminController::class, 'editClass'])->name('classes.edit');
    Route::put('/classes/{id}', [AdminController::class, 'updateClass'])->name('classes.update');
    Route::delete('/classes/{id}', [AdminController::class, 'destroyClass'])->name('classes.destroy');
    
    // Class Teachers
    Route::get('/class-teachers', [AdminController::class, 'classTeachers'])->name('class-teachers');
    Route::post('/class-teachers', [AdminController::class, 'storeClassTeacher'])->name('class-teachers.store');
    Route::delete('/class-teachers/{id}', [AdminController::class, 'destroyClassTeacher'])->name('class-teachers.destroy');
    
    // Timetables
    Route::get('/timetables', [AdminController::class, 'timetables'])->name('timetables');
    
    // Attendance
    Route::get('/attendance', [AdminController::class, 'attendance'])->name('attendance');
    Route::get('/attendance-reports', [AdminController::class, 'attendanceReports'])->name('attendance-reports');
    
    // Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    
    // AI Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat/query', [ChatController::class, 'query'])->name('chat.query');
    
    // Settings
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

Route::get('/', function () {
    return redirect()->route('login');
});
