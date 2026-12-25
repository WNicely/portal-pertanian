@extends('layouts.public')

@section('title', 'Program Studi')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Akademik</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Program Studi Sarjana &amp; Pascasarjana
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Kurikulum terpadu yang membekali mahasiswa dengan keahlian budidaya tanaman, teknologi pangan, rekayasa biosistem, dan manajemen agribisnis.
                </p>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg" x-data="{ jenjang: 'semua' }">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-wrap items-center gap-gutter-sm" role="tablist" aria-label="Jenjang Program Studi">
                @foreach ([['semua', 'Semua Jenjang (6)'], ['S1', 'Sarjana (S1)'], ['S2', 'Magister (S2)']] as [$value, $label])
                    <button type="button" role="tab" :aria-selected="jenjang === '{{ $value }}'"
                            @click="jenjang = '{{ $value }}'"
                            :class="jenjang === '{{ $value }}' ? 'bg-light-primary text-light-on-primary' : 'border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface hover:bg-light-surface-container-low'"
                            class="min-h-11 px-gutter-md py-2.5 rounded-full font-label text-label-lg">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @php
                $prodi = [
                    ['jenjang' => 'S1', 'badge' => 'S1 • Unggul', 'sks' => '144 SKS', 'nama' => 'Agronomi & Hortikultura', 'deskripsi' => 'Mempelajari pemuliaan tanaman, fisiologi hasil, dan sistem budidaya buah, sayur, serta tanaman pangan tropis.', 'gelar' => 'S.P.', 'link' => route('katalog.index'), 'linkLabel' => 'Lihat Riset Kebun'],
                    ['jenjang' => 'S1', 'badge' => 'S1 • Unggul', 'sks' => '144 SKS', 'nama' => 'Agribisnis', 'deskripsi' => 'Fokus pada manajemen rantai pasok pangan, ekonomi pertanian, pembiayaan usaha tani, dan pemasaran komoditas ekspor.', 'gelar' => 'S.P.', 'link' => route('katalog.index'), 'linkLabel' => 'Lihat Riset Kebun'],
                    ['jenjang' => 'S1', 'badge' => 'S1 • Baik Sekali', 'sks' => '144 SKS', 'nama' => 'Teknik Pertanian & Biosistem', 'deskripsi' => 'Merancang sistem irigasi presisi, mekanisasi alat panen, rumah kaca pintar berbasis sensor IoT, dan energi biomassa.', 'gelar' => 'S.T.P.', 'link' => route('fasilitas'), 'linkLabel' => 'Lihat Laboratorium'],
                    ['jenjang' => 'S1', 'badge' => 'S1 • Unggul', 'sks' => '144 SKS', 'nama' => 'Ilmu Tanah & Sumberdaya Lahan', 'deskripsi' => 'Mengkaji kesuburan tanah, konservasi daerah aliran sungai, pemetaan lahan spasial, dan pupuk hayati ramah lingkungan.', 'gelar' => 'S.P.', 'link' => route('fasilitas'), 'linkLabel' => 'Lihat Laboratorium'],
                    ['jenjang' => 'S2', 'badge' => 'S2 • Unggul', 'sks' => '42 SKS', 'nama' => 'Magister Bioteknologi Tanaman', 'deskripsi' => 'Riset lanjutan kultur jaringan, rekayasa ketahanan hama molekuler, dan konservasi plasma nutfah tanaman lokal.', 'gelar' => 'M.Si.', 'link' => route('fasilitas'), 'linkLabel' => 'Lihat Laboratorium'],
                    ['jenjang' => 'S2', 'badge' => 'S2 • Unggul', 'sks' => '40 SKS', 'nama' => 'Magister Ekonomi Sumberdaya Pertanian', 'deskripsi' => 'Analisis kebijakan ketahanan pangan, perdagangan komoditas global, dan pembangunan pedesaan berkelanjutan.', 'gelar' => 'M.Si.', 'link' => route('katalog.index'), 'linkLabel' => 'Lihat Riset Kebun'],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($prodi as $item)
                    <article x-show="jenjang === 'semua' || jenjang === '{{ $item['jenjang'] }}'" x-cloak
                             class="flex flex-col justify-between h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg gap-gutter-md">
                        <div class="flex flex-col gap-gutter-sm">
                            <div class="flex items-center justify-between gap-gutter-sm">
                                <span class="px-gutter-sm py-gutter-xs rounded-full {{ $item['jenjang'] === 'S2' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-variant text-light-primary' }} font-label text-label-sm">{{ $item['badge'] }}</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item['sks'] }}</span>
                            </div>
                            <h2 class="font-headline text-title-lg text-light-on-surface">{{ $item['nama'] }}</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $item['deskripsi'] }}</p>
                        </div>
                        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-label text-label-sm text-light-secondary">Gelar: {{ $item['gelar'] }}</span>
                            <a href="{{ $item['link'] }}" class="font-label text-label-lg text-light-primary hover:underline">{{ $item['linkLabel'] }}</a>
                        </footer>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
