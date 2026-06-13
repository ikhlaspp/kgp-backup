@props(['type' => 'it'])

@php
    $types = [
        'it'       => 'bg-navy-100 text-navy-700',
        'interior' => 'bg-brass-100 text-brass-700',
        'sipil'    => 'bg-success/10 text-success',
        'event'    => 'bg-info/10 text-info',
        'me'       => 'bg-warning/10 text-warning',
        'ok'       => 'bg-success/10 text-success',
        'warn'     => 'bg-warning/10 text-warning',
        'neutral'  => 'bg-slate-300/30 text-slate-700',
    ];

    $classes = 'inline-flex items-center px-2.5 py-1 text-[11px] font-semibold tracking-wide uppercase rounded-full '.($types[$type] ?? $types['it']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
