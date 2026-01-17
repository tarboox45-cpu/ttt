@extends('layouts.main')

@section('content')
<x-container title="Activity Logs" class="activity-logs-container">

    <!-- Cron Job Alert Section -->
    <div class="mb-6">
        @if ($cronlogs)
            <x-alert title="Cron Jobs are running!" type="success" class="cron-success-alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ $cronlogs }}</span>
                </div>
            </x-alert>
        @else
            <x-alert title="No recent activity from cronjobs!" type="danger" class="cron-danger-alert">
                <div class="space-y-2">
                    <p class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        {{ __('Are cronjobs running?') }}
                    </p>
                    <a class="inline-flex items-center text-primary-600 hover:text-primary-800 dark:text-primary-400 dark:hover:text-primary-300 transition-colors duration-200" target="_blank" href="https://ctrlpanel.gg/docs/Installation/getting-started#crontab-configuration">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                        {{ __('Check the docs for it here') }}
                    </a>
                </div>
            </x-alert>
        @endif
    </div>

    <!-- Search Form -->
    <div class="mb-6">
        <form method="get" action="{{ route('admin.activitylogs.index') }}" class="search-form">
            @csrf
            <x-label title="Search logs from user" class="search-label">
                <div class="relative flex items-center">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <x-input value="{{ \Request::get('search') }}" name="search" placeholder="Enter username or email..." type="text" autofocus class="pl-10 search-input">
                        <x-button class="search-button">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            {{ __('Search') }}
                        </x-button>
                    </x-input>
                </div>
            </x-label>
        </form>
    </div>

    <!-- Activity Logs Table -->
    <div class="activity-logs-table-container">
        <div class="w-full overflow-hidden rounded-xl shadow-lg dark:shadow-gray-900/20 activity-logs-table-wrapper">
            <table class="w-full activity-logs-table">
                <thead class="activity-logs-table-head">
                    <tr class="text-xs font-semibold tracking-wide text-left uppercase border-b activity-logs-table-head-row">
                        <th class="px-6 py-4">{{ __('Causer') }}</th>
                        <th class="px-6 py-4">{{ __('Log') }}</th>
                        <th class="px-6 py-4">{{ __('Action') }}</th>
                        <th class="px-6 py-4">{{ __('Time') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y activity-logs-table-body">
                    @foreach ($logs as $log)
                        @php
                            $properties = json_decode($log->properties, true);
                        @endphp
                        <tr class="activity-logs-table-row">
                            <td class="px-6 py-4 align-baseline">
                                <div class="flex items-center text-sm">
                                    <div class="flex-shrink-0 w-8 h-8 mr-3 rounded-full flex-center activity-logs-user-avatar">
                                        @if ($log->causer)
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold activity-logs-user-name">
                                            @if ($log->causer)
                                                <a href='/admin/users/{{ $log->causer_id }}' class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors duration-200">
                                                    {{ json_decode($log->causer)->name }}
                                                </a>
                                            @else
                                                <span class="text-gray-600 dark:text-gray-400">System</span>
                                            @endif
                                        </p>
                                        @if ($log->causer)
                                            <p class="text-xs text-gray-500 dark:text-gray-400 activity-logs-user-id">
                                                ID: {{ $log->causer_id }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 align-baseline w-full" x-data="{ description_open: false }">
                                <div class="text-sm font-semibold">
                                    <div class="flex items-center gap-4">
                                        <p class="activity-logs-description">
                                            {{ explode('\\', $log->subject_type)[2] }}
                                            {{ ucfirst($log->description) }}
                                        </p>
                                        @if (array_key_exists('attributes', $properties) && count($properties['attributes']) > 0)
                                            <button class="p-1.5 rounded-lg transition-all duration-200 activity-logs-details-toggle" 
                                                    @click="description_open = !description_open"
                                                    :class="description_open ? 'bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400'">
                                                <svg class="w-4 h-4 transition-transform duration-200" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" 
                                                     :class="{ 'rotate-180': description_open }">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                                </svg>
                                            </button>
                                        @endif
                                    </div>

                                    <div class="mt-3 activity-logs-details" x-cloak x-show="description_open"
                                         x-transition:enter="transition-all ease-in-out duration-300"
                                         x-transition:enter-start="opacity-0 max-h-0" 
                                         x-transition:enter-end="opacity-100 max-h-[59rem]"
                                         x-transition:leave="transition-all ease-in-out duration-300"
                                         x-transition:leave-start="opacity-100 max-h-[59rem]" 
                                         x-transition:leave-end="opacity-0 max-h-0">
                                        
                                        {{-- Handle Created Entries --}}
                                        @if ($log->description === 'created' && isset($properties['attributes']))
                                            <ul class="space-y-2 activity-logs-properties-list">
                                                @foreach ($properties['attributes'] as $attribute => $value)
                                                    @if (!is_null($value))
                                                        <li class="flex items-start activity-logs-property-item">
                                                            <span class="inline-block px-2 py-1 mr-2 text-xs font-medium rounded-md activity-logs-property-name">
                                                                {{ ucfirst($attribute) }}
                                                            </span>
                                                            <span class="activity-logs-property-value">
                                                                {{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($value)->toDayDateTimeString() : $value }}
                                                            </span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif

                                        {{-- Handle Updated Entries --}}
                                        @if ($log->description === 'updated' && isset($properties['attributes'], $properties['old']))
                                            <ul class="space-y-2 activity-logs-properties-list">
                                                @foreach ($properties['attributes'] as $attribute => $newValue)
                                                    @if (array_key_exists($attribute, $properties['old']) && !is_null($newValue))
                                                        <li class="activity-logs-property-item">
                                                            <div class="flex items-center mb-1">
                                                                <span class="inline-block px-2 py-1 mr-2 text-xs font-medium rounded-md activity-logs-property-name">
                                                                    {{ ucfirst($attribute) }}
                                                                </span>
                                                                <svg class="w-4 h-4 mx-1 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                                                </svg>
                                                            </div>
                                                            <div class="flex flex-col pl-6 space-y-1 activity-logs-update-values">
                                                                <div class="text-xs line-through text-gray-500 dark:text-gray-400 activity-logs-old-value">
                                                                    {{ $attribute === 'created_at' || $attribute === 'updated_at' 
                                                                        ? \Carbon\Carbon::parse($properties['old'][$attribute])->toDayDateTimeString() 
                                                                        : ($properties['old'][$attribute] ?: 'Null') }}
                                                                </div>
                                                                <div class="activity-logs-new-value">
                                                                    {{ $attribute === 'created_at' || $attribute === 'updated_at' 
                                                                        ? \Carbon\Carbon::parse($newValue)->toDayDateTimeString() 
                                                                        : $newValue }}
                                                                </div>
                                                            </div>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif

                                        {{-- Handle Deleted Entries --}}
                                        @if ($log->description === 'deleted' && isset($properties['old']))
                                            <ul class="space-y-2 activity-logs-properties-list">
                                                @foreach ($properties['old'] as $attribute => $value)
                                                    @if (!is_null($value))
                                                        <li class="flex items-start activity-logs-property-item">
                                                            <span class="inline-block px-2 py-1 mr-2 text-xs font-medium rounded-md activity-logs-property-name">
                                                                {{ ucfirst($attribute) }}
                                                            </span>
                                                            <span class="activity-logs-property-value">
                                                                {{ $attribute === 'created_at' || $attribute === 'updated_at' ? \Carbon\Carbon::parse($value)->toDayDateTimeString() : $value }}
                                                            </span>
                                                        </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4 align-baseline text-xs">
                                @if (str_starts_with($log->description, 'created'))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium activity-log-badge activity-log-badge-created">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path>
                                        </svg>
                                        Created
                                    </span>
                                @elseif(str_starts_with($log->description, 'redeemed'))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium activity-log-badge activity-log-badge-redeemed">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                        </svg>
                                        Redeemed
                                    </span>
                                @elseif(str_starts_with($log->description, 'deleted'))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium activity-log-badge activity-log-badge-deleted">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                        </svg>
                                        Deleted
                                    </span>
                                @elseif(str_starts_with($log->description, 'gained'))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium activity-log-badge activity-log-badge-gained">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zm7-10a1 1 0 01.967.744L14.146 7.2 17 7.5a1 1 0 01.78 1.625l-3.22 4.023a1 1 0 01-1.562 0l-3.22-4.022A1 1 0 019 7.5l2.854-.3L12 2.256A1 1 0 0112.967 2z" clip-rule="evenodd"></path>
                                        </svg>
                                        Gained
                                    </span>
                                @elseif(str_starts_with($log->description, 'updated'))
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-sm font-medium activity-log-badge activity-log-badge-updated">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                        </svg>
                                        Updated
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 align-baseline text-sm whitespace-nowrap">
                                <x-tooltip :content="$log->created_at" html>
                                    <div class="flex items-center activity-log-time">
                                        <svg class="w-4 h-4 mr-1 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ $log->created_at->diffForHumans() }}
                                    </div>
                                </x-tooltip>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6 activity-logs-pagination">
        {!! $logs->links('pagination::tailwind') !!}
    </div>
</x-container>

<style>
    /* Activity Logs Container */
    .activity-logs-container {
        @apply space-y-6;
    }

    /* Alert Styles */
    .cron-success-alert {
        @apply border-l-4 border-green-500 bg-green-50 dark:bg-green-900/20;
    }

    .cron-danger-alert {
        @apply border-l-4 border-red-500 bg-red-50 dark:bg-red-900/20;
    }

    /* Search Form */
    .search-form {
        @apply w-full max-w-md;
    }

    .search-label {
        @apply text-sm font-medium text-gray-700 dark:text-gray-300 mb-2;
    }

    .search-input {
        @apply w-full pr-24 rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 shadow-sm focus:ring-primary-500 focus:border-primary-500;
    }

    .search-button {
        @apply absolute right-1 top-1 bottom-1 px-4 bg-primary-600 hover:bg-primary-700 text-white rounded-md transition-colors duration-200 flex items-center;
    }

    /* Table Container */
    .activity-logs-table-container {
        @apply rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden;
    }

    .activity-logs-table-wrapper {
        @apply overflow-x-auto;
    }

    .activity-logs-table {
        @apply min-w-full divide-y divide-gray-200 dark:divide-gray-700;
    }

    /* Table Head */
    .activity-logs-table-head {
        @apply bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-800 dark:to-gray-900;
    }

    .activity-logs-table-head-row {
        @apply text-gray-700 dark:text-gray-300;
    }

    /* Table Body */
    .activity-logs-table-body {
        @apply divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800;
    }

    .activity-logs-table-row {
        @apply text-gray-700 dark:text-gray-200 transition-colors duration-200 hover:bg-gray-50 dark:hover:bg-gray-700/50;
    }

    /* User Avatar */
    .activity-logs-user-avatar {
        @apply bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400;
    }

    .activity-logs-user-name a {
        @apply text-gray-900 dark:text-gray-100;
    }

    .activity-logs-user-id {
        @apply text-gray-500 dark:text-gray-400;
    }

    /* Log Description */
    .activity-logs-description {
        @apply text-gray-800 dark:text-gray-200;
    }

    .activity-logs-details-toggle {
        @apply transition-all duration-200;
    }

    /* Properties List */
    .activity-logs-properties-list {
        @apply p-3 rounded-lg bg-gray-50 dark:bg-gray-800/50 border border-gray-200 dark:border-gray-700;
    }

    .activity-logs-property-item {
        @apply py-1;
    }

    .activity-logs-property-name {
        @apply bg-primary-100 dark:bg-primary-900/40 text-primary-800 dark:text-primary-300 font-medium;
    }

    .activity-logs-property-value {
        @apply text-gray-700 dark:text-gray-300 break-all;
    }

    .activity-logs-update-values {
        @apply border-l-2 border-gray-300 dark:border-gray-600 pl-3;
    }

    .activity-logs-old-value {
        @apply text-gray-500 dark:text-gray-400;
    }

    .activity-logs-new-value {
        @apply text-gray-700 dark:text-gray-300 font-medium;
    }

    /* Action Badges */
    .activity-log-badge {
        @apply transition-colors duration-200;
    }

    .activity-log-badge-created {
        @apply bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400;
    }

    .activity-log-badge-redeemed {
        @apply bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-400;
    }

    .activity-log-badge-deleted {
        @apply bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400;
    }

    .activity-log-badge-gained {
        @apply bg-lime-100 dark:bg-lime-900/30 text-lime-800 dark:text-lime-400;
    }

    .activity-log-badge-updated {
        @apply bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400;
    }

    /* Time */
    .activity-log-time {
        @apply text-gray-600 dark:text-gray-400;
    }

    /* Pagination */
    .activity-logs-pagination {
        @apply flex justify-center;
    }

    /* Custom Scrollbar */
    .activity-logs-table-wrapper::-webkit-scrollbar {
        @apply h-2;
    }

    .activity-logs-table-wrapper::-webkit-scrollbar-track {
        @apply bg-gray-100 dark:bg-gray-700 rounded-full;
    }

    .activity-logs-table-wrapper::-webkit-scrollbar-thumb {
        @apply bg-gray-400 dark:bg-gray-500 rounded-full hover:bg-gray-500 dark:hover:bg-gray-400;
    }
</style>
@endsection
