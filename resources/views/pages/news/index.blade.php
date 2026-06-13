@extends('layouts.app')

@section('title', 'Berita & Artikel - KGP')
@section('meta_description', 'Informasi terbaru seputar perusahaan, wawasan teknologi, dan tren desain interior dari PT. Kreasindo Graha Persada.')

@section('content')

<x-page-header eyebrow="Publikasi" title="Berita & Artikel"
               description="Informasi terbaru seputar perusahaan, wawasan teknologi, dan tren desain interior." />

<section class="py-20 lg:py-28 bg-paper">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">

            <!-- Main Content -->
            <div class="lg:col-span-2">
                @if($posts->isEmpty())
                    <x-empty-state message="Belum ada berita yang dipublikasikan." />
                @else
                    <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
                        @foreach($posts as $post)
                            <x-post-card
                                :title="$post->title"
                                :category="$post->category?->name"
                                :date="$post->published_at?->locale('id')->isoFormat('D MMMM Y')"
                                :excerpt="$post->excerpt"
                                :cover="$post->thumbnail ? asset('storage/'.$post->thumbnail) : ''"
                                :href="route('news.show', $post->slug)"
                            />
                        @endforeach
                    </div>

                    @if($posts->hasPages())
                        <div class="mt-12">
                            <x-pagination :paginator="$posts->onEachSide(1)" />
                        </div>
                    @endif
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="space-y-8">
                <div class="bg-white rounded-sm border border-line overflow-hidden">
                    <h2 class="font-display font-semibold text-lg text-white bg-navy-900 px-6 py-4">Kategori</h2>
                    <div class="p-6">
                        @if($categories->isEmpty())
                            <p class="text-sm text-slate-500">Belum ada kategori.</p>
                        @else
                            <ul class="space-y-1 font-sans text-slate-700 text-sm divide-y divide-line">
                                @foreach($categories as $category)
                                    <li class="flex items-center justify-between py-2.5 first:pt-0 last:pb-0">
                                        <span class="font-medium">{{ $category->name }}</span>
                                        <span class="inline-flex items-center justify-center min-w-6 h-6 px-1.5 rounded-full bg-paper2 text-slate-500 text-xs font-semibold tabular">{{ $category->posts_count }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>

                <div class="relative overflow-hidden bg-navy-900 text-white rounded-sm p-8">
                    <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
                    <div class="relative">
                        <h3 class="font-display font-semibold text-xl mb-3">Butuh Solusi IT atau Interior?</h3>
                        <p class="text-sm text-slate-300 leading-relaxed mb-6">Diskusikan kebutuhan instansi Anda bersama tim spesialis kami.</p>
                        <x-button as="a" href="{{ route('contact') }}" variant="accent" size="sm">Hubungi Kami</x-button>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</section>

@endsection
