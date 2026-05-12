@extends('layouts.app')

@section('content')
@php $title = 'Classes' @endphp

<div class="bg-white rounded-2xl shadow-sm p-8 border border-gray-100">
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold text-gray-800">All Classes</h3>
        <button onclick="openModal('classModal')" class="bg-gradient-to-r from-warning-500 to-warning-600 text-white px-6 py-3 rounded-xl hover:from-warning-600 hover:to-warning-700 transition-all duration-300 shadow-md hover:shadow-lg flex items-center gap-2">
            <i class="fas fa-plus"></i>
            Add Class
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($classes as $class)
            <div class="border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300 bg-gradient-to-br from-white to-gray-50">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-xl font-bold text-gray-800">{{ $class->name }} - {{ $class->division }}</h4>
                    <span class="bg-gradient-to-r from-primary-500 to-primary-600 text-white text-xs px-3 py-1 rounded-full font-medium">{{ $class->students->count() }} Students</span>
                </div>
                <p class="text-sm text-gray-600 mb-4">Capacity: {{ $class->capacity }}</p>
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('admin.classes.edit', $class->id) }}" class="text-warning-600 hover:text-warning-800 text-sm font-medium transition-colors"><i class="fas fa-edit mr-1"></i>Edit</a>
                    <form action="{{ route('admin.classes.destroy', $class->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this class?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-accent-500 hover:text-accent-700 text-sm font-medium transition-colors"><i class="fas fa-trash mr-1"></i>Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center text-gray-500 py-12">
                <div class="flex flex-col items-center">
                    <i class="fas fa-chalkboard text-4xl text-gray-300 mb-3"></i>
                    <p class="text-lg font-medium">No classes found</p>
                    <p class="text-sm">Click "Add Class" to get started</p>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="mt-6">
        {{ $classes->links() }}
    </div>
</div>

<!-- Add Class Modal -->
<div id="classModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-bold text-gray-800">Add New Class</h3>
                <button onclick="closeModal('classModal')" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <form action="{{ route('admin.classes') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Class Name</label>
                    <input type="text" name="name" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" placeholder="e.g., 10th" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Division</label>
                    <input type="text" name="division" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" placeholder="e.g., A" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity</label>
                    <input type="number" name="capacity" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-warning-500 focus:border-transparent outline-none" placeholder="e.g., 40" required>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeModal('classModal')" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Cancel</button>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-warning-500 to-warning-600 text-white rounded-xl hover:from-warning-600 hover:to-warning-700 transition-all duration-300">Add Class</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
    document.getElementById(modalId).classList.add('flex');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.getElementById(modalId).classList.remove('flex');
}
</script>
@endsection
