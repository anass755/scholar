@extends('layouts.app')

@section('content')
@php $title = 'Edit Teacher' @endphp

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Edit Teacher</h3>
        <a href="{{ route('admin.teachers') }}" class="text-primary-600 hover:text-primary-800 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back to Teachers
        </a>
    </div>

    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $teacher->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password (leave blank to keep current)</label>
                <input type="password" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $teacher->phone) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none" required>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                <select name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none" required>
                    <option value="">Select Subject</option>
                    @php
                        $currentSubject = $teacher->teacherSubjects->first()?->subject?->name ?? '';
                    @endphp
                    <option value="English" {{ $currentSubject == 'English' ? 'selected' : '' }}>English</option>
                    <option value="Malayalam" {{ $currentSubject == 'Malayalam' ? 'selected' : '' }}>Malayalam</option>
                    <option value="Hindi" {{ $currentSubject == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                    <option value="Mathematics" {{ $currentSubject == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                    <option value="Science" {{ $currentSubject == 'Science' ? 'selected' : '' }}>Science</option>
                    <option value="Social Science" {{ $currentSubject == 'Social Science' ? 'selected' : '' }}>Social Science</option>
                    <option value="Physics" {{ $currentSubject == 'Physics' ? 'selected' : '' }}>Physics</option>
                    <option value="Chemistry" {{ $currentSubject == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
                    <option value="Biology" {{ $currentSubject == 'Biology' ? 'selected' : '' }}>Biology</option>
                    <option value="Computer Science" {{ $currentSubject == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                    <option value="Physical Education" {{ $currentSubject == 'Physical Education' ? 'selected' : '' }}>Physical Education</option>
                    <option value="Art" {{ $currentSubject == 'Art' ? 'selected' : '' }}>Art</option>
                    <option value="Music" {{ $currentSubject == 'Music' ? 'selected' : '' }}>Music</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Classes (Hold Ctrl/Cmd for multiple)</label>
                <select name="classes[]" multiple class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-transparent outline-none h-32">
                    @php
                        $assignedClasses = $teacher->teacherSubjects->first()?->classes ?? [];
                    @endphp
                    @foreach($classes as $class)
                        @php
                            $classValue = $class->name . '-' . $class->division;
                            $isSelected = in_array($classValue, $assignedClasses);
                        @endphp
                        <option value="{{ $classValue }}" {{ $isSelected ? 'selected' : '' }}>{{ $class->name }} - {{ $class->division }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.teachers') }}" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-primary-500 to-primary-600 text-white rounded-xl hover:from-primary-600 hover:to-primary-700 transition-all duration-300">Update Teacher</button>
        </div>
    </form>
</div>
@endsection
