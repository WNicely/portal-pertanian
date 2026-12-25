@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
    <section class="bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section lg:py-section-lg grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <span class="inline-flex items-center gap-gutter-xs self-start px-gutter-sm py-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">verified</span>
                    <span>Akreditasi Unggul • Kampus Riset Agrikultur</span>
                </span>
                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    Membangun Kedaulatan Pangan Melalui Inovasi Pertanian Modern
                </h1>
                <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                    Institut Pertanian mencetak generasi agronom, peneliti bioteknologi, dan wirausaha agribisnis yang memadukan kearifan lahan tropis dengan teknologi presisi.
                </p>
                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md pt-gutter-xs">
                    <a href="{{ route('katalog.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-secondary-container text-light-on-secondary-container font-label hover:bg-harvest-yellow transition-colors duration-state-change">
                        <span class="text-label-lg">Jelajahi Katalog Komoditas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('program-studi') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-on-primary-container text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="text-label-lg">Lihat Program Studi</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-primary-container bg-light-primary-container">
                    <img src="{{ asset('images/hero_kampus.jpg') }}" alt="Kampus modern Institut Pertanian dikelilingi lahan riset hijau" class="w-full h-64 lg:h-96 object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-gutter-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-headline text-headline-md text-light-primary tabular-nums">12</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Program Studi Terakreditasi</span>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-headline text-headline-md text-light-primary tabular-nums">48</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Varietas Komoditas Unggul</span>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-headline text-headline-md text-light-primary tabular-nums">185 Ha</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Kebun Percobaan Terpadu</span>
            </div>
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-headline text-headline-md text-light-primary tabular-nums">94%</span>
                <span class="font-body text-body-md text-light-on-surface-variant">Serapan Lulusan Industri</span>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-4">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ asset('images/rektor_portrait.jpg') }}" alt="Potret Prof. Dr. Ir. Hendrawan Kusuma, M.Sc., Rektor Institut Pertanian" class="w-full h-80 lg:h-96 object-cover object-top">
                </div>
            </div>
            <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Sambutan Rektor</span>
                <h2 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Menjawab Tantangan Iklim dengan Sains dan Kebun Riset Terbuka
                </h2>
                <p class="font-body text-body-lg text-light-on-surface-variant max-w-prose text-pretty">
                    Selamat datang di portal resmi Institut Pertanian. Transformasi pertanian Indonesia menuntut kolaborasi erat antara riset laboratorium, praktik lapangan di kebun percobaan, dan keterbukaan data komoditas bagi petani serta mitra industri.
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
                    Melalui portal ini, sivitas akademika dan masyarakat dapat memantau perkembangan varietas pangan, hortikultura, dan perkebunan secara transparan beserta estimasi masa panennya.
                </p>
                <div class="pt-gutter-sm border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                    <div>
                        <p class="font-headline text-title-lg text-light-on-surface">Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.</p>
                        <p class="font-body text-body-md text-light-on-surface-variant">Rektor Institut Pertanian Periode 2024–2029</p>
                    </div>
                    <a href="{{ route('visi-misi') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span>Baca Visi &amp; Misi Kampus</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg bg-light-surface-container-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Berita Kampus</h2>
                    <span class="font-label text-label-sm text-light-primary">Edisi {{ $news->first()?->tanggal?->translatedFormat('F Y') ?? 'Desember 2026' }}</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @forelse ($news as $item)
                        <article class="flex flex-col h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-full h-48 object-cover">
                            <div class="p-gutter-lg flex flex-col flex-1 justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <header class="flex flex-col gap-gutter-xs">
                                        <span class="font-label text-label-sm text-light-secondary">{{ $item->tanggal->translatedFormat('d M Y') }} • Berita Kampus</span>
                                        <h3 class="font-headline text-title-lg text-light-on-surface">{{ $item->judul }}</h3>
                                    </header>
                                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                        {{ \Illuminate\Support\Str::limit($item->isi, 140) }}
                                    </p>
                                </div>
                                <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                                    <span>Jelajahi Katalog</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    @empty
                        <p class="font-body text-body-md text-light-on-surface-variant">Belum ada berita kampus.</p>
                    @endforelse
                </div>
            </div>

            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="flex items-center justify-between gap-gutter-md">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Pengumuman</h2>
                    <span class="inline-flex items-center justify-center min-w-6 h-6 px-gutter-xs rounded-full bg-light-secondary-container text-light-on-secondary-container font-label tabular-nums" role="status">
                        <span class="text-label-sm">{{ $announcements->count() }}</span>
                    </span>
                </div>

                <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant divide-y divide-light-outline-variant">
                    @forelse ($announcements as $item)
                        <div class="p-gutter-md flex flex-col gap-gutter-xs">
                            <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ strtoupper($item->tanggal->translatedFormat('d M Y')) }}</span>
                            <h3 class="font-headline text-title-md text-light-on-surface">{{ $item->judul }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item->isi }}</p>
                        </div>
                    @empty
                        <p class="p-gutter-md font-body text-body-md text-light-on-surface-variant">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </section>
@endsection
