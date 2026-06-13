@props(['title', 'desc', 'icon' => null, 'href' => '#', 'num' => null])

<a href="{{ $href }}" class="group relative flex flex-col h-full bg-white p-8 lg:p-10 rounded-sm border border-line shadow-sm hover:shadow-lg hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 overflow-hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
    @if($num)
        <span class="absolute top-6 right-8 font-display text-6xl font-bold text-navy-100/70 select-none" aria-hidden="true">{{ $num }}</span>
    @endif

    @if($icon)
        <div class="w-14 h-14 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center mb-8" aria-hidden="true">
            {!! $icon !!}
        </div>
    @endif

    <h3 class="font-display font-semibold text-2xl text-navy-900 mb-4 group-hover:text-brass-700 transition-colors">{{ $title }}</h3>
    <p class="text-slate-500 font-sans leading-relaxed flex-1 mb-8">
        {{ $desc }}
    </p>

    <span class="inline-flex items-center text-sm font-semibold text-navy-800 border-t border-line pt-5 group-hover:text-brass-700 transition-colors">
        Jelajahi Divisi
        <svg class="w-4 h-4 ml-1.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
    </span>
</a>
