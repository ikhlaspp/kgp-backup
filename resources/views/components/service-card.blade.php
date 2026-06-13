@props(['title', 'desc', 'icon' => null, 'href' => '#'])

<a href="{{ $href }}" class="group flex flex-col h-full bg-white p-6 md:p-8 rounded-sm border border-line shadow-sm hover:shadow-md hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
    @if($icon)
        <div class="w-12 h-12 bg-navy-800 text-brass-300 rounded-sm flex items-center justify-center mb-6 group-hover:bg-navy-700 transition-colors" aria-hidden="true">
            {!! $icon !!}
        </div>
    @endif
    <h3 class="font-display font-semibold text-xl text-navy-900 mb-3 group-hover:text-brass-700 transition-colors">{{ $title }}</h3>
    <p class="text-slate-500 font-sans text-sm leading-relaxed flex-1 mb-6">
        {{ $desc }}
    </p>
    <span class="inline-flex items-center text-sm font-semibold text-brass-700">
        Pelajari Selengkapnya
        <svg class="w-4 h-4 ml-1.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
    </span>
</a>
