@props(['num' => null, 'eyebrow' => null, 'title', 'sub' => null, 'center' => false])

<div {{ $attributes->merge(['class' => 'mb-12 lg:mb-16 '.($center ? 'text-center' : '')]) }}>
    <div class="flex items-center gap-4 mb-4 {{ $center ? 'justify-center' : '' }}">
        @if($num)
            <span class="font-display text-sm font-bold text-brass-700 tracking-widest">{{ $num }}</span>
            <span class="h-px w-10 bg-brass-500" aria-hidden="true"></span>
        @endif
        @if($eyebrow)
            <span class="font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-700">{{ $eyebrow }}</span>
        @endif
    </div>
    <h2 class="font-display text-3xl md:text-4xl text-navy-900 font-semibold tracking-tight">{{ $title }}</h2>
    @if($sub)
        <p class="text-slate-500 font-sans text-lg leading-relaxed mt-4 max-w-2xl {{ $center ? 'mx-auto' : '' }}">{{ $sub }}</p>
    @endif
</div>
