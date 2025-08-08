@extends('layouts.app')

@section('title', 'Admin Dashboard - SMS Platform')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-users text-blue-600 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Total Users
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $stats['total_users'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="{{ route('admin.users') }}" class="font-medium text-blue-600 hover:text-blue-500">
                        Manage users
                    </a>
                </div>
            </div>
        </div>
        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-check text-green-600 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Active Users
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $stats['active_users'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-500">
                        {{ $stats['total_users'] - $stats['active_users'] }} inactive
                    </span>
                </div>
            </div>
        </div>
        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-phone text-purple-600 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Caller IDs
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $stats['total_caller_ids'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <a href="{{ route('admin.caller-ids') }}" class="font-medium text-purple-600 hover:text-purple-500">
                        Manage caller IDs
                    </a>
                </div>
            </div>
        </div>
        
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-phone-alt text-yellow-600 text-2xl"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">
                                Active Caller IDs
                            </dt>
                            <dd class="text-lg font-medium text-gray-900">
                                {{ $stats['active_caller_ids'] }}
                            </dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-5 py-3">
                <div class="text-sm">
                    <span class="text-gray-500">
                        {{ $stats['total_caller_ids'] - $stats['active_caller_ids'] }} inactive
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                Quick Actions
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.users.create') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-user-plus mr-2"></i>
                    Add User
                </a>
                
                <a href="{{ route('admin.caller-ids.create') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                    <i class="fas fa-phone-plus mr-2"></i>
                    Add Caller ID
                </a>
                
                <a href="{{ route('admin.users') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-users mr-2"></i>
                    View All Users
                </a>
                
                <a href="{{ route('admin.caller-ids') }}" 
                   class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-phone mr-2"></i>
                    View All Caller IDs
                </a>
            </div>
        </div>
    </div>
    
    <!-- System Information -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                System Information
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Platform Details</h4>
                    <dl class="space-y-1">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">Application:</dt>
                            <dd class="text-sm text-gray-900">SMS Platform</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">Version:</dt>
                            <dd class="text-sm text-gray-900">1.0.0</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">Environment:</dt>
                            <dd class="text-sm text-gray-900">{{ config('app.env') }}</dd>
                        </div>
                    </dl>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Configuration</h4>
                    <dl class="space-y-1">
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">SMS API:</dt>
                            <dd class="text-sm text-gray-900">
                                @if(config('services.sms.api_url'))
                                    <span class="text-green-600">Configured</span>
                                @else
                                    <span class="text-red-600">Not Configured</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">Database:</dt>
                            <dd class="text-sm text-gray-900">
                                <span class="text-green-600">Connected</span>
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-sm text-gray-600">Debug Mode:</dt>
                            <dd class="text-sm text-gray-900">
                                @if(config('app.debug'))
                                    <span class="text-yellow-600">Enabled</span>
                                @else
                                    <span class="text-green-600">Disabled</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection