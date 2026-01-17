@extends('layouts.main')

@section('content')
  @php($ticketSettings = app(App\Settings\TicketSettings::class))

  <x-container title="{{ __('Admin Overview') }} - X-Host">
    <!-- Header Alert -->
    @if (Storage::get('latestVersion') && config('app.version') < Storage::get('latestVersion'))
      <div class="mb-6 rounded-xl border-l-4 border-amber-500 bg-gradient-to-r from-amber-50 to-amber-100 p-4 shadow-sm dark:from-amber-900/20 dark:to-amber-800/10">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3 flex-1">
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-200">
              {{ __('Version Outdated') }}
            </p>
            <div class="mt-1 text-sm text-amber-700 dark:text-amber-300">
              <p>
                {{ __('You are running on') }} <span class="font-semibold">v{{ config('app.version') }}-{{ trim(config('BRANCHNAME')) }}</span>,
                {{ __('The latest Version is') }} <span class="font-semibold">v{{ Storage::get('latestVersion') }}</span>
              </p>
              <a class="mt-2 inline-flex items-center font-medium text-amber-700 hover:text-amber-800 dark:text-amber-300 dark:hover:text-amber-200 underline hover:no-underline" href="https://CtrlPanel.gg/docs/Installation/updating">
                {{ __('Consider updating now') }}
                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    @endif

    <!-- Stats Overview Cards -->
    <div class="mb-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
      <!-- Servers Card -->
      <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 p-6 shadow-sm transition-all duration-300 hover:shadow-lg dark:from-blue-900/20 dark:to-indigo-900/20">
        <div class="relative z-10">
          <div class="mb-4 flex items-center justify-between">
            <div class="rounded-xl bg-blue-500/10 p-3 shadow-sm group-hover:scale-110 transition-transform duration-300">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" />
              </svg>
            </div>
            <x-tooltip content="{{ __('Active/Total') }}" pos="left" class="border-none">
              <x-icon icon="mingcute:information-line" height="20" width="20" class="text-blue-400 hover:text-blue-600 dark:hover:text-blue-300 transition-colors"></x-icon>
            </x-tooltip>
          </div>
          <p class="text-sm font-medium text-blue-700 dark:text-blue-300 mb-1">{{ __('Servers') }}</p>
          <p class="text-2xl font-bold text-blue-900 dark:text-white">
            <span class="text-green-600 dark:text-green-400">{{ $counters['servers']->active }}</span>
            <span class="text-blue-300 dark:text-blue-600 mx-2">/</span>
            <span>{{ $counters['servers']->total }}</span>
          </p>
        </div>
        <div class="absolute -bottom-4 -right-4 h-20 w-20 rounded-full bg-blue-200 opacity-20 group-hover:opacity-30 transition-opacity duration-300 dark:bg-blue-600"></div>
      </div>

      <!-- Users Card -->
      <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-purple-50 to-pink-100 p-6 shadow-sm transition-all duration-300 hover:shadow-lg dark:from-purple-900/20 dark:to-pink-900/20">
        <div class="relative z-10">
          <div class="mb-4 flex items-center justify-between">
            <div class="rounded-xl bg-purple-500/10 p-3 shadow-sm group-hover:scale-110 transition-transform duration-300">
              <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
              </svg>
            </div>
            <x-tooltip content="{{ __('Active/Total') }}" pos="left" class="border-none">
              <x-icon icon="mingcute:information-line" height="20" width="20" class="text-purple-400 hover:text-purple-600 dark:hover:text-purple-300 transition-colors"></x-icon>
            </x-tooltip>
          </div>
          <p class="text-sm font-medium text-purple-700 dark:text-purple-300 mb-1">{{ __('Users') }}</p>
          <p class="text-2xl font-bold text-purple-900 dark:text-white">
            <span class="text-green-600 dark:text-green-400">{{ $counters['users']->active }}</span>
            <span class="text-purple-300 dark:text-purple-600 mx-2">/</span>
            <span>{{ $counters['users']->total }}</span>
          </p>
        </div>
        <div class="absolute -bottom-4 -right-4 h-20 w-20 rounded-full bg-purple-200 opacity-20 group-hover:opacity-30 transition-opacity duration-300 dark:bg-purple-600"></div>
      </div>

      <!-- Credits Card -->
      <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-100 p-6 shadow-sm transition-all duration-300 hover:shadow-lg dark:from-emerald-900/20 dark:to-teal-900/20">
        <div class="relative z-10">
          <div class="mb-4 flex items-center justify-between">
            <div class="rounded-xl bg-emerald-500/10 p-3 shadow-sm group-hover:scale-110 transition-transform duration-300">
              <svg class="h-6 w-6 text-emerald-600 dark:text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          <p class="text-sm font-medium text-emerald-700 dark:text-emerald-300 mb-1">
            {{ __('Total') }} {{ $credits_display_name }}
          </p>
          <p class="text-2xl font-bold text-emerald-900 dark:text-white">
            {{ $counters['credits'] }}
          </p>
        </div>
        <div class="absolute -bottom-4 -right-4 h-20 w-20 rounded-full bg-emerald-200 opacity-20 group-hover:opacity-30 transition-opacity duration-300 dark:bg-emerald-600"></div>
      </div>

      <!-- Payments Card -->
      <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100 p-6 shadow-sm transition-all duration-300 hover:shadow-lg dark:from-amber-900/20 dark:to-orange-900/20">
        <div class="relative z-10">
          <div class="mb-4 flex items-center justify-between">
            <div class="rounded-xl bg-amber-500/10 p-3 shadow-sm group-hover:scale-110 transition-transform duration-300">
              <svg class="h-6 w-6 text-amber-600 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
              </svg>
            </div>
          </div>
          <p class="text-sm font-medium text-amber-700 dark:text-amber-300 mb-1">
            {{ __('Payments') }}
          </p>
          <p class="text-2xl font-bold text-amber-900 dark:text-white">
            {{ $counters['payments']->total }}
          </p>
        </div>
        <div class="absolute -bottom-4 -right-4 h-20 w-20 rounded-full bg-amber-200 opacity-20 group-hover:opacity-30 transition-opacity duration-300 dark:bg-amber-600"></div>
      </div>
    </div>

    <!-- Main Content Grid -->
    <div class="mb-8 grid grid-cols-1 gap-6 lg:grid-cols-3">  
  <!-- Left Column -->  
  <div class="lg:col-span-2 space-y-6">  
    <!-- Tickets Section -->  
    @if ($ticketSettings->enabled)  
      <div class="rounded-2xl bg-white p-6 shadow-sm dark:bg-gray-800 border border-gray-200 dark:border-gray-700">  
        <div class="mb-6 flex items-center justify-between">  
          <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ __('Latest Tickets') }}</h2>  
          <div class="flex items-center space-x-2">  
            <span class="relative inline-flex items-center justify-center">  
              <!-- الغلاف الأخضر الغامق -->
              <span class="absolute inset-0 rounded-full bg-green-800 border-2 border-green-700 shadow-lg transform scale-105"></span>
              <!-- النص مع تأثير التدرج -->
              <span class="relative px-4 py-2 text-sm font-bold text-white bg-gradient-to-r from-green-600 to-green-800 rounded-full border border-green-900 shadow-inner">  
                {{ $tickets->count() }} {{ __('Active') }}  
              </span>  
              <!-- تأثير اللمعة -->
              <span class="absolute top-1 left-2 w-2 h-2 bg-green-300 rounded-full opacity-70 blur-sm"></span>
            </span>  
          </div>  
        </div>
            
            @if (!$tickets->count())
              <div class="text-center py-8">
                <div class="mx-auto h-16 w-16 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center mb-4">
                  <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                  </svg>
                </div>
                <p class="text-gray-600 dark:text-gray-400">{{ __('There are no tickets') }}.</p>
              </div>
            @else
              <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                  <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Title') }}</th>
                      <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('User') }}</th>
                      <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Status') }}</th>
                      <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Last Updated') }}</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                    @foreach ($tickets as $ticket_id => $ticket)
                      <tr class="hover:bg-blue-50 dark:hover:bg-blue-900/10 transition-colors duration-200">
                        <td class="whitespace-nowrap px-6 py-4">
                          <a class="font-medium text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" 
                             href="{{ route('admin.ticket.show', ['ticket_id' => $ticket_id]) }}">
                            {{ $ticket->title }}
                          </a>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4">
                          <a class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 transition-colors" 
                             href="{{ route('admin.users.show', $ticket->user_id) }}">
                            {{ $ticket->user }}
                          </a>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4">
                          <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold leading-5 {{ $ticket->statusBadgeColor }}">
                            {{ $ticket->status }}
                          </span>
                        </td>
                        <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                          {{ $ticket->last_updated }}
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            @endif
          </div>
        @endif

        <!-- Nodes Section -->
        <div class="rounded-2xl bg-white p-6 shadow-sm dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
          <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">{{ __('Nodes Overview') }}</h2>
            <div class="flex items-center space-x-3">
              @if ($perPageLimit)
                <div class="rounded-lg bg-red-50 border border-red-200 px-4 py-2 dark:bg-red-900/20 dark:border-red-800">
                  <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ __('Pterodactyl Limit Warning') }}</p>
                  <p class="text-xs text-red-600 dark:text-red-300">{{ __('Increase perPage limit in settings') }}</p>
                </div>
              @endif
              <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300">
                {{ $nodes->count() }} {{ __('Nodes') }}
              </span>
            </div>
          </div>

          <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('ID') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Node') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Servers') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Resource Usage') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">
                    {{ $credits_display_name . ' ' . __('Usage') . ' (' . __('per month') . ')' }}
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                @foreach ($nodes as $nodeID => $node)
                  <tr class="hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-colors duration-200">
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $nodeID }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $node->name }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                      <span class="font-medium text-emerald-600 dark:text-emerald-400">{{ $node->activeServers }}</span>
                      <span class="text-gray-300 dark:text-gray-600 mx-1">/</span>
                      <span>{{ $node->totalServers }}</span>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4">
                      <div class="flex items-center space-x-2">
                        <div class="h-2 w-20 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                          <div class="h-full bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full" style="width: {{ $node->usagePercent }}%"></div>
                        </div>
                        <span class="text-sm font-medium text-emerald-700 dark:text-emerald-300">{{ $node->usagePercent }}%</span>
                      </div>
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                      <span class="font-medium text-emerald-600 dark:text-emerald-400">{{ Currency::formatForDisplay($node->activeEarnings) }}</span>
                      <span class="text-gray-300 dark:text-gray-600 mx-1">/</span>
                      <span>{{ Currency::formatForDisplay($node->totalEarnings) }}</span>
                    </td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20">
                <tr>
                  <td colspan="2" class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-800 dark:text-emerald-200">
                    {{ __('Total') }} ({{ __('active') }}/{{ __('total') }}):
                  </td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-800 dark:text-emerald-200">
                    <span class="text-emerald-600 dark:text-emerald-400">{{ $counters['servers']->active }}</span>
                    <span class="text-emerald-300 dark:text-emerald-600 mx-1">/</span>
                    <span>{{ $counters['servers']->total }}</span>
                  </td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-800 dark:text-emerald-200">
                    {{ $counters['totalUsagePercent'] }}%
                  </td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-800 dark:text-emerald-200">
                    <span class="text-emerald-600 dark:text-emerald-400">{{ Currency::formatForDisplay($counters['earnings']->active) }}</span>
                    <span class="text-emerald-300 dark:text-emerald-600 mx-1">/</span>
                    <span>{{ Currency::formatForDisplay($counters['earnings']->total) }}</span>
                  </td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>

      <!-- Right Column -->
      <div class="space-y-6">
        <!-- X-Host Resources -->
        <div class="rounded-2xl bg-gradient-to-br from-indigo-50 to-purple-100 p-6 shadow-sm dark:from-indigo-900/20 dark:to-purple-900/20 border border-indigo-200 dark:border-indigo-800">
          <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-indigo-900 dark:text-white">X-Host</h2>
            <div class="h-8 w-8 rounded-lg bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
              <span class="text-xs font-bold text-white">XH</span>
            </div>
          </div>
          
          <div class="space-y-4">
            <a class="group flex items-center rounded-xl border border-indigo-200 bg-white p-4 transition-all hover:border-indigo-300 hover:shadow-md dark:border-indigo-700 dark:bg-gray-800 dark:hover:border-indigo-500" 
               target="_blank" href="https://ctrlpanel.gg/docs/intro">
              <div class="mr-4 rounded-lg bg-indigo-100 p-2 group-hover:bg-indigo-200 dark:bg-indigo-900/30 dark:group-hover:bg-indigo-800/30">
                <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
              </div>
              <div class="flex-1">
                <p class="font-semibold text-indigo-800 group-hover:text-indigo-700 dark:text-indigo-200 dark:group-hover:text-indigo-300">{{ __('Documentation') }}</p>
                <p class="text-sm text-indigo-600 dark:text-indigo-400">{{ __('Official X-Host Documentation') }}</p>
              </div>
              <svg class="h-5 w-5 text-indigo-400 group-hover:text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
              </svg>
            </a>

            <a class="group flex items-center rounded-xl border border-purple-200 bg-white p-4 transition-all hover:border-purple-300 hover:shadow-md dark:border-purple-700 dark:bg-gray-800 dark:hover:border-purple-500" 
               target="_blank" href="https://github.com/CtrlPanel-gg/panel">
              <div class="mr-4 rounded-lg bg-purple-100 p-2 group-hover:bg-purple-200 dark:bg-purple-900/30 dark:group-hover:bg-purple-800/30">
                <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.484 0 10.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0110 4.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.203 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.942.359.31.678.921.678 1.856 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0020 10.017C20 4.484 15.522 0 10 0z" clip-rule="evenodd"></path>
                </svg>
              </div>
              <div class="flex-1">
                <p class="font-semibold text-purple-800 group-hover:text-purple-700 dark:text-purple-200">{{ __('GitHub') }}</p>
                <p class="text-sm text-purple-600 dark:text-purple-400">{{ __('Open-source project repository') }}</p>
              </div>
            </a>

            <a class="group flex items-center rounded-xl border border-pink-200 bg-white p-4 transition-all hover:border-pink-300 hover:shadow-md dark:border-pink-700 dark:bg-gray-800 dark:hover:border-pink-500" 
               target="_blank" href="https://ctrlpanel.gg/docs/Contributing/donating">
              <div class="mr-4 rounded-lg bg-pink-100 p-2 group-hover:bg-pink-200 dark:bg-pink-900/30 dark:group-hover:bg-pink-800/30">
                <svg class="h-5 w-5 text-pink-600 dark:text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
              </div>
              <div class="flex-1">
                <p class="font-semibold text-pink-800 group-hover:text-pink-700 dark:text-pink-200 dark:group-hover:text-pink-300">{{ __('Donate') }}</p>
                <p class="text-sm text-pink-600 dark:text-pink-400">{{ __('Support X-Host development') }} ❤️</p>
              </div>
            </a>

            <div class="rounded-xl bg-gradient-to-r from-indigo-100 to-purple-100 p-4 dark:from-indigo-900/30 dark:to-purple-900/30 border border-indigo-200 dark:border-indigo-800">
              <p class="text-sm font-medium text-indigo-700 dark:text-indigo-300">{{ __('Version') }}</p>
              <p class="text-lg font-bold text-indigo-900 dark:text-white">
                {{ config('app')['version'] }} - {{ trim(config('BRANCHNAME')) }}
              </p>
            </div>
          </div>
        </div>

        <!-- Pterodactyl Resources -->
        <div class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100 p-6 shadow-sm dark:from-amber-900/20 dark:to-orange-900/20 border border-amber-200 dark:border-amber-800">
          <div class="mb-6 flex items-center justify-between">
            <h2 class="text-xl font-bold text-amber-900 dark:text-white">{{ __('Pterodactyl') }}</h2>
            <a href="{{ route('admin.overview.sync') }}" 
               class="inline-flex items-center rounded-lg bg-amber-500 px-4 py-2 text-sm font-medium text-white transition-all hover:bg-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 shadow-sm">
              <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              {{ __('Sync') }}
            </a>
          </div>

          @if ($deletedNodesPresent)
            <div class="mb-4 rounded-xl border-l-4 border-amber-500 bg-amber-50 p-4 dark:bg-amber-900/20">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-amber-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-amber-800 dark:text-amber-200">
                    {{ __('Nodes Sync Required') }}
                  </p>
                  <p class="mt-1 text-sm text-amber-700 dark:text-amber-300">
                    {{ __('Some nodes were deleted on Pterodactyl. Please sync now.') }}
                  </p>
                </div>
              </div>
            </div>
          @endif

          <div class="overflow-hidden rounded-xl border border-amber-200 dark:border-amber-700">
            <table class="min-w-full divide-y divide-amber-200 dark:divide-amber-700">
              <thead class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Resources') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Count') }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-amber-200 bg-white dark:divide-amber-700 dark:bg-gray-800">
                <tr class="hover:bg-amber-50 dark:hover:bg-amber-900/10 transition-colors">
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-amber-900 dark:text-white">{{ __('Locations') }}</td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-700 dark:text-amber-300">{{ $counters['locations'] }}</td>
                </tr>
                <tr class="hover:bg-amber-50 dark:hover:bg-amber-900/10 transition-colors">
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-amber-900 dark:text-white">{{ __('Nodes') }}</td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-700 dark:text-amber-300">{{ $nodes->count() }}</td>
                </tr>
                <tr class="hover:bg-amber-50 dark:hover:bg-amber-900/10 transition-colors">
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-amber-900 dark:text-white">{{ __('Nests') }}</td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-700 dark:text-amber-300">{{ $counters['nests'] }}</td>
                </tr>
                <tr class="hover:bg-amber-50 dark:hover:bg-amber-900/10 transition-colors">
                  <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-amber-900 dark:text-white">{{ __('Eggs') }}</td>
                  <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-700 dark:text-amber-300">{{ $counters['eggs'] }}</td>
                </tr>
                <tr class="bg-amber-50 dark:bg-amber-900/10">
                  <td colspan="2" class="whitespace-nowrap px-6 py-4 text-sm text-amber-600 dark:text-amber-400">
                    {{ __('Last updated :date', ['date' => $syncLastUpdate]) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Payments Section -->
    <div class="mb-8 grid gap-6 md:grid-cols-2">
      <!-- Last Month Payments -->
      <div class="rounded-2xl bg-gradient-to-br from-blue-50 to-indigo-100 p-6 shadow-sm dark:from-blue-900/20 dark:to-indigo-900/20 border border-blue-200 dark:border-blue-800">
        <div class="mb-6 flex items-center justify-between">
          <h3 class="text-lg font-bold text-blue-900 dark:text-white">{{ __('Last Month Payments') }}</h3>
          <x-tooltip content="{{ __('Payments in this time window') }}: {{ $counters['payments']['lastMonth']->timeStart }} - {{ $counters['payments']['lastMonth']->timeEnd }}" pos="left">
            <x-icon icon="mingcute:information-line" height="20" width="20" class="text-blue-400 hover:text-blue-600 dark:hover:text-blue-300"></x-icon>
          </x-tooltip>
        </div>

        @if (!$counters['payments']['lastMonth']->count())
          <div class="text-center py-8">
            <div class="mx-auto h-16 w-16 rounded-full bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center mb-4">
              <svg class="h-8 w-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
              </svg>
            </div>
            <p class="text-blue-600 dark:text-blue-400">{{ __('No payments made last month.') }}</p>
          </div>
        @else
          <div class="overflow-hidden rounded-xl border border-blue-200 dark:border-blue-700">
            <table class="min-w-full divide-y divide-blue-200 dark:divide-blue-700">
              <thead class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Currency') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Payments') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-blue-700 dark:text-blue-300">{{ __('Total Income') }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-blue-200 bg-white dark:divide-blue-700 dark:bg-gray-800">
                @foreach ($counters['payments']['lastMonth'] as $currency => $income)
                  <tr class="hover:bg-blue-50 dark:hover:bg-blue-900/10 transition-colors">
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-blue-900 dark:text-white">{{ $currency }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-blue-700 dark:text-blue-300">{{ $income->count }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                      {{ Currency::formatForDisplay($income->total) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <!-- This Month Payments -->
      <div class="rounded-2xl bg-gradient-to-br from-purple-50 to-pink-100 p-6 shadow-sm dark:from-purple-900/20 dark:to-pink-900/20 border border-purple-200 dark:border-purple-800">
        <div class="mb-6 flex items-center justify-between">
          <h3 class="text-lg font-bold text-purple-900 dark:text-white">{{ __('This Month Payments') }}</h3>
          <x-tooltip content="{{ __('Payments in this time window') }}: {{ $counters['payments']['thisMonth']->timeStart }} - {{ $counters['payments']['thisMonth']->timeEnd }}" pos="left">
            <x-icon icon="mingcute:information-line" height="20" width="20" class="text-purple-400 hover:text-purple-600 dark:hover:text-purple-300"></x-icon>
          </x-tooltip>
        </div>

        @if (!$counters['payments']['thisMonth']->count())
          <div class="text-center py-8">
            <div class="mx-auto h-16 w-16 rounded-full bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center mb-4">
              <svg class="h-8 w-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
              </svg>
            </div>
            <p class="text-purple-600 dark:text-purple-400">{{ __('No payments made this month.') }}</p>
          </div>
        @else
          <div class="overflow-hidden rounded-xl border border-purple-200 dark:border-purple-700">
            <table class="min-w-full divide-y divide-purple-200 dark:divide-purple-700">
              <thead class="bg-gradient-to-r from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-purple-700 dark:text-purple-300">{{ __('Currency') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-purple-700 dark:text-purple-300">{{ __('Payments') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-purple-700 dark:text-purple-300">{{ __('Total Income') }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-purple-200 bg-white dark:divide-purple-700 dark:bg-gray-800">
                @foreach ($counters['payments']['thisMonth'] as $currency => $income)
                  <tr class="hover:bg-purple-50 dark:hover:bg-purple-900/10 transition-colors">
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-purple-900 dark:text-white">{{ $currency }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-purple-700 dark:text-purple-300">{{ $income->count }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                      {{ Currency::formatForDisplay($income->total) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>

    <!-- Tax Overview -->
    <div class="grid gap-6 md:grid-cols-2">
      <!-- Last Year Tax -->
      <div class="rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100 p-6 shadow-sm dark:from-amber-900/20 dark:to-orange-900/20 border border-amber-200 dark:border-amber-800">
        <div class="mb-6 flex items-center justify-between">
          <h3 class="text-lg font-bold text-amber-900 dark:text-white">{{ __('Last Year Tax') }}</h3>
          <x-tooltip content="{{ __('Payments in this time window') }}: {{ $counters['taxPayments']['lastYear']->timeStart }} - {{ $counters['taxPayments']['lastYear']->timeEnd }}" pos="left">
            <x-icon icon="mingcute:information-line" height="20" width="20" class="text-amber-400 hover:text-amber-600 dark:hover:text-amber-300"></x-icon>
          </x-tooltip>
        </div>

        @if (!$counters['taxPayments']['lastYear']->count())
          <div class="text-center py-8">
            <div class="mx-auto h-16 w-16 rounded-full bg-amber-50 dark:bg-amber-900/20 flex items-center justify-center mb-4">
              <svg class="h-8 w-8 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path>
              </svg>
            </div>
            <p class="text-amber-600 dark:text-amber-400">{{ __('No tax payments last year.') }}</p>
          </div>
        @else
          <div class="overflow-hidden rounded-xl border border-amber-200 dark:border-amber-700">
            <table class="min-w-full divide-y divide-amber-200 dark:divide-amber-700">
              <thead class="bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900/20 dark:to-orange-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Currency') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Payments') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Base Amount') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Total Taxes') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-amber-700 dark:text-amber-300">{{ __('Total Amount') }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-amber-200 bg-white dark:divide-amber-700 dark:bg-gray-800">
                @foreach ($counters['taxPayments']['lastYear'] as $currency => $income)
                  <tr class="hover:bg-amber-50 dark:hover:bg-amber-900/10 transition-colors">
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-amber-900 dark:text-white">{{ $currency }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-700 dark:text-amber-300">{{ $income->count }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-amber-600 dark:text-amber-400">
                      {{ Currency::formatForDisplay($income->price) }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-orange-600 dark:text-orange-400">
                      {{ Currency::formatForDisplay($income->taxes) }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                      {{ Currency::formatForDisplay($income->total) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>

      <!-- This Year Tax -->
      <div class="rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-100 p-6 shadow-sm dark:from-emerald-900/20 dark:to-teal-900/20 border border-emerald-200 dark:border-emerald-800">
        <div class="mb-6 flex items-center justify-between">
          <h3 class="text-lg font-bold text-emerald-900 dark:text-white">{{ __('This Year Tax') }}</h3>
          <x-tooltip content="{{ __('Payments in this time window') }}: {{ $counters['taxPayments']['thisYear']->timeStart }} - {{ $counters['taxPayments']['thisYear']->timeEnd }}" pos="left">
            <x-icon icon="mingcute:information-line" height="20" width="20" class="text-emerald-400 hover:text-emerald-600 dark:hover:text-emerald-300"></x-icon>
          </x-tooltip>
        </div>

        @if (!$counters['taxPayments']['thisYear']->count())
          <div class="text-center py-8">
            <div class="mx-auto h-16 w-16 rounded-full bg-emerald-50 dark:bg-emerald-900/20 flex items-center justify-center mb-4">
              <svg class="h-8 w-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"></path>
              </svg>
            </div>
            <p class="text-emerald-600 dark:text-emerald-400">{{ __('No tax payments this year.') }}</p>
          </div>
        @else
          <div class="overflow-hidden rounded-xl border border-emerald-200 dark:border-emerald-700">
            <table class="min-w-full divide-y divide-emerald-200 dark:divide-emerald-700">
              <thead class="bg-gradient-to-r from-emerald-50 to-teal-50 dark:from-emerald-900/20 dark:to-teal-900/20">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Currency') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Payments') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Base Amount') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Total Taxes') }}</th>
                  <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-emerald-700 dark:text-emerald-300">{{ __('Total Amount') }}</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-emerald-200 bg-white dark:divide-emerald-700 dark:bg-gray-800">
                @foreach ($counters['taxPayments']['thisYear'] as $currency => $income)
                  <tr class="hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-colors">
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-emerald-900 dark:text-white">{{ $currency }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-emerald-700 dark:text-emerald-300">{{ $income->count }}</td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm text-emerald-600 dark:text-emerald-400">
                      {{ Currency::formatForDisplay($income->price) }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-orange-600 dark:text-orange-400">
                      {{ Currency::formatForDisplay($income->taxes) }}
                    </td>
                    <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                      {{ Currency::formatForDisplay($income->total) }}
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </x-container>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // تأثيرات تفاعلية إضافية
    const cards = document.querySelectorAll('.group');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });

    // تأثيرات للجداول
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
});
</script>
@endpush