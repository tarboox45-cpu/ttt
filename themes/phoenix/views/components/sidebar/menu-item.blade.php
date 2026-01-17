{{-- resources/views/components/sidebar/menu-item.blade.php --}}
@props(['href' => '#', 'active' => false, 'icon' => null, 'label' => null, 'badge' => null, 'badgeColor' => 'gray'])

@php
    $badgeColors = [
        'gray' => 'bg-gray-500 text-white',
        'red' => 'bg-red-500 text-white',
        'green' => 'bg-green-500 text-white',
        'blue' => 'bg-blue-500 text-white',
        'yellow' => 'bg-yellow-500 text-black',
        'purple' => 'bg-purple-500 text-white',
    ];

    // نقرأ قيمة الـ attribute "collapsed" كما أرسلت (قد تكون 'sidebarCollapsed' أو 'true'/'false' أو تعبير Alpine)
    $collapsedAttr = $attributes->get('collapsed', 'false');
@endphp

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'sidebar-item group flex items-center px-3 py-3 rounded-xl transition-all duration-300 hover:bg-gray-700/50 hover:scale-105 hover-lift ' . ($active ? 'bg-gradient-to-r from-blue-500/20 to-purple-500/20 border-l-4 border-blue-400 text-white' : 'text-gray-400 hover:text-white')]) }}
   @click="addToRecent({id: '{{ $href }}', name: '{{ $label }}', icon: '{{ $icon }}', url: '{{ $href }}', time: 'Just now'})">

    <span class="text-xl transition-transform duration-300 group-hover:scale-110">{{ $icon }}</span>

    {{-- العنصر التالي يظهر/يخفي اعتمادًا على حالة Alpine المسماة في $collapsedAttr --}}
    <span x-show="!({{ $collapsedAttr }})" x-cloak class="ml-3 font-medium text-sm flex-1">
        {{ $label }}

        @if ($badge)
            <span class="px-2 py-1 text-xs rounded-full {{ $badgeColors[$badgeColor] ?? $badgeColors['gray'] }} transition-all duration-300 group-hover:scale-110 ml-2">
                {{ $badge }}
            </span>
        @endif
    </span>
</a>