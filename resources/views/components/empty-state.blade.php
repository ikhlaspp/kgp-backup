@props(['message' => 'Belum ada data yang tersedia.', 'icon' => null])

<div class="flex flex-col items-center justify-center py-16 px-4 text-center bg-paper2 rounded-sm border border-line border-dashed">
    <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-slate-400 mb-5 shadow-sm" aria-hidden="true">
        @if($icon)
            {!! $icon !!}
        @else
            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
        @endif
    </div>
    <p class="text-slate-500 font-sans text-sm max-w-sm leading-relaxed">{{ $message }}</p>
</div>
