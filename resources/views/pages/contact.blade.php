@extends('layouts.app')

@section('title', 'Kontak - KGP')
@section('meta_description', 'Hubungi PT. Kreasindo Graha Persada di Depok: alamat kantor, telepon, email, media sosial, dan lokasi Google Maps.')

@php
    $address = $settings['contact_address'] ?? 'Depok, Jawa Barat';
    $phone = $settings['contact_phone'] ?? null;
    $whatsapp = $settings['contact_whatsapp'] ?? null;
    $email = $settings['contact_email'] ?? null;
    $hours = $settings['contact_hours'] ?? 'Senin - Jumat (08:00 - 17:00 WIB)';

    $socials = collect([
        'Instagram' => $settings['social_instagram'] ?? null,
        'LinkedIn' => $settings['social_linkedin'] ?? null,
        'Facebook' => $settings['social_facebook'] ?? null,
    ])->filter();

    $mapSrc = 'https://maps.google.com/maps?q='.urlencode($address).'&output=embed';
    $waNumber = $whatsapp ? preg_replace('/[^0-9]/', '', $whatsapp) : null;
@endphp

@section('content')

<x-page-header eyebrow="Kontak" title="Hubungi Kami"
               description="Kami siap mendengarkan kebutuhan Anda. Temukan informasi kontak resmi kami di bawah ini." />

<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-start">

            <!-- Contact Info -->
            <div class="space-y-8">
                <div>
                    <x-section-head eyebrow="Informasi Resmi" title="Informasi Kontak" class="mb-8!" />

                    <ul class="grid sm:grid-cols-2 gap-4">
                        <li class="sm:col-span-2 flex items-start gap-4 p-5 bg-paper border border-line rounded-sm">
                            <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Alamat Kantor</h3>
                                <p class="text-navy-900 font-medium leading-relaxed">{{ $address }}</p>
                            </div>
                        </li>

                        @if($phone)
                            <li class="flex items-start gap-4 p-5 bg-paper border border-line rounded-sm">
                                <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Telepon</h3>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-navy-900 font-medium hover:text-brass-700 transition-colors">{{ $phone }}</a>
                                </div>
                            </li>
                        @endif

                        @if($whatsapp)
                            <li class="flex items-start gap-4 p-5 bg-paper border border-line rounded-sm">
                                <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">WhatsApp</h3>
                                    @if($waNumber)
                                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="text-navy-900 font-medium hover:text-brass-700 transition-colors">{{ $whatsapp }}</a>
                                    @else
                                        <span class="text-navy-900 font-medium">{{ $whatsapp }}</span>
                                    @endif
                                </div>
                            </li>
                        @endif

                        @if($email)
                            <li class="flex items-start gap-4 p-5 bg-paper border border-line rounded-sm">
                                <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Email</h3>
                                    <a href="mailto:{{ $email }}" class="text-navy-900 font-medium hover:text-brass-700 transition-colors break-all">{{ $email }}</a>
                                </div>
                            </li>
                        @endif

                        <li class="flex items-start gap-4 p-5 bg-paper border border-line rounded-sm">
                            <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <h3 class="text-xs font-semibold tracking-[0.12em] uppercase text-slate-500 mb-1">Jam Operasional</h3>
                                <p class="text-navy-900 font-medium">{{ $hours }}</p>
                            </div>
                        </li>
                    </ul>

                    @if($socials->isNotEmpty())
                        <div class="flex flex-wrap gap-3 mt-8">
                            @foreach($socials as $platform => $link)
                                <a href="{{ $link }}" target="_blank" rel="noopener" class="px-4 py-2 text-sm font-semibold text-navy-900 border border-line rounded-sm hover:border-brass-500 hover:bg-brass-100 transition-colors">{{ $platform }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="relative overflow-hidden bg-navy-900 text-white p-8 rounded-sm">
                    <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
                    <div class="relative flex items-start gap-5">
                        <div class="w-12 h-12 bg-brass-500 text-navy-900 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-display font-semibold text-xl mb-2">Punya Pertanyaan Spesifik?</h3>
                            <p class="text-sm text-slate-300 leading-relaxed mb-3">Tanyakan langsung ke asisten cerdas kami untuk respon cepat 24/7.</p>
                            <p class="text-xs font-semibold text-brass-300 uppercase tracking-[0.14em]">Gunakan Widget Chat di Pojok Kanan Bawah</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="h-full min-h-[420px] lg:min-h-[560px] bg-navy-100 rounded-sm overflow-hidden border border-line shadow-md lg:sticky lg:top-28">
                <iframe
                    src="{{ $mapSrc }}"
                    title="Peta lokasi kantor PT. Kreasindo Graha Persada"
                    class="w-full h-full border-0"
                    style="min-height: 420px;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </div>
</section>

@endsection
