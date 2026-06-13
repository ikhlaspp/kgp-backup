{{-- Hero header for inner public pages: breadcrumbs + eyebrow + title + lede.
     $crumbs: array label => url for ancestors; the current page label is the title. --}}
@props(['eyebrow' => null, 'title', 'description' => null, 'crumbs' => [], 'current' => null])

<section class="relative overflow-hidden bg-navy-900 text-white">
    <div class="absolute inset-0 bg-blueprint" aria-hidden="true"></div>
    <div class="absolute -top-32 -right-32 w-[480px] h-[480px] bg-brass-glow" aria-hidden="true"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-36 pb-16 lg:pt-44 lg:pb-20">
        <nav aria-label="Breadcrumb" class="mb-6">
            <ol class="flex flex-wrap items-center gap-2 text-[13px] text-slate-400">
                <li><a href="{{ route('home') }}" class="hover:text-brass-300 transition-colors">Beranda</a></li>
                @foreach($crumbs as $label => $url)
                    <li aria-hidden="true" class="text-slate-500">/</li>
                    <li><a href="{{ $url }}" class="hover:text-brass-300 transition-colors">{{ $label }}</a></li>
                @endforeach
                <li aria-hidden="true" class="text-slate-500">/</li>
                <li aria-current="page" class="text-slate-300 font-medium">{{ $current ?? $title }}</li>
            </ol>
        </nav>

        @if($eyebrow)
            <div class="inline-flex items-center gap-3 font-sans font-semibold text-[11px] tracking-[0.24em] uppercase text-brass-300 mb-4">
                <span class="h-px w-8 bg-brass-500" aria-hidden="true"></span>
                <span>{{ $eyebrow }}</span>
            </div>
        @endif

        <h1 class="font-display font-semibold tracking-tight text-3xl md:text-4xl lg:text-5xl max-w-3xl text-balance">{{ $title }}</h1>

        @if($description)
            <p class="text-lg text-slate-300 leading-relaxed mt-5 max-w-2xl">{{ $description }}</p>
        @endif

        {{ $slot }}
    </div>

    <div class="absolute bottom-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-brass-500/60 to-transparent" aria-hidden="true"></div>
</section>
