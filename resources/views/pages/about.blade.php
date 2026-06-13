@extends('layouts.app')

@section('title', 'Tentang Kami - KGP')
@section('meta_description', 'Profil PT. Kreasindo Graha Persada: sejarah, visi-misi, struktur organisasi, dan legalitas perusahaan (SBU, SIUP, SIUJK, NIB) sejak 2016.')

@section('content')

<x-page-header eyebrow="Profil Perusahaan" title="Mengenal KGP Lebih Dekat" current="Tentang Kami"
               description="Konsultan dan kontraktor di bidang Teknologi Informasi dan Desain Interior yang dipercaya instansi pemerintah, militer, dan swasta sejak 2016." />

<!-- Sejarah -->
<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5">
                <x-section-head eyebrow="Sejarah Kami" title="Tumbuh Bersama Kepercayaan Klien" class="mb-6!" />
            </div>
            <div class="lg:col-span-7">
                <p class="text-lg text-slate-700 leading-relaxed">{{ $company['history'] }}</p>
                <div class="grid grid-cols-3 gap-6 mt-10 pt-10 border-t border-line">
                    @foreach([['2016', 'Tahun Berdiri'], ['2', 'Divisi Utama'], ['4', 'Sektor Klien']] as [$num, $label])
                        <div>
                            <div class="font-display text-3xl font-bold text-brass-700 tabular">{{ $num }}</div>
                            <div class="text-xs font-semibold tracking-[0.14em] uppercase text-slate-500 mt-1.5">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visi & Misi -->
<section class="py-20 lg:py-28 bg-paper border-y border-line">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
            <div class="relative overflow-hidden bg-navy-900 text-white p-8 lg:p-10 rounded-sm">
                <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
                <div class="relative">
                    <div class="inline-flex items-center gap-3 font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-300 mb-5">
                        <span class="h-px w-8 bg-brass-500" aria-hidden="true"></span>
                        <span>Visi</span>
                    </div>
                    <h2 class="font-display text-2xl font-semibold mb-5">Visi Kami</h2>
                    <p class="text-slate-300 leading-relaxed text-lg">{{ $company['vision'] }}</p>
                </div>
            </div>

            <div class="bg-white border border-line p-8 lg:p-10 rounded-sm">
                <div class="inline-flex items-center gap-3 font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-700 mb-5">
                    <span class="h-px w-8 bg-brass-500" aria-hidden="true"></span>
                    <span>Misi</span>
                </div>
                <h2 class="font-display text-2xl font-semibold text-navy-900 mb-6">Misi Kami</h2>
                <ul class="space-y-4 text-slate-700">
                    @foreach($company['mission'] as $index => $item)
                        <li class="flex items-start gap-4">
                            <span class="w-7 h-7 rounded-full bg-brass-100 text-brass-700 flex items-center justify-center flex-shrink-0 text-xs font-bold font-display" aria-hidden="true">{{ $index + 1 }}</span>
                            <span class="leading-relaxed">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Direksi -->
<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-head num="02" title="Susunan Direksi" sub="Tim kepemimpinan kami yang berpengalaman dan berdedikasi." />

        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 lg:gap-8 max-w-4xl">
            @foreach($directors as $director)
                <div class="bg-white rounded-sm overflow-hidden border border-line group hover:border-brass-500/50 hover:shadow-md transition-[box-shadow,border-color] duration-200">
                    <div class="aspect-square bg-navy-100 relative">
                        @if($director['photo'])
                            <img src="{{ $director['photo'] }}" alt="{{ $director['name'] }}" loading="lazy" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-navy-700/30" aria-hidden="true">
                                <svg class="w-20 h-20" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd"></path></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-6 border-t-2 border-brass-500">
                        <h3 class="font-display font-semibold text-lg text-navy-900 mb-1">{{ $director['name'] }}</h3>
                        <p class="text-[13px] font-semibold tracking-wide uppercase text-brass-700">{{ $director['position'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Legalitas -->
<section class="py-20 lg:py-28 bg-paper border-t border-line">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center">
        <x-eyebrow class="mb-4 justify-center">Legalitas</x-eyebrow>
        <h2 class="font-display font-semibold text-3xl text-navy-900 tracking-tight mb-5">Perusahaan Resmi Berbadan Hukum</h2>
        <p class="text-slate-500 leading-relaxed mb-12">Kami adalah perusahaan berbadan hukum dengan dokumen legalitas lengkap dan terdaftar dalam sistem pengadaan barang/jasa elektronik pemerintah (LPSE).</p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-12">
            @foreach($legalities as $legality)
                <div class="bg-white border border-line rounded-sm px-4 py-7 flex flex-col items-center justify-center hover:border-brass-500/50 transition-colors">
                    <svg class="w-6 h-6 text-brass-500 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"></path></svg>
                    <span class="font-display font-bold text-xl text-navy-900 mb-1">{{ $legality['code'] }}</span>
                    <span class="font-sans text-xs text-slate-500 leading-snug">{{ $legality['label'] }}</span>
                </div>
            @endforeach
        </div>

        <x-button as="a" href="{{ route('documents') }}" variant="primary">Lihat Dokumen Legalitas</x-button>
    </div>
</section>

@endsection
