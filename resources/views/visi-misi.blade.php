@extends('layouts.public')

@section('title', 'Visi & Misi')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Arah Institusi</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Visi, Misi &amp; Tujuan Strategis Institut Pertanian
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Landasan penyelenggaraan Tri Dharma Perguruan Tinggi dalam memajukan ilmu pengetahuan pertanian tropis dan ketahanan pangan nasional.
                </p>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-section">
            <div class="rounded-lg bg-light-primary text-light-on-primary p-gutter-xl lg:p-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
                <div class="lg:col-span-3 flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container">
                        <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">visibility</span>
                    </span>
                    <h2 class="font-headline text-headline-md text-light-on-primary">Visi 2035</h2>
                </div>
                <div class="lg:col-span-9">
                    <p class="font-headline text-headline-sm lg:text-headline-md text-light-on-primary text-pretty">
                        “Menjadi perguruan tinggi riset pertanian bertaraf internasional yang unggul dalam inovasi teknologi agro-ekologi, pemuliaan komoditas tropis, dan pemberdayaan ekonomi petani berkelanjutan.”
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-headline-md text-light-on-surface">Misi Institusi</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">Empat pilar utama yang menjadi pedoman seluruh fakultas, laboratorium, dan kebun percobaan.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    @php
                        $misi = [
                            ['icon' => 'school', 'title' => 'Pendidikan Berbasis Lapangan', 'desc' => 'Menyelenggarakan pendidikan tinggi pertanian yang memadukan penguasaan sains modern dengan praktik langsung di kebun percobaan terpadu.'],
                            ['icon' => 'biotech', 'title' => 'Riset & Pemuliaan Varietas', 'desc' => 'Mengembangkan komoditas pangan dan hortikultura adaptif perubahan iklim dengan produktivitas tinggi dan ramah lingkungan.'],
                            ['icon' => 'handshake', 'title' => 'Hilirisasi & Kemitraan Tani', 'desc' => 'Mendorong transfer teknologi budidaya dan akses katalog benih unggul kepada kelompok tani, koperasi, serta pelaku agribisnis daerah.'],
                            ['icon' => 'compost', 'title' => 'Tata Kelola Kampus Hijau', 'desc' => 'Menerapkan manajemen lahan nol limbah, daur ulang biomassa organik, dan efisiensi air irigasi di seluruh unit kampus.'],
                        ];
                    @endphp

                    @foreach ($misi as $item)
                        <article class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex gap-gutter-md items-start">
                            <span class="inline-flex items-center justify-center w-10 h-10 shrink-0 rounded bg-light-surface-variant text-light-primary">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                            </span>
                            <div class="flex flex-col gap-gutter-xs">
                                <h3 class="font-headline text-title-lg text-light-on-surface">{{ $item['title'] }}</h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $item['desc'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant p-gutter-xl flex flex-col lg:flex-row lg:items-center justify-between gap-gutter-lg">
                <div class="flex flex-col gap-gutter-xs max-w-xl">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Ingin Melihat Implementasi Riset Kami?</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Telusuri 12 program studi unggulan serta fasilitas laboratorium dan rumah kaca pintar kami.
                    </p>
                </div>
                <div class="flex flex-wrap gap-gutter-md">
                    <a href="{{ route('program-studi') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span>Lihat Program Studi</span>
                    </a>
                    <a href="{{ route('fasilitas') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container transition-colors duration-state-change">
                        <span>Jelajahi Fasilitas</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
