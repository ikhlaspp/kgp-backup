@props(['title', 'division', 'type', 'deadline' => null, 'href' => '#', 'closed' => false])

<div class="p-6 bg-white border border-line rounded-sm hover:border-brass-500/50 hover:shadow-md transition-[box-shadow,border-color] duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $closed ? 'opacity-60' : '' }}">
    <div>
        <h3 class="font-display font-semibold text-xl text-navy-900 mb-2.5">{{ $title }}</h3>
        <div class="flex flex-wrap items-center gap-3 text-sm text-slate-500">
            <x-badge :type="strtolower($division) === 'it' ? 'it' : 'interior'">Divisi {{ $division }}</x-badge>
            <span class="inline-flex items-center"><svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>{{ $type }}</span>
            @if($closed)
                <span class="inline-flex items-center px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide rounded-full bg-slate-300/40 text-slate-700">Ditutup</span>
            @elseif($deadline)
                <span class="inline-flex items-center text-warning font-medium"><svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>Tutup: {{ $deadline }}</span>
            @endif
        </div>
    </div>
    @if($closed)
        <span class="text-sm font-semibold text-slate-400 flex-shrink-0">Lowongan Ditutup</span>
    @else
        <x-button as="a" href="{{ $href }}" variant="ghost" class="flex-shrink-0">Lihat Detail</x-button>
    @endif
</div>
