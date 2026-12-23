<!DOCTYPE html>
<html lang="id" class="h-full bg-neutral-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#171717">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>404 — Halaman Tidak Ditemukan · BikinCV</title>
    @vite(['resources/css/app.css'])
</head>
<body class="h-full font-sans antialiased text-neutral-800 bg-neutral-100 flex items-center justify-center p-6">
    <main class="w-full max-w-md rounded-2xl border border-neutral-200/90 bg-white p-8 shadow-sm text-center">
        <div class="mx-auto mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-neutral-900 text-white shadow-xs">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="9" y1="13" x2="15" y2="13"/>
                <line x1="9" y1="17" x2="13" y2="17"/>
            </svg>
        </div>

        <p class="font-mono text-xs font-semibold uppercase tracking-widest text-neutral-400">404 · Halaman tidak ditemukan</p>
        <h1 class="mt-2 text-xl font-bold tracking-tight text-neutral-900">Ups, alamat ini tidak ada</h1>
        <p class="mt-2 text-xs leading-relaxed text-neutral-500">
            Halaman yang Anda cari mungkin sudah dipindahkan atau salah ketik. Tenang, semua draft CV Anda tetap aman tersimpan di browser ini.
        </p>

        <div class="mt-6">
            <a href="{{ route('cv.editor') }}"
               class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-neutral-900 px-5 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Editor BikinCV
            </a>
        </div>
    </main>
</body>
</html>
