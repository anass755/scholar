@extends('layouts.app')

@section('content')
@php $title = 'Notifications' @endphp

<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">System Notifications</h3>

    <div class="space-y-4">
        @forelse($notifications as $notification)
            <div class="border rounded-lg p-4 {{ $notification->read_at ? 'bg-gray-50' : 'bg-blue-50' }}">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-semibold text-gray-800">{{ $notification->title }}</h4>
                        <p class="text-sm text-gray-600 mt-1">{{ $notification->message }}</p>
                        <p class="text-xs text-gray-400 mt-2">{{ $notification->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $notification->read_at ? 'bg-gray-200 text-gray-600' : 'bg-blue-200 text-blue-600' }}">
                        {{ $notification->read_at ? 'Read' : 'Unread' }}
                    </span>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 py-8">No notifications found</div>
        @endforelse
    </div>
</div>
@endsection
