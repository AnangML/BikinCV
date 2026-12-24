@props(['title' => null, 'intro' => true, 'entry' => 'app'])
<!DOCTYPE html>
<html lang="id" class="h-full bg-neutral-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'BikinCV — Buat CV ATS-Friendly Modern & Gratis' }}</title>
    <meta name="description" content="Platform pembuat CV ATS-friendly instan, modern, dan gratis. Format teks murni standar industri HRD dengan ekspor PDF A4 presisi.">
    <meta name="theme-color" content="#171717">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="canonical" href="{{ rtrim(url()->current(), '/') }}/">
    <link rel="image_src" href="{{ asset('og-image.jpg') }}?v=2">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="BikinCV">
    <meta property="og:title" content="{{ $title ?? 'BikinCV — Buat CV ATS-Friendly Modern & Gratis' }}">
    <meta property="og:description" content="Buat CV 100% ATS-friendly dalam hitungan menit. 13 template 1-kolom standar HRD, tanpa login, privasi terjaga di browser, ekspor PDF A4 presisi.">
    <meta property="og:url" content="{{ rtrim(url()->current(), '/') }}/">
    <meta property="og:image" content="{{ asset('og-image.jpg') }}?v=2">
    <meta property="og:image:secure_url" content="{{ asset('og-image.jpg') }}?v=2">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="BikinCV — Pembuat CV 100% ATS-Friendly Modern & Gratis">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'BikinCV — Buat CV ATS-Friendly Modern & Gratis' }}">
    <meta name="twitter:description" content="Buat CV 100% ATS-friendly dalam hitungan menit. 13 template 1-kolom standar HRD, tanpa login, privasi terjaga di browser, ekspor PDF A4 presisi.">
    <meta name="twitter:image" content="{{ asset('og-image.jpg') }}?v=2">

    <!-- Preconnect & Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..700;1,400..700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=EB+Garamond:ital,wght@0,400..700;1,400..700&family=Inter:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Merriweather:ital,wght@0,300;0,400;0,700;1,300;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet"></noscript>

    <!-- Scripts & Styles via Vite -->
    <script>
        (function () {
            try {
                if (window.localStorage.getItem('bikincv_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch {}
        })();
    </script>
    @if ($intro)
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
    @endif
    @vite(['resources/css/app.css', "resources/js/{$entry}.js"])
</head>
<body class="h-full font-sans antialiased text-neutral-800 bg-neutral-100 selection:bg-neutral-900 selection:text-white">
    @if ($intro)
        <div id="bikincv-intro" class="no-print fixed inset-0 z-[9999] flex cursor-pointer items-center justify-center overflow-hidden bg-neutral-950 text-white" role="status" aria-live="polite" aria-label="Memuat BikinCV" title="Klik untuk langsung masuk">
        <div class="bikincv-intro-grid pointer-events-none absolute inset-0"></div>
        <div class="bikincv-intro-orb-1 pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="bikincv-intro-orb-2 pointer-events-none absolute -bottom-28 -right-20 h-96 w-96 rounded-full bg-sky-400/20 blur-3xl"></div>
        <div class="bikincv-intro-orb-3 pointer-events-none absolute left-1/2 top-1/2 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-emerald-300/12 blur-3xl"></div>

        <div class="relative flex flex-col items-center px-6 text-center">
            {{-- Animated Mini A4 CV Card with Live ATS Scan --}}
            <div class="bikincv-intro-doc-stage relative mb-7">
                <div class="bikincv-intro-doc relative h-[118px] w-[90px] overflow-hidden rounded-xl border border-white/15 bg-white/[0.06] p-3 shadow-[0_24px_60px_-20px_rgba(0,0,0,0.85),inset_0_1px_0_rgba(255,255,255,0.12)] backdrop-blur-md">
                    {{-- Header skeleton --}}
                    <div class="flex items-center gap-2 pb-2.5 border-b border-white/10">
                        <span class="bikincv-doc-pill h-5 w-5 shrink-0 rounded-full bg-gradient-to-br from-sky-200 to-indigo-300" style="--delay: 120ms;"></span>
                        <div class="flex-1 space-y-1.5">
                            <span class="bikincv-doc-line block h-1.5 w-full rounded-full bg-white/85" style="--delay: 165ms;"></span>
                            <span class="bikincv-doc-line block h-1 w-2/3 rounded-full bg-white/35" style="--delay: 210ms;"></span>
                        </div>
                    </div>

                    {{-- Summary skeleton --}}
                    <div class="mt-2.5 space-y-1.5">
                        <span class="bikincv-doc-line block h-1 w-full rounded-full bg-white/35" style="--delay: 255ms;"></span>
                        <span class="bikincv-doc-line block h-1 w-4/5 rounded-full bg-white/25" style="--delay: 300ms;"></span>
                    </div>

                    {{-- Experience skeleton --}}
                    <div class="mt-3 space-y-1.5">
                        <span class="bikincv-doc-line block h-1 w-1/3 rounded-full bg-sky-300/70" style="--delay: 345ms;"></span>
                        <span class="bikincv-doc-line block h-1 w-full rounded-full bg-white/40" style="--delay: 390ms;"></span>
                        <span class="bikincv-doc-line block h-1 w-11/12 rounded-full bg-white/25" style="--delay: 435ms;"></span>
                    </div>

                    {{-- Skills pills --}}
                    <div class="mt-3 flex items-center gap-1">
                        <span class="bikincv-doc-pill h-2 w-5 rounded-full bg-white/25" style="--delay: 480ms;"></span>
                        <span class="bikincv-doc-pill h-2 w-6 rounded-full bg-indigo-300/40" style="--delay: 520ms;"></span>
                        <span class="bikincv-doc-pill h-2 w-4 rounded-full bg-emerald-300/35" style="--delay: 560ms;"></span>
                    </div>

                    {{-- Sweeping ATS Scan Beam --}}
                    <div class="bikincv-intro-scan pointer-events-none absolute inset-x-0 top-0 h-10 bg-gradient-to-b from-emerald-300/0 via-emerald-300/20 to-emerald-300/0">
                        <div class="h-px w-full bg-gradient-to-r from-transparent via-emerald-300/90 to-transparent shadow-[0_0_12px_rgba(110,231,183,0.9)]"></div>
                    </div>
                </div>

                {{-- Popping ATS Verified Badge --}}
                <span class="bikincv-intro-badge absolute -bottom-2 -right-2 flex h-7 w-7 items-center justify-center rounded-full border-2 border-neutral-950 bg-emerald-400 text-neutral-950 shadow-[0_0_24px_rgba(52,211,153,0.65)]">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </span>
            </div>

            <div class="bikincv-intro-brand mb-2 flex items-center gap-2.5">
                <span class="text-3xl font-extrabold tracking-[-0.04em] sm:text-4xl">Bikin<span class="font-light text-white/45">CV</span></span>
            </div>

            <p class="bikincv-intro-text mb-1.5 text-[10px] font-semibold uppercase tracking-[0.32em] text-white/45">ATS-Friendly CV Builder</p>
            <p class="bikincv-intro-text text-xs text-white/60 sm:text-sm">Menyiapkan 13 template 100% ATS...</p>

            <div class="relative mt-7 h-1 w-48 overflow-hidden rounded-full bg-white/10 sm:w-56">
                <div class="bikincv-intro-progress relative h-full w-full origin-left rounded-full bg-gradient-to-r from-indigo-400 via-sky-300 to-emerald-300 shadow-[0_0_14px_rgba(125,211,252,0.75)]"></div>
            </div>

            <p class="bikincv-intro-text mt-4 text-[10px] tracking-wide text-white/35">Privasi aman · Data tersimpan di browser · Klik untuk lewati</p>
        </div>
        </div>
    @endif

    {{ $slot }}
</body>
</html>
