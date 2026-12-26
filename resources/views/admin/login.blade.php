<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Login Admin — Institut Pertanian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Text:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <main class="min-h-screen flex flex-col items-center justify-center py-section lg:py-section-lg px-page-margin-mobile gap-gutter-lg" x-data="{ showPassword: false }">
        <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-sm">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded bg-light-primary text-light-on-primary">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">eco</span>
            </span>
            <span class="font-headline text-title-lg text-light-on-surface">Institut Pertanian</span>
        </a>

        <div class="w-full max-w-md rounded-lg bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs text-center">
                <span class="inline-flex items-center justify-center w-12 h-12 mx-auto rounded-md bg-light-surface-variant text-light-primary">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">lock</span>
                </span>
                <h1 class="font-headline text-headline-md text-light-on-surface">Masuk Panel Admin</h1>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Khusus pengelola kebun percobaan dan administrator katalog komoditas Institut Pertanian.
                </p>
            </div>

            @if ($errors->any())
                <div class="rounded border border-light-error/30 bg-light-error-container px-gutter-md py-gutter-sm text-body-md text-light-on-error-container" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-gutter-md">
                @csrf

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Email Institusi</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">mail</span>
                        <input type="email" name="email" required autofocus inputmode="email" autocomplete="username"
                               value="{{ old('email', 'admin.kebun@institutpertanian.ac.id') }}" placeholder="nama@institutpertanian.ac.id"
                               class="w-full min-h-12 sm:min-h-11 pl-10 pr-gutter-md py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                    </div>
                </label>

                <label class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-lg text-light-on-surface">Kata Sandi</span>
                    <div class="relative flex items-center">
                        <span class="material-symbols-outlined absolute left-3 text-title-lg text-light-on-surface-variant pointer-events-none" aria-hidden="true">key</span>
                        <input :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi"
                               class="w-full min-h-12 sm:min-h-11 pl-10 pr-12 py-gutter-sm rounded border border-light-outline-variant bg-light-surface-container-lowest text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-1 focus:ring-light-primary">
                        <button type="button" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" @click="showPassword = !showPassword"
                                class="absolute right-1.5 inline-flex items-center justify-center w-10 h-10 rounded text-light-on-surface-variant hover:text-light-on-surface">
                            <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </label>

                <div class="flex items-center justify-between gap-gutter-sm py-1">
                    <label class="inline-flex items-center gap-gutter-sm min-h-10 cursor-pointer">
                        <input type="checkbox" name="remember" @checked(old('remember')) class="w-5 h-5 rounded border-light-outline-variant text-light-primary focus:ring-light-primary">
                        <span class="font-body text-body-md text-light-on-surface">Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 sm:py-gutter-sm min-h-12 sm:min-h-11 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
                    <span class="text-label-lg">Masuk ke Panel CRUD</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                </button>
            </form>
        </div>

        <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs py-2 min-h-11 font-label text-label-lg text-light-primary hover:underline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            <span>Kembali ke Beranda Portal</span>
        </a>
    </main>
</body>
</html>
