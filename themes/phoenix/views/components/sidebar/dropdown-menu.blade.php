{{-- resources/views/components/sidebar/dropdown-menu.blade.php --}}
@props(['icon' => null, 'label' => null])

@php
    $openAttr = $attributes->get('open', 'false'); // expects "isManagementMenuOpen" or similar
    $toggleFn = $attributes->get('toggle-function', null); // expects "toggleManagementMenu"
    $collapsedAttr = $attributes->get('collapsed', 'false');
@endphp

<div class="relative">
    <button type="button"
            @if($toggleFn) @click="{{ $toggleFn }}()" @endif
            class="sidebar-item group w-full flex items-center px-3 py-3 rounded-xl transition-all duration-300 hover:bg-gray-700/50 hover:scale-105 hover-lift text-gray-400 hover:text-white">
        
        <span class="text-xl transition-transform duration-300 group-hover:scale-110">{!! $icon !!}</span>

        <span x-show="!({{ $collapsedAttr }})" x-cloak class="ml-3 font-medium text-sm flex-1 text-left">{{ $label }}</span>

        <svg x-show="!({{ $collapsedAttr }})" x-cloak class="w-4 h-4 transition-transform duration-300" 
             :class="{ 'rotate-180': {{ $openAttr }} }" 
             fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    {{-- القائمة الداخلية (العناصر) تظهر حسب المتغيّر --}}
    <div x-show="{{ $openAttr }}" x-cloak
         x-transition:enter="transition-all ease-in-out duration-300"
         x-transition:enter-start="opacity-0 max-h-0 -translate-y-2"
         x-transition:enter-end="opacity-100 max-h-96 translate-y-0"
         x-transition:leave="transition-all ease-in-out duration-300"
         x-transition:leave-start="opacity-100 max-h-96 translate-y-0"
         x-transition:leave-end="opacity-0 max-h-0 -translate-y-2"
         class="mt-2 ml-4 space-y-1 overflow-hidden rounded-lg bg-gray-800/50 backdrop-blur-xl border border-gray-700/50 shadow-xl">
        {{ $slot }}
    </div>
</div>