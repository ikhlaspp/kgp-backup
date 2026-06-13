@props(['title', 'category' => null, 'size' => null, 'year' => null, 'href' => '#'])

<div class="flex items-center justify-between gap-4 p-4 sm:p-5 bg-white border border-line rounded-sm hover:border-brass-500/50 hover:shadow-sm transition-[box-shadow,border-color] duration-200">
    <div class="flex items-center gap-4 min-w-0">
        <div class="w-11 h-11 bg-navy-900 text-brass-300 rounded-sm flex items-center justify-center flex-shrink-0" aria-hidden="true">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
        </div>
        <div class="min-w-0">
            <h4 class="font-sans font-semibold text-navy-900 text-sm truncate">{{ $title }}</h4>
            <div class="text-xs text-slate-500 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                @if($category)<span>{{ $category }}</span>@endif
                @if($year)<span aria-hidden="true">&bull;</span><span>{{ $year }}</span>@endif
                @if($size)<span aria-hidden="true">&bull;</span><span>{{ $size }}</span>@endif
            </div>
        </div>
    </div>
    <a href="{{ $href }}" class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-navy-900 bg-brass-100 hover:bg-brass-500 rounded-sm transition-colors flex-shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500" title="Unduh {{ $title }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
        <span class="hidden sm:inline">Unduh</span>
        <span class="sr-only sm:hidden">Unduh {{ $title }}</span>
    </a>
</div>
