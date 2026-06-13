@props(['paginator'])

@php
    // Replikasi LengthAwarePaginator::elements() (protected) agar jendela
    // first/slider/last bawaan Laravel bisa dirender dengan gaya situs publik.
    $elements = [];
    if ($paginator->hasPages()) {
        $window = \Illuminate\Pagination\UrlWindow::make($paginator);
        $elements = array_filter([
            $window['first'],
            is_array($window['slider']) ? '...' : null,
            $window['slider'],
            is_array($window['last']) ? '...' : null,
            $window['last'],
        ]);
    }

    $current = $paginator->currentPage();
    $btnBase = 'grid h-10 place-items-center rounded-sm border text-sm font-semibold transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500';
    $btnIdle = 'bg-white text-slate-600 border-line hover:border-navy-800 hover:text-navy-900';
    $btnDisabled = 'bg-white text-slate-300 border-line cursor-default';
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center justify-center gap-1.5">
        {{-- Sebelumnya --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="{{ $btnBase }} {{ $btnDisabled }} w-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path></svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya" class="{{ $btnBase }} {{ $btnIdle }} w-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path></svg>
            </a>
        @endif

        {{-- Nomor halaman (dengan elipsis) --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="grid h-10 min-w-10 place-items-center px-1 text-sm text-slate-400">…</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $current)
                        <span aria-current="page" class="{{ $btnBase }} min-w-10 px-2 bg-navy-900 text-white border-navy-900 tabular">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}" class="{{ $btnBase }} {{ $btnIdle }} min-w-10 px-2 tabular">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Berikutnya --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya" class="{{ $btnBase }} {{ $btnIdle }} w-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path></svg>
            </a>
        @else
            <span aria-disabled="true" class="{{ $btnBase }} {{ $btnDisabled }} w-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path></svg>
            </span>
        @endif
    </nav>
@endif
