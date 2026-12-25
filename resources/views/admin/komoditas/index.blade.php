@extends('layouts.admin')

@section('title', 'Kelola Komoditas')

@section('content')
<div x-data="{ deleteUrl: '', deleteName: '' }" class="flex flex-col gap-gutter-xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panel Administrator Kebun</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Kelola Data Komoditas (CRUD)</h1>
        </div>
        <a href="{{ route('admin.komoditas.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
            <span class="text-label-lg">Tambah Komoditas</span>
        </a>
    </div>

    @if (session('status'))
        <div class="rounded-md border border-light-surface-variant bg-light-surface-variant px-gutter-md py-gutter-sm font-body text-body-md text-light-primary" role="status">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        @foreach ([['Total Komoditas', $stats['total'], 'text-light-on-surface'], ['Siap Panen', $stats['Siap Panen'], 'text-light-primary'], ['Masa Tanam', $stats['Masa Tanam'], 'text-light-secondary'], ['Stok Habis', $stats['Stok Habis'], 'text-light-error']] as [$label, $value, $color])
            <div class="rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-on-surface-variant">{{ $label }}</span>
                <span class="font-headline text-headline-md {{ $color }} tabular-nums">{{ $value }}</span>
            </div>
        @endforeach
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <form method="GET" action="{{ route('admin.komoditas.index') }}" class="w-full sm:w-80">
            <label class="flex flex-col gap-gutter-xs">
                <span class="sr-only">Cari komoditas di tabel</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama komoditas atau kebun..."
                           class="w-full min-h-12 sm:min-h-11 pl-10 pr-12 py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    <button type="submit" aria-label="Cari komoditas" class="absolute right-1.5 inline-flex items-center justify-center w-10 h-10 rounded text-light-primary hover:bg-light-surface-container-low">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                    </button>
                </div>
            </label>
        </form>
        <p class="font-body text-body-md text-light-on-surface-variant">Menampilkan daftar komoditas kebun percobaan aktif.</p>
    </div>

    <div class="hidden md:block w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
        <table class="w-full text-left border-collapse">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Kode</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Nama Komoditas</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Kategori</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Lokasi Kebun</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Masa Panen</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Status</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-right font-label text-label-sm text-light-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($commodities as $item)
                    @php
                        $badgeClass = match ($item->status) {
                            'Siap Panen' => 'bg-light-surface-variant text-light-primary',
                            'Masa Tanam' => 'bg-light-secondary-container text-light-on-secondary-container',
                            default => 'bg-light-error-container text-light-on-error-container',
                        };
                    @endphp
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item->kode }}</td>
                        <td class="px-gutter-md py-gutter-md font-label text-label-lg text-light-on-surface">{{ $item->nama }}</td>
                        <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $item->kategori }}</td>
                        <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ $item->lokasi_kebun }}</td>
                        <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $item->masa_panen }} Hari</td>
                        <td class="px-gutter-md py-gutter-md">
                            <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm {{ $badgeClass }}" role="status">{{ $item->status }}</span>
                        </td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            <a href="{{ route('admin.komoditas.edit', $item) }}" class="font-label text-label-lg text-light-primary hover:underline mr-gutter-md">Ubah</a>
                            <button type="button" @click="deleteUrl = '{{ route('admin.komoditas.destroy', $item) }}'; deleteName = '{{ addslashes($item->nama) }} ({{ $item->kode }})'" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada data komoditas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="md:hidden flex flex-col gap-gutter-md">
        @forelse ($commodities as $item)
            @php
                $badgeClass = match ($item->status) {
                    'Siap Panen' => 'bg-light-surface-variant text-light-primary',
                    'Masa Tanam' => 'bg-light-secondary-container text-light-on-secondary-container',
                    default => 'bg-light-error-container text-light-on-error-container',
                };
            @endphp
            <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <span class="font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $item->kode }}</span>
                    <span class="inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label text-label-sm {{ $badgeClass }}" role="status">{{ $item->status }}</span>
                </div>
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-title-lg text-light-on-surface">{{ $item->nama }}</h2>
                    <p class="font-label text-label-sm text-light-primary">{{ $item->kategori }}</p>
                </div>
                <dl class="grid grid-cols-2 gap-gutter-sm py-gutter-sm border-y border-light-outline-variant">
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Lokasi Kebun</dt>
                        <dd class="font-body text-body-md text-light-on-surface">{{ $item->lokasi_kebun }}</dd>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <dt class="font-label text-label-sm text-light-on-surface-variant">Masa Panen</dt>
                        <dd class="font-mono text-body-md text-light-on-surface tabular-nums">{{ $item->masa_panen }} Hari</dd>
                    </div>
                </dl>
                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <a href="{{ route('admin.komoditas.edit', $item) }}" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 min-h-12 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container-low">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                        <span>Ubah</span>
                    </a>
                    <button type="button" @click="deleteUrl = '{{ route('admin.komoditas.destroy', $item) }}'; deleteName = '{{ addslashes($item->nama) }} ({{ $item->kode }})'" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 min-h-12 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-label text-label-lg">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        <span>Hapus</span>
                    </button>
                </div>
            </article>
        @empty
            <p class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada data komoditas.</p>
        @endforelse
    </div>

    <form x-ref="deleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @include('admin.partials.delete-modal')
</div>
@endsection
