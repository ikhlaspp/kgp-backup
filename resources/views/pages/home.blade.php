@extends('layouts.app')

@section('title', 'KGP - Beranda')
@section('meta_description', 'PT. Kreasindo Graha Persada — mitra terpercaya solusi Teknologi Informasi dan Desain Interior untuk instansi militer, pemerintah, BUMN, dan swasta dengan 37+ proyek sejak 2016.')

@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $org['site_name'] ?? 'PT. Kreasindo Graha Persada',
    'description' => $org['site_tagline'] ?? null,
    'url' => url('/'),
    'logo' => asset('favicon.ico'),
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => $org['contact_address'] ?? 'Depok, Jawa Barat',
        'addressCountry' => 'ID',
    ],
    'contactPoint' => array_filter([
        '@type' => 'ContactPoint',
        'contactType' => 'customer service',
        'telephone' => $org['contact_phone'] ?? null,
        'email' => $org['contact_email'] ?? null,
    ]),
    'sameAs' => array_values(array_filter([
        $org['social_instagram'] ?? null,
        $org['social_linkedin'] ?? null,
    ])),
]), JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
@endpush

@section('content')

<!-- Hero -->
<section class="relative overflow-hidden bg-navy-900 text-white">
    <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
    <div class="absolute -top-40 -right-40 w-[640px] h-[640px] bg-brass-glow" aria-hidden="true"></div>
    <div class="absolute -bottom-56 -left-40 w-[520px] h-[520px] bg-brass-glow opacity-60" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-40 pb-24 lg:pt-52 lg:pb-32">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-3 font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-300 mb-6">
                <span class="h-px w-8 bg-brass-500" aria-hidden="true"></span>
                <span>Konsultan &amp; Kontraktor IT — Interior</span>
            </div>

            <h1 class="font-display font-semibold tracking-tight text-4xl md:text-5xl lg:text-6xl leading-[1.1] mb-6 text-balance">
                Solusi Teknologi dan Ruang Kerja untuk <span class="text-brass-500">Institusi Terpercaya</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-300 leading-relaxed mb-10 max-w-2xl">
                PT. Kreasindo Graha Persada menghadirkan layanan Teknologi Informasi dan Desain Interior berstandar tinggi bagi instansi militer, pemerintah, BUMN, dan swasta — sejak 2016.
            </p>

            <div class="flex flex-wrap items-center gap-4 mb-12">
                <x-button as="a" href="{{ route('services.index') }}" variant="accent" size="lg">
                    Lihat Layanan Kami
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </x-button>
                <x-button as="a" href="{{ route('documents') }}" variant="light" size="lg">Unduh Profil Perusahaan</x-button>
            </div>

            <ul class="flex flex-wrap items-center gap-x-8 gap-y-3 text-[13px] text-slate-400">
                @foreach(['Terdaftar LPSE', 'Legalitas Lengkap (SBU, SIUP, SIUJK, NIB)', 'Berpengalaman Sejak 2016'] as $trust)
                    <li class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 text-brass-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        {{ $trust }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="absolute bottom-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-brass-500/60 to-transparent" aria-hidden="true"></div>
</section>

<!-- Stats -->
<section class="bg-navy-800 border-b border-navy-700" aria-label="Pencapaian perusahaan">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 lg:py-14">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-10">
            @foreach($stats as $stat)
                <x-stat :value="$stat['value']" :label="$stat['label']" :suffix="$stat['suffix']" />
            @endforeach
        </div>
    </div>
</section>

<!-- Divisi -->
<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <x-section-head eyebrow="Layanan Kami" title="Dua Divisi, Satu Standar Mutu"
                        sub="Setiap divisi didukung tim spesialis dengan proses kerja yang terukur — dari perencanaan hingga serah terima." :center="true" />

        <div class="grid md:grid-cols-2 gap-6 lg:gap-8 max-w-5xl mx-auto">
            @foreach($divisions as $index => $division)
                <x-division-card
                    :title="$division['title']"
                    :desc="$division['desc']"
                    :icon="$division['icon']"
                    :num="str_pad($index + 1, 2, '0', STR_PAD_LEFT)"
                    :href="route('services.show', $division['slug'])"
                />
            @endforeach
        </div>
    </div>
</section>

<!-- Mengapa KGP -->
<section class="py-20 lg:py-28 bg-white border-y border-line">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-4">
                <x-section-head eyebrow="Mengapa KGP" title="Mitra yang Akuntabel untuk Proyek Institusional" class="mb-6! lg:mb-8!" />
                <p class="text-slate-500 leading-relaxed mb-8">
                    Kami memahami standar pengadaan dan kebutuhan kepatuhan instansi pemerintah maupun korporasi — dan menerjemahkannya menjadi hasil kerja yang rapi, tepat waktu, dan terdokumentasi.
                </p>
                <x-button as="a" href="{{ route('about') }}" variant="ghost">Tentang Perusahaan</x-button>
            </div>

            <div class="lg:col-span-8 grid sm:grid-cols-2 gap-6">
                @foreach([
                    ['title' => 'Legalitas & Kepatuhan Lengkap', 'desc' => 'Berbadan hukum dengan SBU, SIUP, SIUJK, dan NIB — terdaftar dalam sistem pengadaan elektronik pemerintah (LPSE).', 'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
                    ['title' => 'Rekam Jejak Terbukti', 'desc' => 'Puluhan proyek IT dan Interior selesai untuk TNI, kementerian, BUMN, dan swasta di berbagai wilayah Indonesia.', 'icon' => 'M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0'],
                    ['title' => 'Tim Multidisiplin', 'desc' => 'Engineer perangkat lunak, arsitek interior, dan tenaga lapangan bersertifikat bekerja dalam satu koordinasi proyek.', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
                    ['title' => 'Pendampingan Purna Jual', 'desc' => 'Garansi pekerjaan, pemeliharaan berkala, dan dukungan teknis berlanjut setelah serah terima proyek.', 'icon' => 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'],
                ] as $why)
                    <div class="flex gap-4 p-6 rounded-sm border border-line bg-paper hover:border-brass-500/40 transition-colors">
                        <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $why['icon'] }}"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-lg text-navy-900 mb-1.5">{{ $why['title'] }}</h3>
                            <p class="text-sm text-slate-500 leading-relaxed">{{ $why['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Portofolio Unggulan -->
@if(count($featured))
<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12 lg:mb-16">
            <x-section-head num="01" title="Portofolio Unggulan"
                            sub="Karya terbaik dari Divisi IT dan Interior kami untuk berbagai instansi terkemuka." class="mb-0!" />
            <x-button as="a" href="{{ route('portfolio.index') }}" variant="ghost" class="flex-shrink-0">Lihat Semua Proyek</x-button>
        </div>

        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            @foreach($featured as $project)
                <x-project-card
                    :title="$project['title']"
                    :division="$project['division']"
                    :year="$project['year']"
                    :client="$project['client']"
                    :cover="$project['cover']"
                    :href="route('portfolio.show', $project['slug'])"
                />
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Klien -->
@if(count($clients))
<section class="py-16 lg:py-20 bg-paper2 border-y border-line">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <p class="text-center text-xs font-sans font-semibold text-slate-500 uppercase tracking-[0.24em] mb-10">Dipercaya oleh Institusi Terkemuka</p>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 md:gap-6 max-w-4xl mx-auto">
            @foreach($clients as $client)
                <x-client-logo :name="$client['name']" :logo="$client['logo']" />
            @endforeach
        </div>
        <div class="mt-10 text-center">
            <a href="{{ route('clients') }}" class="inline-flex items-center text-sm font-semibold text-brass-700 hover:text-navy-900 transition-colors">
                Lihat Semua Klien
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA -->
<section class="relative overflow-hidden bg-navy-900 text-white">
    <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-[560px] h-[560px] bg-brass-glow" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-20 lg:py-28 text-center">
        <h2 class="font-display text-3xl md:text-5xl font-semibold tracking-tight mb-6 text-balance">Siap Memulai Proyek Anda?</h2>
        <p class="text-slate-300 max-w-2xl mx-auto mb-10 text-lg leading-relaxed">
            Konsultasikan kebutuhan sistem IT maupun ruang interior instansi Anda — tim KGP akan membantu menyusun solusi yang tepat guna dan sesuai anggaran.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <x-button as="a" href="{{ route('contact') }}" variant="accent" size="lg">Hubungi Kami</x-button>
            <x-button as="a" href="{{ route('portfolio.index') }}" variant="light" size="lg">Pelajari Rekam Jejak Kami</x-button>
        </div>
    </div>
</section>

@endsection
