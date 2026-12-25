@extends('layouts.public')

@section('title', 'Fasilitas')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Sarana Riset &amp; Praktikum</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Fasilitas Laboratorium &amp; Kebun Percobaan
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Infrastruktur riset berstandar nasional yang menunjang kegiatan praktikum mahasiswa, penelitian dosen, dan produksi benih unggul.
                </p>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-section">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-xl items-stretch">
                <article class="flex flex-col h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
                    <img src="{{ asset('images/fasilitas_lab.jpg') }}" alt="Laboratorium Bioteknologi dan Kultur Jaringan Institut Pertanian" class="w-full h-64 object-cover">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <header class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-primary">Gedung Agronomi Lt. 2 • Kapasitas 40 Peneliti</span>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Laboratorium Bioteknologi &amp; Kultur Jaringan</h2>
                        </header>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            Dilengkapi laminar air flow, ruang inkubasi suhu terkontrol, dan alat analisis DNA untuk perbanyakan bibit unggul bebas patogen.
                        </p>
                    </div>
                </article>

                <article class="flex flex-col h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
                    <img src="{{ asset('images/fasilitas_greenhouse.jpg') }}" alt="Rumah Kaca Pintar Hortikultura dengan irigasi tetes" class="w-full h-64 object-cover">
                    <div class="p-gutter-lg flex flex-col gap-gutter-sm">
                        <header class="flex flex-col gap-gutter-xs">
                            <span class="font-label text-label-sm text-light-primary">Kompleks Kebun Cimandala • 2.400 m²</span>
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Smart Greenhouse Hortikultura Presisi</h2>
                        </header>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                            Rumah kaca otomatis dengan sensor kelembapan udara, kontrol pencahayaan, dan fertigasi tetes untuk budidaya melon dan cabai hibrida.
                        </p>
                    </div>
                </article>
            </div>

            <div class="flex flex-col gap-gutter-lg">
                <h2 class="font-headline text-headline-md text-light-on-surface">Unit Penunjang Lainnya</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                    @php
                        $unit = [
                            ['icon' => 'landscape', 'title' => 'Kebun Percobaan Sukasari', 'desc' => 'Lahan sawah irigasi teknis seluas 110 Ha untuk uji varietas padi, jagung, dan kedelai.'],
                            ['icon' => 'science', 'title' => 'Laboratorium Analisis Tanah', 'desc' => 'Layanan uji kesuburan tanah, kandungan NPK, dan mikroorganisme tanah bagi peneliti serta petani.'],
                            ['icon' => 'warehouse', 'title' => 'Unit Pascapanen & Bank Benih', 'desc' => 'Fasilitas pengeringan gabah, sortasi mutu, dan penyimpanan benih bersuhu rendah.'],
                        ];
                    @endphp

                    @foreach ($unit as $item)
                        <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col gap-gutter-sm">
                            <span class="material-symbols-outlined text-headline-md text-light-primary" aria-hidden="true">{{ $item['icon'] }}</span>
                            <h3 class="font-headline text-title-lg text-light-on-surface">{{ $item['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
