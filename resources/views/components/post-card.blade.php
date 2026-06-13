@props(['title', 'category', 'date', 'cover', 'href' => '#', 'excerpt' => null])

<a href="{{ $href }}" class="group flex flex-col h-full overflow-hidden rounded-sm bg-card border border-line shadow-sm hover:shadow-lg hover:border-brass-500/50 transition-[box-shadow,border-color] duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500">
    <div class="aspect-[16/9] overflow-hidden bg-navy-100">
        @if($cover)
            <img src="{{ $cover }}" alt="{{ $title }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400">
                <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"></path></svg>
            </div>
        @endif
    </div>
    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center gap-2.5 mb-3">
            @if($category)
                <span class="text-[11px] font-semibold tracking-wide uppercase text-brass-700 bg-brass-100 px-2.5 py-1 rounded-full">{{ $category }}</span>
            @endif
            <time class="text-xs text-slate-500">{{ $date }}</time>
        </div>
        <h3 class="font-display font-semibold text-lg text-navy-900 leading-snug group-hover:text-brass-700 transition-colors">{{ $title }}</h3>
        @if($excerpt)
            <p class="text-sm text-slate-500 leading-relaxed mt-2 line-clamp-2">{{ $excerpt }}</p>
        @endif
        <span class="inline-flex items-center text-[13px] font-semibold text-brass-700 mt-4 pt-1">
            Baca Selengkapnya
            <svg class="w-3.5 h-3.5 ml-1.5 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </span>
    </div>
</a>
