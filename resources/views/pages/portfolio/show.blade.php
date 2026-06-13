@extends('layouts.app')

@section('title', $project->title . ' - Portofolio KGP')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($project->description ?: 'Proyek '.$project->title.' oleh PT. Kreasindo Graha Persada.'), 155))

@php
    $divisionLabel = match ($project->division) {
        'it' => 'IT',
        'interior' => 'Interior',
        'sipil' => 'Sipil',
        default => strtoupper($project->division),
    };

    $images = $project->images;
    $cover = $images->firstWhere('is_cover', true) ?? $images->first();
@endphp

@section('content')

<x-page-header :title="$project->title" :crumbs="['Portofolio' => route('portfolio.index')]">
    <div class="flex flex-wrap items-center gap-3 mt-6">
        <x-badge :type="in_array($project->division, ['it', 'interior', 'sipil'], true) ? $project->division : 'it'">Divisi {{ $divisionLabel }}</x-badge>
        @if($project->year)
            <span class="text-sm text-slate-400 tabular">{{ $project->year }}</span>
        @endif
        @if($project->client)
            <span class="text-sm text-slate-300">Klien: <strong class="text-white font-semibold">{{ $project->client->name }}</strong></span>
        @endif
    </div>
</x-page-header>

<section class="py-20 lg:py-28 bg-white" x-data="{ lightbox: false, imgSrc: '' }">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <!-- Galeri -->
        @if($images->isNotEmpty())
            <div class="grid md:grid-cols-2 gap-4 mb-14">
                <button type="button" class="aspect-[4/3] bg-navy-100 rounded-sm overflow-hidden md:col-span-2 cursor-pointer group focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500"
                        @click="lightbox = true; imgSrc = '{{ asset('storage/'.$cover->file_path) }}'" aria-label="Perbesar foto utama proyek">
                    <img src="{{ asset('storage/'.$cover->file_path) }}" alt="{{ $cover->caption ?? $project->title }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">
                </button>
                @foreach($images->where('id', '!=', $cover->id) as $img)
                    <button type="button" class="aspect-[4/3] bg-navy-100 rounded-sm overflow-hidden cursor-pointer group focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500"
                            @click="lightbox = true; imgSrc = '{{ asset('storage/'.$img->file_path) }}'" aria-label="Perbesar foto proyek">
                        <img src="{{ asset('storage/'.$img->file_path) }}" alt="{{ $img->caption ?? $project->title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-[1.02]">
                    </button>
                @endforeach
            </div>
        @endif

        <!-- Meta + deskripsi -->
        <div class="grid lg:grid-cols-3 gap-10 lg:gap-14">
            <div class="lg:col-span-2">
                <x-section-head eyebrow="Studi Kasus" title="Tentang Proyek Ini" class="mb-6!" />
                @if($project->description)
                    <div class="rich-text text-lg">{!! nl2br(e($project->description)) !!}</div>
                @else
                    <p class="text-slate-500">Deskripsi proyek belum tersedia.</p>
                @endif
            </div>

            <aside class="h-fit lg:sticky lg:top-28">
                <div class="bg-paper border border-line rounded-sm overflow-hidden">
                    <h3 class="font-display font-semibold text-lg text-white bg-navy-900 px-6 py-4">Detail Proyek</h3>
                    <dl class="px-6 py-5 space-y-5 text-sm">
                        @if($project->client)
                            <div>
                                <dt class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Klien</dt>
                                <dd class="font-semibold text-navy-900">{{ $project->client->name }}</dd>
                            </div>
                        @endif
                        @if($project->location)
                            <div>
                                <dt class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Lokasi</dt>
                                <dd class="font-semibold text-navy-900">{{ $project->location }}</dd>
                            </div>
                        @endif
                        @if($project->year)
                            <div>
                                <dt class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Tahun</dt>
                                <dd class="font-semibold text-navy-900 tabular">{{ $project->year }}</dd>
                            </div>
                        @endif
                        @if(! is_null($project->contract_value))
                            <div class="pt-4 border-t border-line">
                                <dt class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Nilai Kontrak</dt>
                                <dd class="font-display font-semibold text-lg text-brass-700 tabular">Rp {{ number_format($project->contract_value, 0, ',', '.') }}</dd>
                            </div>
                        @endif
                    </dl>
                    <div class="px-6 pb-6">
                        <x-button as="a" href="{{ route('contact') }}" variant="accent" class="w-full">Diskusikan Proyek Serupa</x-button>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <!-- Lightbox -->
    <div x-show="lightbox" x-cloak @keydown.escape.window="lightbox = false" @click.self="lightbox = false"
         class="fixed inset-0 z-[100] bg-navy-900/95 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Pratinjau foto proyek">
        <button @click="lightbox = false" class="absolute top-6 right-6 text-white hover:text-brass-300 cursor-pointer p-2" aria-label="Tutup pratinjau">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        <img :src="imgSrc" alt="Pratinjau" class="max-w-full max-h-full rounded-sm shadow-lg">
    </div>
</section>

@endsection
