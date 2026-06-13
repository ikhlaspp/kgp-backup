@extends('layouts.app')

@section('title', 'Portofolio Kami - KGP')
@section('meta_description', 'Rekam jejak 37+ proyek KGP di bidang IT, Interior, dan Sipil untuk TNI, Polri, kementerian, BUMN, dan perusahaan swasta di seluruh Indonesia.')

@php
    // Filter aktif dari query string (sudah divalidasi controller).
    $activeDivision = request('divisi', '');
    $activeYear = request('tahun', '');
    $activeQuery = request('cari', '');
    $hasFilter = $activeDivision !== '' || $activeYear !== '' || $activeQuery !== '';

    // Link filter divisi mempertahankan tahun/cari, dan selalu kembali ke halaman 1.
    $divisionUrl = fn (string $key) => route('portfolio.index', array_filter([
        'divisi' => $key,
        'tahun' => $activeYear,
        'cari' => $activeQuery,
    ], fn ($v) => $v !== ''));

    $btnActive = 'bg-navy-900 text-white border-navy-900';
    $btnIdle = 'bg-white text-slate-600 border-line hover:border-navy-800 hover:text-navy-900';
    $btnBase = 'px-5 py-2 rounded-sm text-sm font-semibold border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500';
@endphp

@section('content')

<x-page-header eyebrow="Rekam Jejak" title="Portofolio Kami"
               description="Kumpulan karya dan proyek unggulan yang telah kami selesaikan dengan standar kualitas terbaik." />

<section class="py-20 lg:py-28 bg-paper"
         x-data="{
            view: localStorage.getItem('kgp.portfolio.view') || 'grid',
            setView(v) { this.view = v; localStorage.setItem('kgp.portfolio.view', v); }
         }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if($projects->isEmpty() && !$hasFilter)
            <x-empty-state message="Belum ada proyek yang dipublikasikan saat ini." />
        @else
            <!-- Toolbar -->
            <div class="bg-white border border-line rounded-sm p-5 lg:p-6 mb-12 flex flex-col lg:flex-row lg:items-center gap-5 lg:justify-between shadow-sm">
                <!-- Filter divisi -->
                <div class="flex flex-wrap gap-2" role="group" aria-label="Filter divisi">
                    <a href="{{ $divisionUrl('') }}" class="{{ $btnBase }} {{ $activeDivision === '' ? $btnActive : $btnIdle }}">Semua</a>
                    @foreach($divisions as $key => $label)
                        <a href="{{ $divisionUrl($key) }}" class="{{ $btnBase }} {{ $activeDivision === $key ? $btnActive : $btnIdle }}">{{ $label }}</a>
                    @endforeach
                </div>

                <!-- Pencarian + filter tahun -->
                <form method="GET" action="{{ route('portfolio.index') }}" class="flex flex-col sm:flex-row gap-3">
                    @if($activeDivision !== '')
                        <input type="hidden" name="divisi" value="{{ $activeDivision }}">
                    @endif
                    <div class="relative w-full sm:w-64">
                        <label for="cari-proyek" class="sr-only">Cari judul proyek</label>
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input id="cari-proyek" type="text" name="cari" value="{{ $activeQuery }}" placeholder="Cari judul proyek..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-sm border border-line bg-paper text-sm text-navy-900 focus:outline-none focus:border-brass-500 focus:ring-2 focus:ring-brass-300/50">
                    </div>
                    @if($years->isNotEmpty())
                        <label for="filter-tahun" class="sr-only">Filter tahun</label>
                        <select id="filter-tahun" name="tahun" onchange="this.form.submit()" class="w-full sm:w-44 px-4 py-2.5 rounded-sm border border-line bg-paper text-sm text-navy-900 cursor-pointer focus:outline-none focus:border-brass-500 focus:ring-2 focus:ring-brass-300/50">
                            <option value="">Semua Tahun</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" @selected($activeYear == $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    @endif
                    <button type="submit" class="sr-only">Terapkan filter</button>
                </form>

                <!-- Toggle mode tampilan (grid/list) -->
                <div class="flex gap-1.5 self-start lg:self-auto" role="group" aria-label="Mode tampilan">
                    <button type="button" @click="setView('grid')" :aria-pressed="view === 'grid'"
                            :class="view === 'grid' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-500 border-line hover:border-navy-800 hover:text-navy-900'"
                            class="grid h-10 w-10 place-items-center rounded-sm border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500" aria-label="Tampilan grid">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"></path></svg>
                    </button>
                    <button type="button" @click="setView('list')" :aria-pressed="view === 'list'"
                            :class="view === 'list' ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-500 border-line hover:border-navy-800 hover:text-navy-900'"
                            class="grid h-10 w-10 place-items-center rounded-sm border transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-brass-500" aria-label="Tampilan list">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path></svg>
                    </button>
                </div>
            </div>

            @if($projects->isEmpty())
                <x-empty-state message="Tidak ada proyek yang cocok dengan filter Anda." />
            @else
                @php
                    // Data card dihitung sekali untuk kedua mode tampilan.
                    $cards = $projects->map(function ($project) {
                        $coverImage = $project->images->firstWhere('is_cover', true) ?? $project->images->first();

                        return [
                            'title' => $project->title,
                            'division' => $project->division,
                            'year' => $project->year,
                            'client' => $project->client?->name ?? '—',
                            'cover' => $coverImage ? asset('storage/'.$coverImage->file_path) : '',
                            'value' => $project->contract_value,
                            'href' => route('portfolio.show', $project->slug),
                        ];
                    });
                @endphp

                <!-- Mode grid -->
                <div x-show="view === 'grid'" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($cards as $card)
                        <x-project-card
                            :title="$card['title']"
                            :division="$card['division']"
                            :year="$card['year']"
                            :client="$card['client']"
                            :cover="$card['cover']"
                            :value="$card['value']"
                            :href="$card['href']"
                        />
                    @endforeach
                </div>

                <!-- Mode list -->
                <div x-show="view === 'list'" x-cloak class="flex flex-col gap-4">
                    @foreach($cards as $card)
                        <x-project-row
                            :title="$card['title']"
                            :division="$card['division']"
                            :year="$card['year']"
                            :client="$card['client']"
                            :cover="$card['cover']"
                            :value="$card['value']"
                            :href="$card['href']"
                        />
                    @endforeach
                </div>

                @if($projects->hasPages())
                    <div class="mt-12">
                        <x-pagination :paginator="$projects->onEachSide(1)" />
                    </div>
                @endif
            @endif
        @endif
    </div>
</section>

@endsection
