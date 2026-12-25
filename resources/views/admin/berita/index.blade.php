@extends('layouts.admin')

@section('title', 'Kelola Berita')

@section('content')
<div x-data="{ deleteUrl: '', deleteName: '' }" class="flex flex-col gap-gutter-xl">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panel Administrator Kebun</span>
            <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">Kelola Berita Kampus</h1>
        </div>
        <a href="{{ route('admin.berita.create') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">add</span>
            <span class="text-label-lg">Tambah Berita</span>
        </a>
    </div>

    @if (session('status'))
        <div class="rounded-md border border-light-surface-variant bg-light-surface-variant px-gutter-md py-gutter-sm font-body text-body-md text-light-primary" role="status">{{ session('status') }}</div>
    @endif

    <div class="hidden md:block w-full overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface-container-lowest">
        <table class="w-full text-left border-collapse">
            <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                <tr>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Tanggal</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Judul Berita</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm font-label text-label-sm text-light-on-surface-variant">Ringkasan</th>
                    <th scope="col" class="px-gutter-md py-gutter-sm text-right font-label text-label-sm text-light-on-surface-variant">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-light-outline-variant">
                @forelse ($news as $item)
                    <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <td class="px-gutter-md py-gutter-md font-mono text-mono-sm text-light-primary tabular-nums whitespace-nowrap">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                        <td class="px-gutter-md py-gutter-md font-label text-label-lg text-light-on-surface">{{ $item->judul }}</td>
                        <td class="px-gutter-md py-gutter-md font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->isi, 80) }}</td>
                        <td class="px-gutter-md py-gutter-md text-right whitespace-nowrap">
                            <a href="{{ route('admin.berita.edit', $item) }}" class="font-label text-label-lg text-light-primary hover:underline mr-gutter-md">Ubah</a>
                            <button type="button" @click="deleteUrl = '{{ route('admin.berita.destroy', $item) }}'; deleteName = '{{ addslashes($item->judul) }}'" class="font-label text-label-lg text-light-error hover:underline">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-gutter-md py-gutter-xl text-center font-body text-body-md text-light-on-surface-variant">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="md:hidden flex flex-col gap-gutter-md">
        @forelse ($news as $item)
            <article class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg flex flex-col gap-gutter-md">
                <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ strtoupper($item->tanggal->translatedFormat('d M Y')) }}</span>
                <h2 class="font-headline text-title-lg text-light-on-surface">{{ $item->judul }}</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">{{ \Illuminate\Support\Str::limit($item->isi, 120) }}</p>
                <div class="flex items-center gap-gutter-sm pt-gutter-xs">
                    <a href="{{ route('admin.berita.edit', $item) }}" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 min-h-12 rounded border border-light-outline-variant text-light-primary font-label text-label-lg">Ubah</a>
                    <button type="button" @click="deleteUrl = '{{ route('admin.berita.destroy', $item) }}'; deleteName = '{{ addslashes($item->judul) }}'" class="flex-1 inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 min-h-12 rounded border border-light-error/30 bg-light-error-container text-light-on-error-container font-label text-label-lg">Hapus</button>
                </div>
            </article>
        @empty
            <p class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-gutter-lg font-body text-body-md text-light-on-surface-variant">Belum ada berita.</p>
        @endforelse
    </div>

    <form x-ref="deleteForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    @include('admin.partials.delete-modal')
</div>
@endsection
