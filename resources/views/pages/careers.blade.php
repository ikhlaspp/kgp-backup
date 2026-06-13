@extends('layouts.app')

@section('title', 'Karir - KGP')
@section('meta_description', 'Lowongan kerja terbaru di PT. Kreasindo Graha Persada untuk Divisi IT dan Interior. Bergabunglah bersama tim profesional kami.')

@php
    $divisionLabels = ['it' => 'IT', 'interior' => 'Interior', 'me' => 'ME', 'umum' => 'Umum'];
    $typeLabels = ['full_time' => 'Full-time', 'part_time' => 'Part-time', 'contract' => 'Kontrak', 'internship' => 'Magang'];
@endphp

@section('content')

<x-page-header eyebrow="Bergabung Bersama Kami" title="Karir di KGP" current="Karir"
               description="Bergabunglah bersama kami untuk menciptakan solusi inovatif dan berdampak bagi kemajuan teknologi serta desain di Indonesia." />

<!-- Nilai bekerja di KGP -->
<section class="py-16 lg:py-20 bg-white border-b border-line">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-3 gap-6 max-w-4xl mx-auto">
            @foreach([
                ['Proyek Bermakna', 'Terlibat langsung dalam proyek institusi strategis nasional.', 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z'],
                ['Tim Profesional', 'Bekerja bersama spesialis IT, arsitek, dan engineer berpengalaman.', 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z'],
                ['Bertumbuh Bersama', 'Kesempatan pengembangan keahlian dan jenjang karir yang jelas.', 'M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941'],
            ] as [$title, $desc, $icon])
                <div class="text-center px-4">
                    <div class="w-12 h-12 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center mx-auto mb-4" aria-hidden="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"></path></svg>
                    </div>
                    <h3 class="font-display font-semibold text-lg text-navy-900 mb-2">{{ $title }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
        <x-section-head eyebrow="Posisi Tersedia" title="Lowongan Terbuka"
                        sub="Temukan posisi yang sesuai dengan passion dan keahlian Anda." :center="true" />

        @if($careers->isNotEmpty())
            <div class="space-y-4">
                @foreach($careers as $job)
                    @php $isClosed = $job->deadline && $job->deadline->isPast(); @endphp
                    <x-career-item
                        :title="$job->title"
                        :division="$divisionLabels[$job->division] ?? ucfirst($job->division)"
                        :type="$typeLabels[$job->employment_type] ?? $job->employment_type"
                        :deadline="$job->deadline?->locale('id')->isoFormat('D MMMM Y')"
                        :closed="$isClosed"
                    />
                @endforeach
            </div>
        @else
            <x-empty-state message="Saat ini belum ada lowongan terbuka. Silakan periksa kembali nanti." />
        @endif
    </div>
</section>

@endsection
