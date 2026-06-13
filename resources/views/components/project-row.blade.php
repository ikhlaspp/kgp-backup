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

<a href="{{ $href }}" class="group flex items-center gap-4 sm:gap-6 p-4 sm:p-5 rounded-sm bg-card border border-line shadow-sm hover:shadow-lg hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
    <div class="relative w-24 sm:w-36 aspect-[4/3] flex-shrink-0 overflow-hidden rounded-sm bg-navy-100">
        @if($cover)
            <img src="{{ $cover }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"></path></svg>
            </div>
        @endif
    </div>

    <div class="flex-1 min-w-0">
        <div class="mb-1.5">
            <x-badge :type="$badgeType">{{ $divisionLabel }}</x-badge>
        </div>
        <h3 class="font-display font-semibold text-base sm:text-lg text-navy-900 leading-snug group-hover:text-brass-700 transition-colors">{{ $title }}</h3>
        <p class="text-[13px] text-slate-500 font-sans mt-1">
            {{ $client }}@if($year) <span aria-hidden="true">&middot;</span> {{ $year }}@endif
        </p>
        @if(! is_null($value))
            <p class="sm:hidden mt-2 font-display font-semibold text-sm text-brass-700 tabular">Rp {{ number_format((int) $value, 0, ',', '.') }}</p>
        @endif
    </div>

    @if(! is_null($value))
        <div class="hidden sm:block flex-shrink-0 text-right">
            <p class="text-xs text-slate-500 font-sans mb-1">Nilai Kontrak</p>
            <p class="font-display font-semibold text-sm text-brass-700 tabular">Rp {{ number_format((int) $value, 0, ',', '.') }}</p>
        </div>
    @endif
</a>
