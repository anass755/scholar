@extends('layouts.app')

@section('content')
@php $title = 'Settings' @endphp

<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-6">Parent Notification Settings</h3>

    <form action="{{ route('admin.settings') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 border rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-800">Notify Parents for Present Students</h4>
                    <p class="text-sm text-gray-500">Send notification when student is present</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="notify_present" class="sr-only peer" {{ $settings->notify_present ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 border rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-800">Notify Parents for Absent Students</h4>
                    <p class="text-sm text-gray-500">Send notification when student is absent</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="notify_absent" class="sr-only peer" {{ $settings->notify_absent ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 border rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-800">Notify Parents for Late Students</h4>
                    <p class="text-sm text-gray-500">Send notification when student is late</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="notify_late" class="sr-only peer" {{ $settings->notify_late ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 border rounded-lg">
                <div>
                    <h4 class="font-medium text-gray-800">Send Batch After First Period</h4>
                    <p class="text-sm text-gray-500">Send all notifications after first period ends</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="send_after_first_period" class="sr-only peer" {{ $settings->send_after_first_period ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="pt-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                    Save Settings
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
