<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Beranda') — Institut Pertanian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col" x-data="{ menuOpen: false }">
        <header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
            <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin h-16 flex items-center justify-between gap-gutter-md">
                <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-sm shrink-0">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-primary text-light-on-primary">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
                    </span>
                    <span class="font-headline text-title-lg text-light-on-surface">Institut Pertanian</span>
                </a>

                @php
                    $navItems = [
                        ['route' => 'beranda', 'label' => 'Beranda'],
                        ['route' => 'visi-misi', 'label' => 'Visi & Misi'],
                        ['route' => 'program-studi', 'label' => 'Program Studi'],
                        ['route' => 'fasilitas', 'label' => 'Fasilitas'],
                        ['route' => 'katalog.index', 'label' => 'Katalog Komoditas'],
                    ];
                @endphp

                <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-xs">
                    @foreach ($navItems as $item)
                        @php($active = request()->routeIs($item['route']))
                        <a href="{{ route($item['route']) }}"
                           @if ($active) aria-current="page" @endif
                           class="px-gutter-md py-gutter-sm rounded font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:text-light-primary hover:bg-light-surface-container-low' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="hidden lg:flex items-center gap-gutter-sm">
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                        <span>Login Admin</span>
                    </a>
                </div>

                <button type="button" aria-label="Buka menu navigasi" :aria-expanded="menuOpen.toString()"
                        @click="menuOpen = !menuOpen"
                        class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
                    <span class="material-symbols-outlined text-title-lg" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>
            </div>

            <div x-show="menuOpen" x-cloak class="lg:hidden border-t border-light-outline-variant bg-light-surface-container-lowest px-page-margin-mobile py-gutter-md">
                <nav aria-label="Navigasi seluler" class="flex flex-col gap-gutter-sm">
                    @foreach ($navItems as $item)
                        @php($active = request()->routeIs($item['route']))
                        <a href="{{ route($item['route']) }}"
                           @if ($active) aria-current="page" @endif
                           class="px-gutter-md py-3 min-h-12 flex items-center rounded font-label text-label-lg {{ $active ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('login') }}" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-3 min-h-12 rounded bg-light-primary text-light-on-primary font-label text-label-lg">
                        Login Admin
                    </a>
                </nav>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden">
            @yield('content')
        </main>

        <footer class="bg-light-inverse-surface text-light-inverse-on-surface mt-auto">
            <div class="max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin py-section">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-xl pb-section border-b border-light-on-surface-variant">
                    <div class="flex flex-col gap-gutter-sm">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded bg-harvest-yellow text-light-on-secondary-container">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">eco</span>
                            </span>
                            <span class="font-headline text-title-lg text-light-inverse-on-surface">Institut Pertanian</span>
                        </div>
                        <p class="font-body text-body-md text-light-outline-variant">
                            Pusat pendidikan tinggi, riset agronomi, dan pengembangan komoditas unggul berkelanjutan.
                        </p>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-title-md text-light-inverse-on-surface">Profil &amp; Akademik</h2>
                        <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-outline-variant">
                            <li><a href="{{ route('beranda') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Beranda</a></li>
                            <li><a href="{{ route('visi-misi') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Visi &amp; Misi</a></li>
                            <li><a href="{{ route('program-studi') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Program Studi</a></li>
                            <li><a href="{{ route('fasilitas') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Fasilitas Kampus</a></li>
                        </ul>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-title-md text-light-inverse-on-surface">Layanan Komoditas</h2>
                        <ul class="flex flex-col gap-gutter-xs font-body text-body-md text-light-outline-variant">
                            <li><a href="{{ route('katalog.index') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Katalog Komoditas</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Login Admin</a></li>
                            <li><a href="{{ route('admin.komoditas.index') }}" class="hover:text-harvest-yellow transition-colors duration-state-change">Kelola Komoditas (CRUD)</a></li>
                        </ul>
                    </div>

                    <div class="flex flex-col gap-gutter-sm">
                        <h2 class="font-headline text-title-md text-light-inverse-on-surface">Kontak Kampus</h2>
                        <p class="font-body text-body-md text-light-outline-variant">Jl. Raya Agribisnis No. 1, Sukasari, Bogor 16680</p>
                        <p class="font-mono text-mono-sm text-light-outline-variant tabular-nums">(0251) 8622-642</p>
                        <p class="font-body text-body-md text-light-outline-variant">info@institutpertanian.ac.id</p>
                    </div>
                </div>

                <div class="pt-gutter-lg flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
                    <p class="font-body text-label-sm text-light-outline-variant">© 2026 Institut Pertanian. Seluruh hak cipta dilindungi.</p>
                    <div class="flex flex-wrap items-center justify-center gap-gutter-md">
                        <a href="{{ route('sumber-foto') }}" class="font-body text-label-sm text-light-outline-variant underline underline-offset-4 hover:text-harvest-yellow transition-colors duration-state-change">Sumber Foto</a>
                        <p class="font-body text-label-sm text-light-outline-variant">Portal Akademik &amp; Kebun Percobaan</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
