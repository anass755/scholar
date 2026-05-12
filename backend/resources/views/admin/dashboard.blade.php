@extends('layouts.app')

@section('content')
@php $title = 'Dashboard' @endphp

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
    <!-- Total Students -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Students</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalStudents }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-graduate text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Teachers -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Teachers</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalTeachers }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-success-400 to-success-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Classes -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Total Classes</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $totalClasses }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-warning-400 to-warning-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-chalkboard text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Today's Attendance -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Today's Attendance</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $todayAttendance }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-accent-400 to-accent-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-clipboard-check text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Pending Timetables -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Pending Timetables</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $pendingTimetables }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-purple-400 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-calendar-alt text-white text-2xl"></i>
            </div>
        </div>
    </div>

    <!-- Today's Substitutes -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-medium">Today's Substitutes</p>
                <p class="text-4xl font-bold text-gray-800 mt-2">{{ $todaySubstitutes }}</p>
            </div>
            <div class="w-16 h-16 bg-gradient-to-br from-pink-400 to-pink-600 rounded-2xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-clock text-white text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
    <h3 class="text-xl font-bold text-gray-800 mb-6">Quick Actions</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.teachers') }}" class="flex flex-col items-center p-6 bg-gradient-to-br from-primary-50 to-primary-100 rounded-2xl hover:from-primary-100 hover:to-primary-200 transition-all duration-300 border border-primary-200 hover:shadow-md">
            <div class="w-14 h-14 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center mb-3 shadow-md">
                <i class="fas fa-user-plus text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700">Add Teacher</span>
        </a>
        <a href="{{ route('admin.students') }}" class="flex flex-col items-center p-6 bg-gradient-to-br from-success-50 to-success-100 rounded-2xl hover:from-success-100 hover:to-success-200 transition-all duration-300 border border-success-200 hover:shadow-md">
            <div class="w-14 h-14 bg-gradient-to-br from-success-400 to-success-600 rounded-xl flex items-center justify-center mb-3 shadow-md">
                <i class="fas fa-user-plus text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700">Add Student</span>
        </a>
        <a href="{{ route('admin.classes') }}" class="flex flex-col items-center p-6 bg-gradient-to-br from-warning-50 to-warning-100 rounded-2xl hover:from-warning-100 hover:to-warning-200 transition-all duration-300 border border-warning-200 hover:shadow-md">
            <div class="w-14 h-14 bg-gradient-to-br from-warning-400 to-warning-600 rounded-xl flex items-center justify-center mb-3 shadow-md">
                <i class="fas fa-plus text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700">Add Class</span>
        </a>
        <a href="{{ route('admin.timetables') }}" class="flex flex-col items-center p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl hover:from-purple-100 hover:to-purple-200 transition-all duration-300 border border-purple-200 hover:shadow-md">
            <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-purple-600 rounded-xl flex items-center justify-center mb-3 shadow-md">
                <i class="fas fa-check text-white text-xl"></i>
            </div>
            <span class="text-sm font-semibold text-gray-700">Approve Timetables</span>
        </a>
    </div>
</div>
@endsection
