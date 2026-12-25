@php
    $badgeClass = match ($commodity->status) {
        'Siap Panen' => 'bg-light-surface-variant text-light-primary',
        'Masa Tanam' => 'bg-light-secondary-container text-light-on-secondary-container',
        default => 'bg-light-error-container text-light-on-error-container',
    };
@endphp

<article class="flex flex-col justify-between h-full rounded-md bg-light-surface-container-lowest border border-light-outline-variant overflow-hidden">
    <div>
        <img src="{{ $commodity->foto_url }}" alt="{{ $commodity->nama }}" class="w-full h-48 object-cover">
        <div class="p-gutter-lg flex flex-col gap-gutter-md">
            <header class="flex items-start justify-between gap-gutter-sm">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-primary">{{ $commodity->kategori }}</span>
                    <h2 class="font-headline text-title-lg text-light-on-surface">{{ $commodity->nama }}</h2>
                </div>
                <span class="shrink-0 inline-flex items-center px-gutter-sm py-gutter-xs rounded-full font-label {{ $badgeClass }}" role="status">
                    <span class="text-label-sm">{{ $commodity->status }}</span>
                </span>
            </header>

            <dl class="grid grid-cols-1 gap-gutter-xs pt-gutter-sm border-t border-light-outline-variant">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <dt class="font-body text-body-md text-light-on-surface-variant">Lokasi Kebun</dt>
                    <dd class="font-label text-label-lg text-light-on-surface text-right">{{ $commodity->lokasi_kebun }}</dd>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm">
                    <dt class="font-body text-body-md text-light-on-surface-variant">Masa Panen</dt>
                    <dd class="font-mono text-mono-sm text-light-on-surface tabular-nums">{{ $commodity->masa_panen }} Hari</dd>
                </div>
            </dl>
        </div>
    </div>
    <footer class="px-gutter-lg pb-gutter-lg">
        <a href="{{ route('katalog.show', $commodity) }}" class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="text-label-lg">Lihat Detail Komoditas</span>
        </a>
    </footer>
</article>
