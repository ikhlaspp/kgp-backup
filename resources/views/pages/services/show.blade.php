@extends('layouts.app')

@section('title', $service->title . ' - Layanan KGP')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->description ?: 'Layanan '.$service->title.' dari PT. Kreasindo Graha Persada.'), 155))

@php
    $divisionLabel = match ($service->division) {
        'it' => 'IT',
        'interior' => 'Interior',
        'me' => 'Mekanikal & Elektrikal',
        default => strtoupper($service->division),
    };
@endphp

@section('content')

<x-page-header :title="$service->title" :description="$service->excerpt"
               :crumbs="['Layanan' => route('services.index')]">
    <div class="flex items-center gap-3 mt-6">
        <x-badge :type="in_array($service->division, ['it', 'interior', 'me'], true) ? $service->division : 'it'">Divisi {{ $divisionLabel }}</x-badge>
    </div>
</x-page-header>

<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        @if($service->cover_image)
            <figure class="rounded-sm overflow-hidden border border-line shadow-md mb-12">
                <img src="{{ asset('storage/' . $service->cover_image) }}" alt="{{ $service->title }}" class="w-full">
            </figure>
        @endif

        @if($service->description)
            <div class="rich-text text-lg mb-14">
                {!! nl2br(e($service->description)) !!}
            </div>
        @endif

        <div class="relative overflow-hidden bg-navy-900 text-white p-8 lg:p-12 rounded-sm text-center">
            <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
            <div class="relative">
                <h3 class="font-display text-2xl lg:text-3xl font-semibold tracking-tight mb-4">Tertarik dengan Layanan Ini?</h3>
                <p class="text-slate-300 mb-8 max-w-xl mx-auto">Tim ahli kami siap mendiskusikan kebutuhan teknis Anda lebih lanjut — tanpa biaya konsultasi awal.</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <x-button as="a" href="{{ route('contact') }}" variant="accent" size="lg">Mulai Konsultasi</x-button>
                    <x-button as="a" href="{{ route('portfolio.index') }}" variant="light" size="lg">Lihat Hasil Kerja Kami</x-button>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
