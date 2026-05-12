@extends('layouts.app')

@section('content')
@php $title = 'Edit Student' @endphp

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Edit Student</h3>
        <a href="{{ route('admin.students') }}" class="text-success-600 hover:text-success-800 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back to Students
        </a>
    </div>

    <form action="{{ route('admin.students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $student->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Roll Number</label>
                <input type="text" name="roll_number" value="{{ old('roll_number', $student->roll_number) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Class</label>
                <select name="class_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                    <option value="">Select Class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $student->class_id == $class->id ? 'selected' : '' }}>{{ $class->name }} - {{ $class->division }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Division</label>
                <input type="text" name="division" value="{{ old('division', $student->division) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Gender</label>
                <select name="gender" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
                    <option value="male" {{ $student->gender == 'male' ? 'selected' : '' }}>Male</option>
                    <option value="female" {{ $student->gender == 'female' ? 'selected' : '' }}>Female</option>
                    <option value="other" {{ $student->gender == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Parent Contact</label>
                <input type="text" name="parent_contact" value="{{ old('parent_contact', $student->parent_contact) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-success-500 focus:border-transparent outline-none" required>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.students') }}" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-success-500 to-success-600 text-white rounded-xl hover:from-success-600 hover:to-success-700 transition-all duration-300">Update Student</button>
        </div>
    </form>
</div>
@endsection
