@props(['name', 'logo' => null])

<div title="{{ $name }}" class="flex items-center justify-center min-h-[96px] p-6 bg-white border border-line rounded-sm transition-all duration-200 grayscale hover:grayscale-0 opacity-75 hover:opacity-100 hover:border-brass-500/40 hover:shadow-sm">
    @if($logo)
        <img src="{{ $logo }}" alt="{{ $name }}" loading="lazy" class="max-h-12 max-w-full object-contain">
    @else
        <span class="font-sans font-semibold text-slate-500 text-center text-sm leading-snug">{{ $name }}</span>
    @endif
</div>
