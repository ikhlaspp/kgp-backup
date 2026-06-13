@props(['value', 'label', 'suffix' => ''])

<div class="text-center lg:text-left" x-data="{ count: 0, target: {{ $value }}, duration: 1800, start: null }"
     x-intersect.once="
        start = performance.now();
        const animate = (time) => {
            const progress = Math.min((time - start) / duration, 1);
            count = Math.floor(progress * target);
            if (progress < 1) requestAnimationFrame(animate);
        };
        requestAnimationFrame(animate);
     ">
    <div class="font-display text-4xl lg:text-5xl font-bold text-brass-500 mb-2 tabular">
        <span x-text="count">0</span>{{ $suffix }}
    </div>
    <div class="font-sans text-slate-300 text-xs font-semibold tracking-[0.18em] uppercase">{{ $label }}</div>
</div>
