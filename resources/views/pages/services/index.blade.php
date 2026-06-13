@extends('layouts.app')

@section('title', 'Layanan Kami - KGP')
@section('meta_description', 'Layanan Divisi IT dan Divisi Interior KGP: pengembangan sistem, infrastruktur jaringan, keamanan, desain dan konstruksi interior profesional.')

@php
    // Ikon default per divisi (dipakai bila service->icon kosong).
    $divisionIcons = [
        'it' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>',
        'interior' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>',
        'me' => '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>',
    ];

    $firstDivision = array_key_first($divisions);
@endphp

@section('content')

<x-page-header eyebrow="Layanan" title="Layanan Kami"
               description="Kami menyediakan solusi menyeluruh melalui pilar-pilar utama bisnis kami: Teknologi Informasi dan Desain Interior." />

<section class="py-20 lg:py-28 bg-paper" x-data="{ tab: window.location.hash.substring(1) || '{{ $firstDivision }}' }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($divisions)
            <!-- Tabs -->
            <div class="flex justify-center mb-14">
                <div class="inline-flex flex-wrap justify-center bg-white border border-line rounded-sm p-1.5 shadow-sm" role="tablist" aria-label="Divisi layanan">
                    @foreach($divisions as $key => $label)
                        <button @click="tab = '{{ $key }}'" role="tab" :aria-selected="tab === '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-navy-900 text-white shadow' : 'text-slate-600 hover:text-navy-900'"
                                class="px-8 py-3 rounded-sm text-sm font-semibold transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Tab Content -->
            @foreach($divisions as $key => $label)
                <div x-show="tab === '{{ $key }}'" x-cloak
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="max-w-6xl mx-auto">
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($services[$key] as $service)
                            <x-service-card
                                :title="$service->title"
                                :desc="$service->excerpt"
                                :icon="$service->icon ?: ($divisionIcons[$key] ?? null)"
                                :href="route('services.show', $service->slug)"
                            />
                        @endforeach
                    </div>
                </div>
            @endforeach
        @else
            <x-empty-state message="Belum ada layanan yang tersedia saat ini." />
        @endif
    </div>
</section>

<!-- Proses Kerja -->
<section class="py-20 lg:py-28 bg-white border-t border-line">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-head eyebrow="Proses Kerja" title="Cara Kami Bekerja"
                        sub="Alur kerja yang terukur dan transparan di setiap tahap — dari konsultasi awal hingga dukungan purna jual." :center="true" />

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
            @foreach([
                ['Konsultasi & Survei', 'Kami memetakan kebutuhan, kondisi lapangan, dan batasan anggaran instansi Anda.'],
                ['Perencanaan & Desain', 'Tim menyusun proposal teknis, desain, dan jadwal kerja yang disepakati bersama.'],
                ['Eksekusi Terkendali', 'Pengerjaan dilakukan oleh tim spesialis dengan kontrol mutu dan progres berkala.'],
                ['Serah Terima & Dukungan', 'Dokumentasi lengkap, pelatihan pengguna, garansi, dan pemeliharaan berlanjut.'],
            ] as $index => [$step, $desc])
                <div class="relative p-6 lg:p-7 bg-paper border border-line rounded-sm">
                    <span class="font-display text-5xl font-bold text-navy-100 select-none" aria-hidden="true">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="font-display font-semibold text-lg text-navy-900 mt-4 mb-2">{{ $step }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@endsection
