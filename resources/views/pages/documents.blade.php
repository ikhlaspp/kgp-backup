@extends('layouts.app')

@section('title', 'Dokumen & Unduhan - KGP')
@section('meta_description', 'Unduh dokumen legal PT. Kreasindo Graha Persada: SBU, SIUP, SIUJK, NIB, Akta Perusahaan, dan profil perusahaan dalam format PDF.')

@php
    // Format ukuran file dari KB menjadi label ramah-baca.
    $fmtSize = function (?int $kb): ?string {
        if (! $kb) {
            return null;
        }
        return $kb >= 1024
            ? number_format($kb / 1024, 1).' MB'
            : $kb.' KB';
    };
@endphp

@section('content')

<x-page-header eyebrow="Transparansi" title="Dokumen & Unduhan"
               description="Akses profil perusahaan, brosur layanan, dan salinan dokumen legalitas KGP." />

<section class="py-20 lg:py-28 bg-paper" x-data="{ f: 'all' }">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        @if($documents->isEmpty())
            <x-empty-state message="Belum ada dokumen yang tersedia untuk diunduh." />
        @else
            @if($documents->count() > 1)
                <div class="flex flex-wrap justify-center gap-2 mb-12" role="group" aria-label="Filter kategori dokumen">
                    <button @click="f = 'all'" :class="f === 'all' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-600 border-line hover:border-navy-800 hover:text-navy-900'" class="px-5 py-2 rounded-sm text-sm font-semibold border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">Semua Kategori</button>
                    @foreach($documents->keys() as $cat)
                        <button @click="f = '{{ md5($cat) }}'" :class="f === '{{ md5($cat) }}' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-600 border-line hover:border-navy-800 hover:text-navy-900'" class="px-5 py-2 rounded-sm text-sm font-semibold border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">{{ $cat }}</button>
                    @endforeach
                </div>
            @endif

            <div>
                @foreach($documents as $category => $docs)
                    <div x-show="f === 'all' || f === '{{ md5($category) }}'" x-transition class="mb-12 last:mb-0">
                        <div class="flex items-center gap-4 mb-6">
                            <h2 class="font-display text-2xl text-navy-900 font-semibold tracking-tight">{{ $category }}</h2>
                            <div class="h-px bg-line flex-1" aria-hidden="true"></div>
                        </div>
                        <div class="space-y-3">
                            @foreach($docs as $doc)
                                <x-doc-item
                                    :title="$doc->title"
                                    :category="$category"
                                    :year="$doc->year"
                                    :size="$fmtSize($doc->file_size_kb)"
                                    :href="route('documents.download', $doc)"
                                />
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-14 p-6 bg-white border border-line rounded-sm flex flex-col sm:flex-row items-start sm:items-center gap-4">
                <svg class="w-6 h-6 text-brass-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"></path></svg>
                <p class="text-sm text-slate-500 leading-relaxed">Membutuhkan salinan dokumen lain untuk keperluan verifikasi pengadaan? <a href="{{ route('contact') }}" class="font-semibold text-brass-700 hover:text-navy-900 transition-colors">Hubungi tim kami</a> — kami siap membantu proses kualifikasi Anda.</p>
            </div>
        @endif
    </div>
</section>

@endsection
