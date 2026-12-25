@extends('layouts.public')

@section('title', 'Katalog Komoditas')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Kebun Percobaan Terpadu</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Katalog Komoditas Unggul
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Pantau varietas tanaman pangan, hortikultura, dan perkebunan yang sedang dibudidayakan di seluruh unit kebun Institut Pertanian.
                </p>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Filter kategori komoditas">
                    @php
                        $categories = array_merge(['semua'], \App\Models\Commodity::KATEGORI);
                    @endphp
                    @foreach ($categories as $category)
                        @php
                            $active = $kategori === $category;
                            $params = array_filter([
                                'kategori' => $category === 'semua' ? null : $category,
                                'urutan' => $urutan === 'terbaru' ? null : $urutan,
                                'q' => $q ?: null,
                            ]);
                        @endphp
                        <a href="{{ route('katalog.index', $params) }}"
                           @if ($active) aria-current="page" @endif
                           class="min-h-11 px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low' }}">
                            {{ $category === 'semua' ? 'Semua (' . $totalSemua . ')' : $category }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('katalog.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-gutter-sm w-full lg:w-auto">
                    @if ($kategori !== 'semua')
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif

                    <div class="w-full sm:w-44">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="sr-only">Urutkan komoditas</span>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">sort</span>
                                <select name="urutan" onchange="this.form.submit()" aria-label="Urutkan komoditas"
                                        class="w-full min-h-12 sm:min-h-11 pl-10 pr-gutter-lg py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                    <option value="terbaru" @selected($urutan === 'terbaru')>Urutkan: Terbaru</option>
                                    <option value="masa-panen" @selected($urutan === 'masa-panen')>Urutkan: Masa Panen</option>
                                </select>
                            </div>
                        </label>
                    </div>

                    <div class="w-full sm:w-72">
                        <label class="flex flex-col gap-gutter-xs">
                            <span class="sr-only">Cari komoditas</span>
                            <div class="relative flex items-center">
                                <span class="material-symbols-outlined absolute left-3 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                                <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau lokasi kebun..."
                                       class="w-full min-h-12 sm:min-h-11 pl-10 pr-12 py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                                <button type="submit" aria-label="Cari komoditas" class="absolute right-1.5 inline-flex items-center justify-center w-10 h-10 rounded text-light-primary hover:bg-light-surface-container-low">
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                                </button>
                            </div>
                        </label>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @forelse ($commodities as $commodity)
                    @include('partials.komoditas-card', ['commodity' => $commodity])
                @empty
                    <div class="col-span-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-xl text-center">
                        <p class="font-headline text-title-lg text-light-on-surface">Komoditas tidak ditemukan</p>
                        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Coba ubah kata kunci atau pilih kategori lain.</p>
                        <a href="{{ route('katalog.index') }}" class="mt-gutter-md inline-flex items-center justify-center px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg">Tampilkan Semua Komoditas</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
