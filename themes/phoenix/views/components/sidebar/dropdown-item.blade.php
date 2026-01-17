{{-- resources/views/components/sidebar/dropdown-item.blade.php --}}
@props(['href' => '#', 'active' => false, 'icon' => null, 'label' => null])

@php
    $collapsedAttr = $attributes->get('collapsed', 'false');
@endphp

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'flex items-center px-3 py-2 text-sm transition-all duration-200 hover:bg-gray-700/50 hover:scale-105 rounded-lg mx-2 ' . ($active ? 'text-blue-400 bg-blue-500/10' : 'text-gray-400 hover:text-white')]) }}
   @click="addToRecent({id: '{{ $href }}', name: '{{ $label }}', icon: '{{ $icon }}', url: '{{ $href }}', time: 'Just now'})">
    
    <span class="text-lg mr-2">{!! $icon !!}</span>

    {{-- النص يظهر فقط لو الـ sidebar غير مطوي --}}
    <span x-show="!({{ $collapsedAttr }})" x-cloak>{{ $label }}</span>
</a