<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-neutral-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'BikinCV — Buat CV ATS-Friendly Modern & Gratis' }}</title>
    <meta name="description" content="Platform pembuat CV ATS-friendly instan, modern, dan gratis. Format teks murni standar industri HRD dengan ekspor PDF A4 presisi.">

    <!-- Preconnect & Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..700;1,400..700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles via Vite -->
    <script>
        (function () {
            try {
                const forceIntro = new URLSearchParams(window.location.search).has('intro');
                const hasSeenIntro = window.sessionStorage.getItem('bikincv_intro_seen') === '1';

                if (!forceIntro && hasSeenIntro) {
                    document.documentElement.classList.add('bikincv-intro-skip');

                    return;
                }

                window.sessionStorage.setItem('bikincv_intro_seen', '1');
            } catch {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-neutral-800 bg-neutral-100 selection:bg-neutral-900 selection:text-white">
    <div id="bikincv-intro" class="no-print fixed inset-0 z-[9999] flex cursor-pointer items-center justify-center overflow-hidden bg-neutral-950 text-white" role="status" aria-live="polite" aria-label="Memuat BikinCV" title="Klik untuk langsung masuk">
        <div class="bikincv-intro-grid pointer-events-none absolute inset-0"></div>
        <div class="pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-20 h-96 w-96 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="pointer-events-none absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-300/10 blur-3xl"></div>

        <div class="bikincv-intro-content relative flex flex-col items-center px-6 text-center">
            <div class="mb-5 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-neutral-950 shadow-[0_12px_40px_-12px_rgba(255,255,255,0.55)]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </span>
                <span class="text-3xl font-extrabold tracking-[-0.04em] sm:text-4xl">Bikin<span class="font-light text-white/45">CV</span></span>
            </div>

            <p class="mb-2 text-[10px] font-semibold uppercase tracking-[0.32em] text-white/40">ATS-Friendly CV Builder</p>
            <p class="text-xs text-white/55 sm:text-sm">Menyiapkan ruang kerja CV Anda...</p>

            <div class="mt-7 h-1 w-44 overflow-hidden rounded-full bg-white/10 sm:w-52">
                <div class="bikincv-intro-progress h-full w-full origin-left rounded-full bg-linear-to-r from-white via-sky-200 to-indigo-300"></div>
            </div>

            <p class="mt-4 text-[10px] tracking-wide text-white/35">Privasi aman · Data tersimpan di browser</p>
        </div>
    </div>

    {{ $slot }}
</body>
</html>
