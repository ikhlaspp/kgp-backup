@extends('layouts.app')

@section('title', $post->title . ' - Berita KGP')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 155))

@push('head')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->content), 155) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($post->thumbnail)
        <meta property="og:image" content="{{ asset('storage/'.$post->thumbnail) }}">
    @endif
@endpush

@section('content')

<x-page-header :title="$post->title" :crumbs="['Berita' => route('news.index')]"
               :current="\Illuminate\Support\Str::limit($post->title, 48)">
    <div class="flex flex-wrap items-center gap-3 mt-6 text-sm text-slate-300">
        @if($post->category)
            <span class="text-[11px] font-semibold tracking-wide uppercase text-navy-900 bg-brass-500 px-2.5 py-1 rounded-full">{{ $post->category->name }}</span>
        @endif
        <time class="text-slate-400">{{ $post->published_at?->locale('id')->isoFormat('D MMMM Y') }}</time>
        @if($post->author)
            <span class="text-slate-400" aria-hidden="true">&middot;</span>
            <span>Oleh: {{ $post->author->name }}</span>
        @endif
    </div>
</x-page-header>

<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
        @if($post->thumbnail)
            <figure class="aspect-[16/9] bg-navy-100 rounded-sm overflow-hidden border border-line shadow-md mb-12">
                <img src="{{ asset('storage/'.$post->thumbnail) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </figure>
        @endif

        <article class="rich-text text-lg mb-12">
            {!! nl2br(e($post->content)) !!}
        </article>

        @if($post->tags->isNotEmpty())
            <div class="border-t border-line pt-6 flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold tracking-[0.14em] uppercase text-slate-500 mr-2">Tags</span>
                @foreach($post->tags as $tag)
                    <span class="text-xs font-medium text-slate-700 bg-paper px-3 py-1.5 rounded-full border border-line">{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
    </div>
</section>

@if($related->isNotEmpty())
    <section class="py-20 lg:py-28 bg-paper border-t border-line">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
                <x-section-head eyebrow="Lanjutkan Membaca" title="Berita Terkait" class="mb-0!" />
                <x-button as="a" href="{{ route('news.index') }}" variant="ghost" class="flex-shrink-0">Semua Berita</x-button>
            </div>
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                @foreach($related as $item)
                    <x-post-card
                        :title="$item->title"
                        :category="$item->category?->name"
                        :date="$item->published_at?->locale('id')->isoFormat('D MMMM Y')"
                        :excerpt="$item->excerpt"
                        :cover="$item->thumbnail ? asset('storage/'.$item->thumbnail) : ''"
                        :href="route('news.show', $item->slug)"
                    />
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection
