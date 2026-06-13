@extends('layouts.app')

@section('title', $gallery->title . ' - Galeri KGP')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($gallery->description ?: 'Album foto '.$gallery->title.' — dokumentasi PT. Kreasindo Graha Persada.'), 155))

@php
    $divisionLabel = \App\Http\Controllers\PageController::galleryDivisionLabel($gallery->division);
    $photos = $gallery->photos->map(fn ($p) => [
        'src' => asset('storage/'.$p->file_path),
        'caption' => $p->caption,
    ])->values();
@endphp

@section('content')

<x-page-header :title="$gallery->title" :description="$gallery->description"
               :crumbs="['Galeri' => route('gallery.index')]">
    <div class="flex items-center gap-3 mt-6">
        <x-badge :type="in_array($gallery->division, ['it', 'interior', 'sipil', 'event'], true) ? $gallery->division : 'it'">{{ $divisionLabel }}</x-badge>
        <span class="text-sm text-slate-400 tabular">{{ $gallery->photos->count() }} Foto</span>
    </div>
</x-page-header>

<section class="py-20 lg:py-28 bg-paper"
         x-data="{
            photos: {{ Js::from($photos) }},
            open: false,
            current: 0,
            show(i) { this.current = i; this.open = true; },
            close() { this.open = false; },
            next() { this.current = (this.current + 1) % this.photos.length; },
            prev() { this.current = (this.current - 1 + this.photos.length) % this.photos.length; }
         }"
         @keydown.escape.window="close()"
         @keydown.arrow-right.window="open && next()"
         @keydown.arrow-left.window="open && prev()">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($gallery->photos->isEmpty())
            <x-empty-state message="Album ini belum memiliki foto." />
        @else
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($gallery->photos as $index => $photo)
                    <button type="button" @click="show({{ $index }})" aria-label="Perbesar foto {{ $index + 1 }}"
                            class="aspect-square bg-navy-100 rounded-sm overflow-hidden cursor-pointer hover:shadow-md transition-shadow group focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
                        <img src="{{ asset('storage/'.$photo->file_path) }}" alt="{{ $photo->caption ?? $gallery->title }}" loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Lightbox -->
    <div x-show="open" x-cloak @click.self="close()" role="dialog" aria-modal="true" aria-label="Pratinjau foto album"
         class="fixed inset-0 z-[100] bg-navy-900/95 flex items-center justify-center p-4 select-none">
        <!-- Close -->
        <button @click="close()" class="absolute top-6 right-6 text-white hover:text-brass-300 cursor-pointer p-2" aria-label="Tutup pratinjau">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Prev -->
        <button x-show="photos.length > 1" @click="prev()" class="absolute left-4 md:left-8 text-white hover:text-brass-300 cursor-pointer p-2" aria-label="Foto sebelumnya">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </button>

        <!-- Image -->
        <div class="max-w-5xl max-h-full flex flex-col items-center" @click.stop>
            <img :src="photos[current]?.src" :alt="photos[current]?.caption || ''" class="max-w-full max-h-[80vh] rounded-sm shadow-lg object-contain">
            <p x-show="photos[current]?.caption" x-text="photos[current]?.caption" class="text-slate-200 text-sm mt-4 text-center"></p>
            <p class="text-slate-400 text-xs mt-2 tabular" x-text="(current + 1) + ' / ' + photos.length"></p>
        </div>

        <!-- Next -->
        <button x-show="photos.length > 1" @click="next()" class="absolute right-4 md:right-8 text-white hover:text-brass-300 cursor-pointer p-2" aria-label="Foto berikutnya">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
        </button>
    </div>
</section>

@endsection
