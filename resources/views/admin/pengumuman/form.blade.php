@extends('layouts.admin')

@section('title', $announcement->exists ? 'Ubah Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">
    <div>
        <a href="{{ route('admin.pengumuman.index') }}" class="inline-flex items-center gap-gutter-xs py-2 min-h-11 font-label text-label-lg text-light-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Pengumuman</span>
        </a>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panel Administrator Kebun</span>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
            {{ $announcement->exists ? 'Form Edit Pengumuman' : 'Form Tambah Pengumuman' }}
        </h1>
    </div>

    @if ($errors->any())
        <div class="rounded-md border border-light-error/30 bg-light-error-container p-gutter-md text-body-md text-light-on-error-container" role="alert">
            <ul class="list-disc pl-gutter-lg flex flex-col gap-gutter-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $announcement->exists ? route('admin.pengumuman.update', $announcement) : route('admin.pengumuman.store') }}"
          class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
        @csrf
        @if ($announcement->exists)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Judul Pengumuman</span>
            <input type="text" name="judul" required value="{{ old('judul', $announcement->judul) }}" placeholder="Judul pengumuman"
                   class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Tanggal</span>
            <input type="date" name="tanggal" required value="{{ old('tanggal', $announcement->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                   class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Isi Pengumuman</span>
            <textarea name="isi" rows="4" required placeholder="Tuliskan isi pengumuman..."
                      class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('isi', $announcement->isi) }}</textarea>
        </label>

        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-md sm:gap-gutter-sm">
            <a href="{{ route('admin.pengumuman.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $announcement->exists ? 'Simpan Perubahan' : 'Simpan Pengumuman' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
