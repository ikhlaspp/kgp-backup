@props(['title', 'division', 'year', 'client', 'cover', 'href' => '#', 'value' => null])

@php
    $divisionLabel = match ($division) {
        'it' => 'Divisi IT',
        'interior' => 'Divisi Interior',
        'sipil' => 'Divisi Sipil',
        default => strtoupper($division),
    };
    $badgeType = in_array($division, ['it', 'interior', 'sipil'], true) ? $division : 'it';
@endphp

<a href="{{ $href }}" class="group flex flex-col h-full overflow-hidden rounded-sm bg-card border border-line shadow-sm hover:shadow-lg hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
    <div class="relative aspect-[4/3] overflow-hidden bg-navy-100">
        @if($cover)
            <img src="{{ $cover }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-900/50 via-transparent to-transparent" aria-hidden="true"></div>
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"></path></svg>
            </div>
        @endif
        <div class="absolute top-3 left-3">
            <x-badge :type="$badgeType">{{ $divisionLabel }}</x-badge>
        </div>
    </div>
    <div class="flex flex-col flex-1 p-5">
        <h3 class="font-display font-semibold text-lg text-navy-900 leading-snug mb-2 group-hover:text-brass-700 transition-colors">{{ $title }}</h3>
        <p class="text-[13px] text-slate-500 font-sans mt-auto">
            {{ $client }}@if($year) <span aria-hidden="true">&middot;</span> {{ $year }}@endif
        </p>
        @if(! is_null($value))
            <p class="mt-3 pt-3 border-t border-line font-display font-semibold text-sm text-brass-700 tabular">Rp {{ number_format((int) $value, 0, ',', '.') }}</p>
        @endif
    </div>
</a>
