@extends('layouts.app')

@section('title', 'Galeri - KGP')
@section('meta_description', 'Galeri dokumentasi kegiatan dan proyek PT. Kreasindo Graha Persada: Divisi IT, Interior, Sipil, dan event perusahaan.')

@php
    $badgeType = fn (string $div) => in_array($div, ['it', 'interior', 'sipil', 'event'], true) ? $div : 'it';
    $divisionLabel = fn (string $div) => \App\Http\Controllers\PageController::galleryDivisionLabel($div);

    // Filter aktif dari query string (sudah divalidasi controller).
    $activeDivision = request('divisi', '');

    $btnActive = 'bg-navy-900 text-white border-navy-900';
    $btnIdle = 'bg-white text-slate-600 border-line hover:border-navy-800 hover:text-navy-900';
    $btnBase = 'px-5 py-2 rounded-sm text-sm font-semibold border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500';
@endphp

@section('content')

<x-page-header eyebrow="Dokumentasi" title="Galeri Kegiatan"
               description="Dokumentasi momen-momen penting dari perjalanan dan proyek KGP." />

<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($galleries->isEmpty() && $activeDivision === '')
            <x-empty-state message="Belum ada album galeri yang dipublikasikan." />
        @else
            @if(count($divisions) > 1)
                <div class="flex flex-wrap justify-center gap-2 mb-12" role="group" aria-label="Filter album">
                    <a href="{{ route('gallery.index') }}" class="{{ $btnBase }} {{ $activeDivision === '' ? $btnActive : $btnIdle }}">Semua</a>
                    @foreach($divisions as $key => $label)
                        <a href="{{ route('gallery.index', ['divisi' => $key]) }}" class="{{ $btnBase }} {{ $activeDivision === $key ? $btnActive : $btnIdle }}">{{ $label }}</a>
                    @endforeach
                </div>
            @endif

            @if($galleries->isEmpty())
                <x-empty-state message="Tidak ada album yang cocok dengan filter Anda." />
            @endif

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                @foreach($galleries as $album)
                    <div>
                        <a href="{{ route('gallery.show', $album->slug) }}" class="group flex flex-col h-full bg-white rounded-sm overflow-hidden border border-line shadow-sm hover:shadow-lg hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
                            <div class="relative aspect-[4/3] bg-navy-100 overflow-hidden">
                                @if($album->cover_image)
                                    <img src="{{ asset('storage/'.$album->cover_image) }}" alt="{{ $album->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-navy-900/50 via-transparent to-transparent" aria-hidden="true"></div>
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-400">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z"></path></svg>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <x-badge :type="$badgeType($album->division)">{{ $divisionLabel($album->division) }}</x-badge>
                                </div>
                                <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 bg-navy-900/80 text-white text-xs font-semibold px-2.5 py-1 rounded-sm tabular">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    {{ $album->photos_count }} Foto
                                </span>
                            </div>
                            <div class="p-5">
                                <h3 class="font-display font-semibold text-lg text-navy-900 leading-snug group-hover:text-brass-700 transition-colors">{{ $album->title }}</h3>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>

            @if($galleries->hasPages())
                <div class="mt-12">
                    <x-pagination :paginator="$galleries->onEachSide(1)" />
                </div>
            @endif
        @endif
    </div>
</section>

@endsection
