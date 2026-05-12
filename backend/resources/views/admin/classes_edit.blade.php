@extends('layouts.app')

@section('content')
@php $title = 'Edit Class' @endphp

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100 max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">Edit Class</h3>
        <a href="{{ route('admin.classes') }}" class="text-warning-600 hover:text-warning-800 font-medium">
            <i class="fas fa-arrow-left mr-2"></i>Back to Classes
        </a>
    </div>

    <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="space-y-6 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Class Name</label>
                <input type="text" name="name" value="{{ old('name', $class->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Division</label>
                <input type="text" name="division" value="{{ old('division', $class->division) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                <input type="number" name="capacity" value="{{ old('capacity', $class->capacity) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" required>
            </div>
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.classes') }}" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Cancel</a>
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-warning-500 to-warning-600 text-white rounded-xl hover:from-warning-600 hover:to-warning-700 transition-all duration-300">Update Class</button>
        </div>
    </form>
</div>
@endsection
