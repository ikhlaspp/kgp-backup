<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-700']) }}>
    <span class="h-px w-8 bg-brass-500" aria-hidden="true"></span>
    <span>{{ $slot }}</span>
</div>
