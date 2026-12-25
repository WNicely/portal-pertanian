@extends('layouts.admin')

@section('title', $news->exists ? 'Ubah Berita' : 'Tambah Berita')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">
    <div>
        <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center gap-gutter-xs py-2 min-h-11 font-label text-label-lg text-light-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Berita</span>
        </a>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panel Administrator Kebun</span>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
            {{ $news->exists ? 'Form Edit Berita' : 'Form Tambah Berita' }}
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

    <form method="POST" enctype="multipart/form-data"
          action="{{ $news->exists ? route('admin.berita.update', $news) : route('admin.berita.store') }}"
          x-data="{ preview: '{{ $news->gambar_url }}', fileName: '{{ $news->gambar ? basename($news->gambar) : 'Belum ada gambar' }}' }"
          class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
        @csrf
        @if ($news->exists)
            @method('PUT')
        @endif

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Judul Berita</span>
            <input type="text" name="judul" required value="{{ old('judul', $news->judul) }}" placeholder="Judul berita kampus"
                   class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Tanggal</span>
            <input type="date" name="tanggal" required value="{{ old('tanggal', $news->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                   class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </label>

        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Gambar Berita</span>
            <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col sm:flex-row items-start sm:items-center gap-gutter-md">
                <img :src="preview" alt="Pratinjau gambar berita" class="w-full sm:w-36 h-24 object-cover rounded border border-light-outline-variant bg-light-surface-container-lowest shrink-0">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="gambar-berita" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container cursor-pointer self-start">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                        <span>Pilih Berkas Gambar</span>
                    </label>
                    <input id="gambar-berita" name="gambar" type="file" accept="image/png, image/jpeg, image/webp"
                           @change="if ($event.target.files[0]) { fileName = $event.target.files[0].name; preview = URL.createObjectURL($event.target.files[0]); }"
                           class="sr-only">
                    <p class="font-body text-label-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP (maks. 5 MB). <span x-text="fileName"></span></p>
                </div>
            </div>
        </div>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Isi Berita</span>
            <textarea name="isi" rows="5" required placeholder="Tuliskan isi berita..."
                      class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('isi', $news->isi) }}</textarea>
        </label>

        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-md sm:gap-gutter-sm">
            <a href="{{ route('admin.berita.index') }}" class="inline-flex items-center justify-center px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $news->exists ? 'Simpan Perubahan' : 'Simpan Berita' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
