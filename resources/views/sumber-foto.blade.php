@extends('layouts.public')

@section('title', 'Sumber Foto')

@section('content')
    <section class="bg-light-surface-container-low border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
            <div class="max-w-3xl flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Kredit &amp; Atribusi</span>
                <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                    Sumber Foto
                </h1>
                <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                    Seluruh 12 foto di portal ini disimpan secara lokal dari sumber terbuka. Berikut daftar pembuat, sumber, dan lisensi masing-masing berkas.
                </p>
            </div>
        </div>
    </section>

    <section class="py-section lg:py-section-lg">
        <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin flex flex-col gap-section">
            <div class="flex flex-col gap-gutter-xs">
                <h2 class="font-headline text-headline-md text-light-on-surface">Daftar Foto</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Tautan sumber dan lisensi terbuka di tab baru.</p>
            </div>

            <ul class="flex flex-col gap-gutter-md">
                @foreach ($sumberFoto as $foto)
                    <li class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg flex flex-col md:flex-row gap-gutter-lg">
                        <img src="{{ asset('images/' . $foto['berkas']) }}" alt="{{ $foto['keterangan'] }}"
                             class="w-full md:w-40 h-40 md:h-28 rounded object-cover shrink-0">
                        <div class="flex flex-col gap-gutter-sm min-w-0 flex-1">
                            <h3 class="font-mono text-mono-sm text-light-primary break-all">{{ $foto['berkas'] }}</h3>
                            <dl class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
                                <div class="flex flex-col gap-gutter-xs">
                                    <dt class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Pembuat / Pemegang Hak</dt>
                                    <dd class="font-body text-body-md text-light-on-surface break-words">{{ $foto['pembuat'] }}</dd>
                                </div>
                                <div class="flex flex-col gap-gutter-xs">
                                    <dt class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Sumber</dt>
                                    <dd class="font-body text-body-md break-all">
                                        <a href="{{ $foto['sumber_url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="text-light-primary underline underline-offset-4 hover:text-light-primary-container transition-colors duration-state-change">{{ $foto['sumber_nama'] }}</a>
                                    </dd>
                                </div>
                                <div class="flex flex-col gap-gutter-xs">
                                    <dt class="font-label text-label-sm text-light-on-surface-variant uppercase tracking-wider">Lisensi</dt>
                                    <dd class="font-body text-body-md break-words">
                                        <a href="{{ $foto['lisensi_url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="text-light-primary underline underline-offset-4 hover:text-light-primary-container transition-colors duration-state-change">{{ $foto['lisensi'] }}</a>
                                    </dd>
                                </div>
                            </dl>
                            @if (! empty($foto['catatan']))
                                <p class="font-body text-label-sm text-light-on-surface-variant">{{ $foto['catatan'] }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            <div class="rounded-md bg-light-surface-container-low border border-light-outline-variant p-gutter-xl flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Catatan Lisensi</h2>
                <ul class="list-disc pl-gutter-lg flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
                    <li>Foto <a href="https://commons.wikimedia.org/" target="_blank" rel="noopener noreferrer" class="text-light-primary underline underline-offset-4">Wikimedia Commons</a> berlisensi CC BY / CC BY-SA memerlukan atribusi kepada pembuat serta tautan ke lisensi; perubahan ukuran pada <span class="font-mono text-mono-sm">fasilitas_lab.jpg</span> tercantum pada daftar di atas.</li>
                    <li>Seluruh foto <a href="https://wordpress.org/photos/" target="_blank" rel="noopener noreferrer" class="text-light-primary underline underline-offset-4">WordPress Photo Directory</a> berlisensi <a href="https://wordpress.org/photos/license/" target="_blank" rel="noopener noreferrer" class="text-light-primary underline underline-offset-4">CC0</a> sehingga atribusi tidak diwajibkan.</li>
                    <li><a href="https://www.pexels.com/license/" target="_blank" rel="noopener noreferrer" class="text-light-primary underline underline-offset-4">Pexels License</a> memperbolehkan penggunaan komersial tanpa atribusi wajib; kredit kepada fotografer diberikan sebagai bentuk apresiasi.</li>
                </ul>
            </div>
        </div>
    </section>
@endsection
