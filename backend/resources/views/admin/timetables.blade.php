@extends('layouts.app')

@section('content')
@php $title = 'Timetables' @endphp

<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">Pending Timetables</h3>

    @forelse($pendingTimetables as $teacherId => $timetables)
        <div class="border rounded-lg p-4 mb-4">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-lg font-semibold text-gray-800">{{ $timetables[0]->teacher->name }}</h4>
                <div class="flex gap-2">
                    <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">Approve</button>
                    <button class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">Reject</button>
                </div>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left">Day</th>
                        <th class="px-3 py-2 text-left">Period</th>
                        <th class="px-3 py-2 text-left">Class</th>
                        <th class="px-3 py-2 text-left">Subject</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($timetables as $timetable)
                        <tr>
                            <td class="px-3 py-2">{{ $timetable->day }}</td>
                            <td class="px-3 py-2">{{ $timetable->period }}</td>
                            <td class="px-3 py-2">{{ $timetable->schoolClass->name }} - {{ $timetable->division }}</td>
                            <td class="px-3 py-2">{{ $timetable->subject->name }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @empty
        <div class="text-center text-gray-500 py-8">No pending timetables</div>
    @endforelse
</div>
@endsection
