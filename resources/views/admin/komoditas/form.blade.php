@extends('layouts.admin')

@section('title', $commodity->exists ? 'Ubah Komoditas' : 'Tambah Komoditas')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-gutter-lg">
    <div>
        <a href="{{ route('admin.komoditas.index') }}" class="inline-flex items-center gap-gutter-xs py-2 min-h-11 font-label text-label-lg text-light-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Daftar Komoditas</span>
        </a>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Panel Administrator Kebun</span>
        <h1 class="font-headline text-headline-lg-mobile lg:text-headline-lg text-light-on-surface">
            {{ $commodity->exists ? 'Form Edit Komoditas' : 'Form Tambah Komoditas' }}
        </h1>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Lengkapi rincian varietas, unggah foto terbaru, serta perbarui lokasi kebun dan status masa panen.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-md border border-light-error/30 bg-light-error-container p-gutter-md text-body-md text-light-on-error-container" role="alert">
            <p class="font-label text-label-lg">Periksa kembali isian berikut:</p>
            <ul class="list-disc pl-gutter-lg mt-gutter-xs flex flex-col gap-gutter-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $commodity->exists ? route('admin.komoditas.update', $commodity) : route('admin.komoditas.store') }}"
          x-data="{ preview: '{{ $commodity->foto_url }}', fileName: '{{ $commodity->foto ? basename($commodity->foto) : 'Belum ada foto' }}' }"
          class="rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
        @csrf
        @if ($commodity->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Nama Komoditas</span>
                <input type="text" name="nama" required value="{{ old('nama', $commodity->nama) }}" placeholder="Contoh: Padi Varietas Agrona-3S"
                       class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Kategori</span>
                <select name="kategori"
                        class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    @foreach (\App\Models\Commodity::KATEGORI as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $commodity->kategori) === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Unggah Foto Komoditas</span>
            <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface-container-low p-gutter-md flex flex-col sm:flex-row items-start sm:items-center gap-gutter-md">
                <img :src="preview" alt="Pratinjau foto komoditas" class="w-full sm:w-36 h-24 object-cover rounded border border-light-outline-variant bg-light-surface-container-lowest shrink-0">
                <div class="flex flex-col gap-gutter-xs flex-1">
                    <label for="unggah-foto" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm min-h-10 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary font-label text-label-lg hover:bg-light-surface-container cursor-pointer self-start transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">upload</span>
                        <span>Pilih Berkas Foto</span>
                    </label>
                    <input id="unggah-foto" name="foto" type="file" accept="image/png, image/jpeg, image/webp"
                           @change="if ($event.target.files[0]) { fileName = $event.target.files[0].name; preview = URL.createObjectURL($event.target.files[0]); }"
                           class="sr-only">
                    <p class="font-body text-label-sm text-light-on-surface-variant">Format JPG, PNG, atau WebP (maks. 5 MB). <span x-text="fileName"></span></p>
                </div>
            </div>
        </div>

        <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-lg text-light-on-surface">Deskripsi</span>
            <textarea name="deskripsi" rows="4" required placeholder="Tuliskan karakteristik varietas, keunggulan agronomi, dan catatan budidaya..."
                      class="w-full px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">{{ old('deskripsi', $commodity->deskripsi) }}</textarea>
        </label>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md">
            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Lokasi Kebun</span>
                <input type="text" name="lokasi_kebun" required value="{{ old('lokasi_kebun', $commodity->lokasi_kebun) }}" placeholder="Contoh: Kebun Sukasari Blok A1"
                       class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Masa Panen (Hari)</span>
                <input type="number" name="masa_panen" min="1" max="3650" required value="{{ old('masa_panen', $commodity->masa_panen) }}" placeholder="Contoh: 112"
                       class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-lg text-light-on-surface">Status</span>
                <select name="status" class="w-full min-h-11 px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    @foreach (\App\Models\Commodity::STATUS as $status)
                        <option value="{{ $status }}" @selected(old('status', $commodity->status) === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-gutter-md sm:gap-gutter-sm">
            <a href="{{ route('admin.komoditas.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">
                <span>Batal</span>
            </a>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                <span>{{ $commodity->exists ? 'Simpan Perubahan' : 'Simpan Komoditas' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
