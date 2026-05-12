@extends('layouts.app')

@section('content')
@php
$title = 'Class Teachers';
@endphp

<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chalkboard text-primary-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Classes</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $classes->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-success-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-check-circle text-success-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Assigned</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $classTeachers->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-warning-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-warning-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Unassigned</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $classes->count() - $classTeachers->count() }}</h3>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-accent-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-tie text-accent-600 text-xl"></i>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">Total Teachers</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $teachers->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Layout Toggle -->
    <div class="flex flex-col md:flex-row md:items-center gap-4 bg-white rounded-xl p-4 border border-gray-200">
        <div class="flex items-center gap-4">
            <span class="text-sm font-semibold text-gray-600">View Mode:</span>
            <button onclick="showLayout('grid')" id="gridBtn" class="px-4 py-2 rounded-lg text-sm font-medium transition-all bg-primary-600 text-white">
                <i class="fas fa-th-large mr-2"></i>Grid View
            </button>
            <button onclick="showLayout('table')" id="tableBtn" class="px-4 py-2 rounded-lg text-sm font-medium transition-all bg-gray-100 text-gray-600 hover:bg-gray-200">
                <i class="fas fa-list mr-2"></i>Table View
            </button>
            <button onclick="showLayout('modal')" id="modalBtn" class="px-4 py-2 rounded-lg text-sm font-medium transition-all bg-gray-100 text-gray-600 hover:bg-gray-200">
                <i class="fas fa-plus-circle mr-2"></i>Modal Form
            </button>
        </div>
        
        <div class="flex-1 md:border-l md:border-gray-200 md:pl-4">
            <div class="relative">
                <input type="text" id="searchInput" placeholder="Search by teacher name or class..." 
                       class="w-full px-4 py-2 pl-10 rounded-lg border border-gray-200 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all"
                       onkeyup="filterResults()">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            </div>
        </div>
    </div>

    <!-- Grid View -->
    <div id="gridLayout" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($classes as $class)
            @php
                $assignment = $classTeachers->where('class_id', $class->id)->where('division', $class->division)->first();
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow grid-item"
                 data-class="{{ $class->name }}-{{ $class->division }}"
                 data-teacher="{{ $assignment ? $assignment->teacher->name : '' }}"
                 data-search="{{ $class->name . ' ' . $class->division . ' ' . ($assignment ? $assignment->teacher->name : '') }}">
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-5 py-4">
                    <div class="flex items-center justify-between">
                        <h4 class="font-bold text-white text-lg">Class {{ $class->name }}-{{ $class->division }}</h4>
                        <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full">
                            {{ $class->students->count() }} Students
                        </span>
                    </div>
                </div>
                <div class="p-5">
                    @if($assignment)
                        <div class="flex items-center gap-3 mb-4 p-3 bg-green-50 rounded-xl border border-green-200">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($assignment->teacher->name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $assignment->teacher->name }}</p>
                                <p class="text-xs text-gray-500">{{ $assignment->teacher->email }}</p>
                            </div>
                            <form action="{{ route('admin.class-teachers.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Remove this assignment?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="mb-4 p-3 bg-gray-50 rounded-xl text-center text-gray-500 text-sm">
                            <i class="fas fa-user-slash mb-2"></i>
                            <p>No teacher assigned</p>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.class-teachers.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $class->id }}">
                        <input type="hidden" name="division" value="{{ $class->division }}">
                        <input type="hidden" name="academic_year" value="2024-2025">
                        <select name="teacher_id" required class="w-full px-3 py-2 rounded-lg border border-gray-200 text-sm focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all mb-2">
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ $assignment && $assignment->teacher_id == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-primary-600 text-white py-2 rounded-lg text-sm font-semibold hover:bg-primary-700 transition-all">
                            {{ $assignment ? 'Change Teacher' : 'Assign Teacher' }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Table View -->
    <div id="tableLayout" class="hidden">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 px-6 py-5 border-b border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-list text-primary-600"></i>
                    Class Teacher Assignments (Table View)
                </h3>
            </div>
            <div class="p-6">
                @if($classTeachers->isEmpty())
                    <div class="text-center py-12 bg-gray-50 rounded-xl">
                        <i class="fas fa-users-slash text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">No class teachers assigned yet</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Teacher</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Class</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Division</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Academic Year</th>
                                    <th class="text-left py-3 px-4 text-sm font-semibold text-gray-600">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($classTeachers as $assignment)
                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors table-item"
                                        data-class="{{ $assignment->schoolClass->name }}-{{ $assignment->division }}"
                                        data-teacher="{{ $assignment->teacher->name }}"
                                        data-search="{{ $assignment->schoolClass->name . ' ' . $assignment->division . ' ' . $assignment->teacher->name }}">
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                                                    {{ strtoupper(substr($assignment->teacher->name, 0, 1)) }}
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-gray-800">{{ $assignment->teacher->name }}</p>
                                                    <p class="text-sm text-gray-500">{{ $assignment->teacher->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="bg-primary-100 text-primary-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                {{ $assignment->schoolClass->name }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                {{ $assignment->division }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="text-gray-600 text-sm">{{ $assignment->academic_year }}</span>
                                        </td>
                                        <td class="py-4 px-4">
                                            <form action="{{ route('admin.class-teachers.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Remove this assignment?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600 transition-colors">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Form View -->
    <div id="modalLayout" class="hidden">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="bg-gray-50 px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-primary-600"></i>
                    Quick Assign (Modal Form)
                </h3>
                <button onclick="openModal()" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-primary-700 transition-all flex items-center gap-2">
                    <i class="fas fa-plus"></i>
                    New Assignment
                </button>
            </div>
            <div class="p-6">
                @if($classTeachers->isEmpty())
                    <div class="text-center py-12 bg-gray-50 rounded-xl">
                        <i class="fas fa-users-slash text-5xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">No class teachers assigned yet. Click "New Assignment" to add one.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($classTeachers as $assignment)
                            <div class="p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-200 hover:border-primary-300 transition-all modal-item"
                                 data-class="{{ $assignment->schoolClass->name }}-{{ $assignment->division }}"
                                 data-teacher="{{ $assignment->teacher->name }}"
                                 data-search="{{ $assignment->schoolClass->name . ' ' . $assignment->division . ' ' . $assignment->teacher->name }}">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="bg-primary-100 text-primary-700 px-2 py-1 rounded-lg text-xs font-semibold">
                                        {{ $assignment->schoolClass->name }}-{{ $assignment->division }}
                                    </span>
                                    <form action="{{ route('admin.class-teachers.destroy', $assignment->id) }}" method="POST" onsubmit="return confirm('Remove this assignment?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-gray-400 hover:text-red-600">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-lg flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr($assignment->teacher->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $assignment->teacher->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $assignment->academic_year }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="assignmentModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4 rounded-t-2xl flex items-center justify-between">
            <h3 class="text-lg font-bold text-white">Assign Class Teacher</h3>
            <button onclick="closeModal()" class="text-white hover:text-gray-200">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.class-teachers.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Class</label>
                    <select name="class_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                        <option value="">Select Class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}-{{ $class->division }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Division</label>
                    <select name="division" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                        <option value="">Select Division</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Teacher</label>
                    <select name="teacher_id" required class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                        <option value="">Select Teacher</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Academic Year</label>
                    <input type="text" name="academic_year" value="2024-2025" required 
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary-500 focus:ring-2 focus:ring-primary-100 transition-all">
                </div>
                <button type="submit" class="w-full bg-primary-600 text-white font-bold py-3 px-6 rounded-xl hover:bg-primary-700 transition-all">
                    Assign Teacher
                </button>
            </form>
        </div>
    </div>
</div>

<script>
function showLayout(layout) {
    // Hide all layouts
    document.getElementById('gridLayout').classList.add('hidden');
    document.getElementById('tableLayout').classList.add('hidden');
    document.getElementById('modalLayout').classList.add('hidden');
    
    // Reset button styles
    document.getElementById('gridBtn').classList.remove('bg-primary-600', 'text-white');
    document.getElementById('gridBtn').classList.add('bg-gray-100', 'text-gray-600');
    document.getElementById('tableBtn').classList.remove('bg-primary-600', 'text-white');
    document.getElementById('tableBtn').classList.add('bg-gray-100', 'text-gray-600');
    document.getElementById('modalBtn').classList.remove('bg-primary-600', 'text-white');
    document.getElementById('modalBtn').classList.add('bg-gray-100', 'text-gray-600');
    
    // Show selected layout and highlight button
    if (layout === 'grid') {
        document.getElementById('gridLayout').classList.remove('hidden');
        document.getElementById('gridBtn').classList.remove('bg-gray-100', 'text-gray-600');
        document.getElementById('gridBtn').classList.add('bg-primary-600', 'text-white');
    } else if (layout === 'table') {
        document.getElementById('tableLayout').classList.remove('hidden');
        document.getElementById('tableBtn').classList.remove('bg-gray-100', 'text-gray-600');
        document.getElementById('tableBtn').classList.add('bg-primary-600', 'text-white');
    } else if (layout === 'modal') {
        document.getElementById('modalLayout').classList.remove('hidden');
        document.getElementById('modalBtn').classList.remove('bg-gray-100', 'text-gray-600');
        document.getElementById('modalBtn').classList.add('bg-primary-600', 'text-white');
    }
    
    // Apply current search filter
    filterResults();
}

function openModal() {
    document.getElementById('assignmentModal').classList.remove('hidden');
    document.getElementById('assignmentModal').classList.add('flex');
}

function closeModal() {
    document.getElementById('assignmentModal').classList.add('hidden');
    document.getElementById('assignmentModal').classList.remove('flex');
}

function filterResults() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    
    // Filter grid items
    const gridItems = document.querySelectorAll('.grid-item');
    gridItems.forEach(item => {
        const searchData = item.getAttribute('data-search').toLowerCase();
        if (searchData.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Filter table items
    const tableItems = document.querySelectorAll('.table-item');
    tableItems.forEach(item => {
        const searchData = item.getAttribute('data-search').toLowerCase();
        if (searchData.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
    
    // Filter modal items
    const modalItems = document.querySelectorAll('.modal-item');
    modalItems.forEach(item => {
        const searchData = item.getAttribute('data-search').toLowerCase();
        if (searchData.includes(searchTerm)) {
            item.style.display = '';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
@endsection
