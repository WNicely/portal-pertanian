<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Panel Admin') — Institut Pertanian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    @php
        $navItems = [
            ['route' => 'admin.komoditas.index', 'pattern' => 'admin.komoditas.*', 'label' => 'Komoditas', 'icon' => 'inventory_2'],
            ['route' => 'admin.berita.index', 'pattern' => 'admin.berita.*', 'label' => 'Berita', 'icon' => 'newspaper'],
            ['route' => 'admin.pengumuman.index', 'pattern' => 'admin.pengumuman.*', 'label' => 'Pengumuman', 'icon' => 'campaign'],
        ];
    @endphp

    <div class="min-h-screen flex" x-data="{ menuOpen: false }">
        <aside aria-label="Navigasi Admin" class="hidden lg:flex lg:w-64 shrink-0 min-h-screen flex-col justify-between bg-light-surface-container-lowest border-r border-light-outline-variant p-gutter-lg">
            <div class="flex flex-col gap-gutter-xl">
                <div class="flex items-center gap-gutter-sm">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-primary text-light-on-primary">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
                    </span>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-surface leading-tight">Institut Pertanian</span>
                        <span class="font-label text-label-sm text-light-on-surface-variant">Panel Admin</span>
                    </div>
                </div>

                <nav class="flex flex-col gap-gutter-xs">
                    @foreach ($navItems as $item)
                        @php($active = request()->routeIs($item['pattern']))
                        <a href="{{ route($item['route']) }}"
                           @if ($active) aria-current="page" @endif
                           class="w-full flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-11 rounded font-label text-label-lg transition-colors duration-state-change {{ $active ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' }}">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="pt-gutter-lg border-t border-light-outline-variant flex flex-col gap-gutter-sm">
                <p class="font-body text-label-sm text-light-on-surface-variant truncate">{{ Auth::user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm min-h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-error hover:bg-light-error-container hover:text-light-on-error-container font-label text-label-lg transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="lg:hidden sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">
                <div class="px-page-margin-mobile h-16 flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="inline-flex items-center justify-center w-9 h-9 rounded bg-light-primary text-light-on-primary">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
                        </span>
                        <div class="flex flex-col">
                            <span class="font-headline text-title-md text-light-on-surface leading-tight">Institut Pertanian</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant">Panel Admin</span>
                        </div>
                    </div>

                    <button type="button" aria-label="Buka menu admin" :aria-expanded="menuOpen.toString()"
                            @click="menuOpen = !menuOpen"
                            class="inline-flex items-center justify-center w-11 h-11 rounded border border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface">
                        <span class="material-symbols-outlined text-title-lg" x-text="menuOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                    </button>
                </div>

                <div x-show="menuOpen" x-cloak class="border-t border-light-outline-variant bg-light-surface-container-lowest px-page-margin-mobile py-gutter-md">
                    <nav aria-label="Menu admin seluler" class="flex flex-col gap-gutter-sm">
                        @foreach ($navItems as $item)
                            @php($active = request()->routeIs($item['pattern']))
                            <a href="{{ route($item['route']) }}" @click="menuOpen = false"
                               @if ($active) aria-current="page" @endif
                               class="w-full flex items-center gap-gutter-sm px-gutter-md py-3 min-h-12 rounded font-label text-label-lg {{ $active ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}" class="mt-gutter-xs">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-md py-3 min-h-12 rounded border border-light-outline-variant text-light-error font-label text-label-lg">
                                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">logout</span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </header>

            <main class="flex-1 py-gutter-xl lg:py-section overflow-x-hidden">
                <div class="max-w-6xl mx-auto px-page-margin-mobile lg:px-page-margin">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
