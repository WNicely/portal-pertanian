@extends('layouts.public')

@section('title', $commodity->nama)

@section('content')
    <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section flex flex-col gap-gutter-xl">
        <div>
            <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-gutter-xs py-2 min-h-11 font-label text-label-lg text-light-primary hover:underline">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Katalog Komoditas</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ $commodity->foto_url }}" alt="{{ $commodity->nama }}" class="w-full h-72 lg:h-96 object-cover">
                </div>
            </div>

            <div class="lg:col-span-6 flex flex-col gap-gutter-lg">
                <div class="flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">KODE: {{ $commodity->kode }}</span>
                        @php
                            $badgeClass = match ($commodity->status) {
                                'Siap Panen' => 'bg-light-surface-variant text-light-primary',
                                'Masa Tanam' => 'bg-light-secondary-container text-light-on-secondary-container',
                                default => 'bg-light-error-container text-light-on-error-container',
                            };
                        @endphp
                        <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label {{ $badgeClass }}" role="status">
                            <span class="text-label-sm">{{ $commodity->status }}</span>
                        </span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface text-balance">
                        {{ $commodity->nama }}
                    </h1>
                    <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                        {{ $commodity->deskripsi }}
                    </p>
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg">
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Kategori</dt>
                        <dd class="font-headline text-title-md text-light-on-surface">{{ $commodity->kategori }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Lokasi Kebun</dt>
                        <dd class="font-headline text-title-md text-light-on-surface">{{ $commodity->lokasi_kebun }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Masa Panen</dt>
                        <dd class="font-mono text-title-md text-light-primary tabular-nums">{{ $commodity->masa_panen }} Hari Setelah Tanam</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Status</dt>
                        <dd class="font-headline text-title-md text-light-on-surface">{{ $commodity->status }}</dd>
                    </div>
                </dl>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-gutter-md">
                    <a href="{{ route('admin.komoditas.edit', $commodity) }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit_note</span>
                        <span>Kelola Data di Admin</span>
                    </a>
                    <a href="{{ route('katalog.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span>Lihat Komoditas Lain</span>
                    </a>
                </div>
            </div>
        </div>

        <section class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Catatan Data Komoditas</h2>
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Parameter</th>
                            <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        <tr>
                            <td class="px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-surface">Kode Komoditas</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $commodity->kode }}</td>
                        </tr>
                        <tr>
                            <td class="px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-surface">Kategori</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant">{{ $commodity->kategori }}</td>
                        </tr>
                        <tr>
                            <td class="px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-surface">Lokasi Kebun</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant">{{ $commodity->lokasi_kebun }}</td>
                        </tr>
                        <tr>
                            <td class="px-gutter-md py-gutter-sm font-label text-label-lg text-light-on-surface">Masa Panen</td>
                            <td class="px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface-variant tabular-nums">{{ $commodity->masa_panen }} Hari</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        @if ($lainnya->isNotEmpty())
            <section class="flex flex-col gap-gutter-lg pt-gutter-md">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-sm">
                    <div class="flex flex-col gap-gutter-xs">
                        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Rekomendasi Katalog</span>
                        <h2 class="font-headline text-headline-md text-light-on-surface">Komoditas Lainnya</h2>
                    </div>
                    <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-primary hover:underline">
                        <span>Lihat Semua Komoditas</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                    @foreach ($lainnya as $related)
                        @include('partials.komoditas-card', ['commodity' => $related])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
