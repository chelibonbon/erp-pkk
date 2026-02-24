@extends('layouts.app')

@section('title', 'Activity Log Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Activity Log Details</h1>
        <a href="{{ route('activity-logs.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Activity Logs</a>
    </div>

    <!-- Log Details -->
    <div class="bg-white shadow rounded-lg">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Date & Time</p>
                            <p class="font-medium text-gray-900">{{ $activityLog->created_at->format('d F Y H:i:s') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">User</p>
                            <p class="font-medium text-gray-900">{{ $activityLog->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $activityLog->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Action</p>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-{{ $activityLog->action_color }}-100 text-{{ $activityLog->action_color }}-800">
                                {{ $activityLog->action_label }}
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Module</p>
                            <p class="font-medium text-gray-900">{{ $activityLog->module_label }}</p>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Technical Information</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">IP Address</p>
                            <p class="font-medium text-gray-900">{{ $activityLog->ip_address }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">User Agent</p>
                            <p class="text-sm text-gray-900 break-all">{{ $activityLog->user_agent }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Description</p>
                            <p class="font-medium text-gray-900">{{ $activityLog->description }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Changes Section -->
            @if($activityLog->old_values || $activityLog->new_values)
                <div class="mt-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Changes Made</h3>
                    
                    @if($activityLog->old_values && $activityLog->new_values)
                        <div class="space-y-4">
                            @foreach($activityLog->old_values as $key => $oldValue)
                                @if(isset($activityLog->new_values[$key]))
                                    <div class="bg-gray-50 rounded-lg p-4">
                                        <p class="text-sm font-medium text-gray-700 mb-2">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-xs text-gray-500">Old Value</p>
                                                <p class="text-sm text-red-600 line-through">{{ $oldValue ?? 'NULL' }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-500">New Value</p>
                                                <p class="text-sm text-green-600">{{ $activityLog->new_values[$key] ?? 'NULL' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @elseif($activityLog->new_values)
                        <div class="bg-green-50 rounded-lg p-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">New Values</p>
                            <div class="space-y-2">
                                @foreach($activityLog->new_values as $key => $value)
                                    <div class="flex justify-between">
                                        <span class="text-sm text-gray-600">{{ ucfirst(str_replace('_', ' ', $key)) }}:</span>
                                        <span class="text-sm font-medium text-gray-900">{{ $value }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
