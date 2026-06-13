@extends('layouts.app')

@section('title', 'Klien Kami - KGP')
@section('meta_description', 'Daftar instansi dan perusahaan dari berbagai sektor yang telah mempercayakan proyek IT dan Interior kepada PT. Kreasindo Graha Persada.')

@section('content')

<x-page-header eyebrow="Kepercayaan" title="Klien Kami"
               description="Sebuah kehormatan bagi kami dipercaya oleh berbagai instansi dan perusahaan terkemuka di Indonesia." />

<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        @forelse($categories as $key => $label)
            <div class="mb-16 last:mb-0">
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="font-display text-2xl text-navy-900 font-semibold tracking-tight">{{ $label }}</h2>
                    <span class="inline-flex items-center justify-center min-w-7 h-7 px-2 rounded-full bg-brass-100 text-brass-700 text-xs font-bold tabular">{{ $clients[$key]->count() }}</span>
                    <div class="h-px bg-line flex-1" aria-hidden="true"></div>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                    @foreach($clients[$key] as $client)
                        <x-client-logo
                            :name="$client->name"
                            :logo="$client->logo ? asset('storage/'.$client->logo) : null"
                        />
                    @endforeach
                </div>
            </div>
        @empty
            <x-empty-state message="Belum ada klien yang ditampilkan saat ini." />
        @endforelse
    </div>
</section>

<!-- CTA ringkas -->
<section class="py-16 bg-white border-t border-line">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-display text-2xl md:text-3xl font-semibold text-navy-900 tracking-tight mb-4">Jadilah Bagian dari Daftar Ini</h2>
        <p class="text-slate-500 mb-8">Kami siap membuktikan standar kerja yang sama untuk instansi Anda.</p>
        <x-button as="a" href="{{ route('contact') }}" variant="accent" size="lg">Mulai Kerja Sama</x-button>
    </div>
</section>

@endsection
