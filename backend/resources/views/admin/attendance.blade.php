@extends('layouts.app')

@section('content')
@php $title = 'Attendance' @endphp

<div class="bg-white rounded-xl shadow-sm p-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Attendance Records</h3>
        <div class="flex gap-2">
            <input type="date" value="{{ $date }}" class="border rounded px-3 py-2">
            <select class="border rounded px-3 py-2">
                <option value="">All Classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }} - {{ $class->division }}</option>
                @endforeach
            </select>
            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
        </div>
    </div>

    @forelse($attendance as $classId => $divisions)
        @foreach($divisions as $division => $periods)
            <div class="border rounded-lg p-4 mb-4">
                <h4 class="font-semibold text-gray-800 mb-3">Class {{ $classId }} - {{ $division }}</h4>
                @foreach($periods as $period => $records)
                    <div class="mb-3">
                        <h5 class="text-sm font-medium text-gray-600 mb-2">Period {{ $period }}</h5>
                        <div class="grid grid-cols-3 gap-2 text-sm">
                            <div class="bg-green-50 p-2 rounded">
                                <span class="text-green-700 font-semibold">Present: {{ $records->where('status', 'present')->count() }}</span>
                            </div>
                            <div class="bg-red-50 p-2 rounded">
                                <span class="text-red-700 font-semibold">Absent: {{ $records->where('status', 'absent')->count() }}</span>
                            </div>
                            <div class="bg-yellow-50 p-2 rounded">
                                <span class="text-yellow-700 font-semibold">Late: {{ $records->where('status', 'late')->count() }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach
    @empty
        <div class="text-center text-gray-500 py-8">No attendance records found for {{ $date }}</div>
    @endforelse
</div>
@endsection
