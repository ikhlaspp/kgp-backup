@props([
    'variant' => 'primary',
    'as' => 'button',
    'href' => null,
    'size' => 'md',
])

@php
    $baseClasses = 'inline-flex items-center justify-center gap-2 rounded-sm font-semibold cursor-pointer transition-colors duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500 focus-visible:ring-offset-2';

    $sizes = [
        'sm' => 'px-4 py-2 text-[13px]',
        'md' => 'px-6 py-2.5 text-sm',
        'lg' => 'px-8 py-3.5 text-[15px]',
    ];

    $variants = [
        'primary' => 'bg-navy-800 text-white hover:bg-navy-700',
        'accent'  => 'bg-brass-500 text-navy-900 hover:bg-brass-300',
        'ghost'   => 'border border-navy-800/25 text-navy-800 hover:border-navy-800 hover:bg-navy-800 hover:text-white bg-transparent',
        'light'   => 'border border-white/40 text-white hover:bg-white hover:text-navy-900 bg-transparent',
    ];

    $classes = $baseClasses.' '.($sizes[$size] ?? $sizes['md']).' '.($variants[$variant] ?? $variants['primary']);
@endphp

@if ($as === 'a')
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
