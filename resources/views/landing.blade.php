<x-layouts.app :title="'BikinCV — Buat CV ATS-Friendly Modern & Gratis'" :intro="false" entry="landing">
    @php
        $templateGroups = $templateGroups ?? config('cv_templates.groups', []);
        $templateFilters = config('cv_templates.filters', []);
        $templates = collect($templateGroups)
            ->flatMap(function (array $group): array {
                return collect($group['items'] ?? [])
                    ->map(function (array $item) use ($group): array {
                        $item['groupKey'] = $item['groupKey'] ?? $group['key'];
                        $item['groupLabel'] = $group['label'];

                        return $item;
                    })
                    ->all();
            })
            ->values()
            ->all();

        $features = [
            [
                'title' => '13 Template 1-Kolom 100% ATS',
                'description' => 'Semua template memakai teks murni tanpa tabel atau kolom ganda yang menghambat parser ATS.',
                'path' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
            [
                'title' => 'Audit Skor ATS & JD Matcher',
                'description' => 'Cek kelengkapan CV dan cocokkan kata kunci lowongan langsung di browser tanpa mengirim data.',
                'path' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            ],
            [
                'title' => 'Poles & Terjemah AI Opsional',
                'description' => 'Rapikan kalimat dengan Cloudflare Workers AI dan terjemahkan ke English dengan Google Gemini AI.',
                'path' => 'M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z',
            ],
            [
                'title' => 'Dukungan ID & EN Instan',
                'description' => 'Langsung pilih template English (ATS) tanpa perlu AI—label dan contoh CV menyesuaikan otomatis.',
                'path' => 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129',
            ],
            [
                'title' => 'Multi-Draft & Backup JSON',
                'description' => 'Simpan hingga 15 versi CV di localStorage dan ekspor/impor backup JSON kapan saja.',
                'path' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
            ],
            [
                'title' => 'Ekspor PDF A4 & Dark Mode',
                'description' => 'Unduh PDF A4 bersih lewat dialog cetak browser tanpa watermark, nyaman juga di mode gelap.',
                'path' => 'M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z',
            ],
        ];

        $steps = [
            [
                'number' => '01',
                'title' => 'Pilih Template & Bahasa',
                'description' => 'Tentukan 1 dari 13 template ATS resmi dan pilih bahasa Indonesia atau English.',
            ],
            [
                'number' => '02',
                'title' => 'Isi & Poles CV',
                'description' => 'Lengkapi data, cek skor ATS, cocokkan lowongan, dan gunakan Poles AI bila perlu.',
            ],
            [
                'number' => '03',
                'title' => 'Unduh PDF Bersih',
                'description' => 'Ekspor ke PDF A4 siap kirim ke HRD tanpa watermark dan tanpa perlu login.',
            ],
        ];

        $cvProfile = [
            'name' => 'Budi Pratama',
            'role' => 'Senior Full Stack Software Engineer',
            'email' => 'budi.pratama@example.com',
            'phone' => '+62 812-3456-7890',
            'location' => 'Jakarta',
            'linkedin' => 'linkedin.com/in/budipratama',
            'summary' => 'Software Engineer dengan pengalaman 7+ tahun membangun aplikasi web berskala besar, API berkinerja tinggi, dan sistem pembayaran digital. Berpengalaman memimpin tim lintas fungsi, menerapkan CI/CD, serta meningkatkan performa layanan hingga 42%.',
            'experiences' => [
                [
                    'role' => 'Lead Full Stack Engineer',
                    'company' => 'PT Solusi Teknologi Nusantara',
                    'location' => 'Jakarta',
                    'period' => '2022 – Sekarang',
                    'bullets' => [
                        'Merancang ulang arsitektur pembayaran microservice untuk 500.000+ transaksi harian dengan uptime 99,95%.',
                        'Mengoptimalkan query MySQL dan caching Redis hingga latensi API turun 42%.',
                        'Memimpin tim 5 engineer, menetapkan code review, observability, dan pipeline CI/CD.',
                        'Berkolaborasi dengan tim produk dan compliance untuk integrasi 5 bank nasional.',
                    ],
                ],
                [
                    'role' => 'Senior Software Engineer',
                    'company' => 'Inovasi Digital Studio',
                    'location' => 'Jakarta',
                    'period' => '2019 – 2021',
                    'bullets' => [
                        'Mengembangkan 12+ fitur core e-commerce berbasis Laravel, Vue.js, dan Tailwind CSS.',
                        'Meningkatkan stabilitas rilis melalui unit test, dokumentasi API, dan monitoring error.',
                        'Melakukan mentoring 3 engineer junior serta review arsitektur fitur baru.',
                    ],
                ],
                [
                    'role' => 'Software Engineer',
                    'company' => 'PT Kreasi Digital Mandiri',
                    'location' => 'Bandung',
                    'period' => '2017 – 2019',
                    'bullets' => [
                        'Membangun modul manajemen inventaris dan laporan penjualan berbasis PHP dan MySQL.',
                        'Mengotomatiskan proses deployment server dari manual menjadi script harian.',
                    ],
                ],
            ],
            'projects' => [
                [
                    'name' => 'Sistem Rekening Bersama',
                    'description' => 'Platform pembayaran SaaS dengan 99,95% uptime, audit trail, dan integrasi 5 bank nasional.',
                ],
                [
                    'name' => 'Dashboard Analitik Retensi',
                    'description' => 'Aplikasi real-time berbasis Vue.js dan WebSocket untuk memantau 50+ tim operasional.',
                ],
            ],
            'education' => [
                [
                    'degree' => 'S1 Teknik Informatika',
                    'school' => 'Universitas Indonesia',
                    'period' => '2013 – 2017',
                    'note' => 'IPK 3.72/4.00 · Skripsi: Optimasi Query Terdistribusi',
                ],
            ],
            'certifications' => [
                [
                    'name' => 'AWS Certified Developer – Associate',
                    'issuer' => 'Amazon Web Services',
                    'period' => '2023',
                ],
                [
                    'name' => 'Professional Scrum Master I (PSM I)',
                    'issuer' => 'Scrum.org',
                    'period' => '2021',
                ],
            ],
            'training' => [
                [
                    'name' => 'Microservices Architecture & Kubernetes',
                    'issuer' => 'Dicoding',
                    'period' => '2022',
                ],
                [
                    'name' => 'Leadership Essentials for Engineers',
                    'issuer' => 'Skillshare',
                    'period' => '2023',
                ],
            ],
            'skills' => ['PHP 8.3', 'Laravel', 'TypeScript', 'Vue.js', 'Node.js', 'PostgreSQL', 'MySQL', 'Redis', 'Docker', 'Kubernetes', 'AWS', 'CI/CD'],
            'languages' => [
                ['name' => 'Bahasa Indonesia', 'level' => 'Native'],
                ['name' => 'English', 'level' => 'Professional · TOEFL 610'],
            ],
        ];

        $cvSlides = [
            ['label' => 'The Classic Executive', 'style' => 'classic'],
            ['label' => 'Modern Minimalist', 'style' => 'modern'],
            ['label' => 'Tech & Engineering', 'style' => 'tech'],
            ['label' => "The Harvard / Jake's ATS", 'style' => 'harvard'],
        ];
    @endphp

    <div class="min-h-screen bg-white text-neutral-900 transition-colors duration-300 dark:bg-neutral-950 dark:text-neutral-100">
        <header class="sticky top-0 z-40 border-b border-neutral-200/80 bg-white/85 backdrop-blur-md dark:border-neutral-800/80 dark:bg-neutral-950/85">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="BikinCV — Beranda">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-neutral-900 text-white shadow-xs dark:bg-white dark:text-neutral-950">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </span>
                    <span class="text-base font-extrabold tracking-tight text-neutral-950 dark:text-white">Bikin<span class="font-light text-neutral-400 dark:text-neutral-500">CV</span></span>
                </a>

                <nav class="hidden items-center gap-7 text-xs font-medium text-neutral-500 md:flex dark:text-neutral-400" aria-label="Navigasi utama">
                    <a href="#fitur" data-nav-link="fitur" class="landing-nav-link transition-colors hover:text-neutral-950 dark:hover:text-white">Fitur</a>
                    <a href="#template" data-nav-link="template" class="landing-nav-link transition-colors hover:text-neutral-950 dark:hover:text-white">Template</a>
                    <a href="#cara-kerja" data-nav-link="cara-kerja" class="landing-nav-link transition-colors hover:text-neutral-950 dark:hover:text-white">Cara Kerja</a>
                    <a href="#privasi" data-nav-link="privasi" class="landing-nav-link transition-colors hover:text-neutral-950 dark:hover:text-white">Privasi</a>
                </nav>

                <div class="flex items-center gap-2">
                    <button type="button" id="landing-theme-toggle"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-neutral-200 bg-white text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white"
                            aria-label="Ganti tema" aria-pressed="false" title="Ganti tema">
                        <svg class="h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                        <svg class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </button>
                    <button type="button" data-open-donation aria-label="Donasi untuk BikinCV" title="Donasi"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-xl border border-neutral-200 bg-white px-2.5 text-xs font-semibold text-neutral-600 transition-colors hover:border-neutral-300 hover:bg-neutral-50 hover:text-neutral-950 cursor-pointer dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white sm:px-3">
                        <svg class="h-3.5 w-3.5 text-rose-500" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-.383-.218 25.18 25.18 0 01-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0112 5.052 5.5 5.5 0 0116.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 01-4.244 3.17 15.247 15.247 0 01-.383.219l-.022.012-.007.004-.003.001a.752.752 0 01-.704 0l-.003-.001z" />
                        </svg>
                        <span class="hidden sm:inline">Donasi</span>
                    </button>
                    <a href="{{ route('cv.editor') }}"
                       class="inline-flex h-9 items-center justify-center rounded-xl bg-neutral-900 px-4 text-xs font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200">
                        Buka Editor
                    </a>
                </div>
            </div>
        </header>

        <main>
            <section class="relative overflow-hidden">
                <div class="landing-hero-grid pointer-events-none absolute inset-0 opacity-70"></div>
                <div class="pointer-events-none absolute -left-32 top-0 h-72 w-72 rounded-full bg-indigo-300/25 blur-3xl dark:bg-indigo-500/10"></div>
                <div class="pointer-events-none absolute -right-24 top-24 h-80 w-80 rounded-full bg-emerald-200/35 blur-3xl dark:bg-emerald-500/10"></div>

                <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:py-24">
                    <div class="text-center lg:text-left">
                        <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[11px] font-semibold text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            100% ATS-Friendly · Gratis · Tanpa Login
                        </span>

                        <h1 class="mt-5 text-4xl font-extrabold tracking-[-0.04em] text-neutral-950 sm:text-5xl lg:text-[3.45rem] lg:leading-[1.06] dark:text-white">
                            Buat CV Standar HRD dalam <span class="text-indigo-600 dark:text-indigo-300">Hitungan Menit.</span>
                        </h1>

                        <p class="mx-auto mt-5 max-w-xl text-sm leading-relaxed text-neutral-600 sm:text-base dark:text-neutral-400 lg:mx-0">
                            13 template 1-kolom ATS-friendly, dukungan Indonesia &amp; English langsung, Poles AI, dan ekspor PDF A4 tanpa watermark—semua tersimpan aman di browser Anda.
                        </p>

                        <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row lg:justify-start">
                            <a href="{{ route('cv.editor') }}"
                               class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl bg-neutral-900 px-5 text-sm font-semibold text-white shadow-lg shadow-neutral-950/10 transition-all hover:-translate-y-0.5 hover:bg-neutral-800 sm:w-auto dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200">
                                Mulai Buat CV
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </a>
                            <a href="#template"
                               class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-xl border border-neutral-200 bg-white px-5 text-sm font-semibold text-neutral-700 transition-colors hover:border-neutral-300 hover:bg-neutral-50 sm:w-auto dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
                                Lihat Template
                            </a>
                        </div>

                        <div class="mt-4 flex flex-col items-center gap-2 lg:items-start">
                            <a id="landing-draft-shortcut" href="{{ route('cv.editor') }}" hidden
                               class="hidden items-center gap-1.5 text-xs font-medium text-emerald-700 transition-colors hover:text-emerald-900 dark:text-emerald-300 dark:hover:text-emerald-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Draft tersimpan terdeteksi · <span class="font-semibold underline underline-offset-4">Lanjutkan CV Terakhir →</span>
                            </a>
                            <a href="{{ route('cv.editor', ['lang' => 'en']) }}"
                               class="text-xs font-medium text-neutral-500 underline-offset-4 transition-colors hover:text-neutral-900 hover:underline dark:text-neutral-400 dark:hover:text-white">
                                Langsung mode English (EN) →
                            </a>
                        </div>

                        <div class="mt-7 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[11px] font-medium text-neutral-500 dark:text-neutral-400 lg:justify-start">
                            <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 dark:text-emerald-400">✓</span> Tanpa login</span>
                            <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 dark:text-emerald-400">✓</span> Tanpa watermark</span>
                            <span class="inline-flex items-center gap-1.5"><span class="text-emerald-600 dark:text-emerald-400">✓</span> Data di browser</span>
                        </div>
                    </div>

                    <div class="relative mx-auto w-full max-w-md lg:max-w-lg" data-cv-slider>
                        <div class="relative">
                        <div class="absolute -inset-4 rounded-[2rem] bg-linear-to-tr from-indigo-200/60 via-transparent to-emerald-200/60 blur-2xl dark:from-indigo-500/10 dark:to-emerald-500/10"></div>
                        <div class="relative rotate-1 rounded-2xl border border-neutral-200/80 bg-white p-3 shadow-[0_30px_80px_-30px_rgba(23,23,23,0.35)] transition-transform duration-500 hover:rotate-0 dark:border-neutral-800 dark:bg-neutral-900">
                            <div class="relative aspect-[210/297] overflow-hidden rounded-xl border border-neutral-100 bg-white dark:border-neutral-800 dark:bg-neutral-50">
                                <div class="relative h-full w-full">
                                    @foreach ($cvSlides as $slideIndex => $slide)
                                        @php
                                            $isClassic = $slide['style'] === 'classic';
                                            $isModern = $slide['style'] === 'modern';
                                            $isTech = $slide['style'] === 'tech';
                                            $isHarvard = $slide['style'] === 'harvard';
                                            $headingClass = match ($slide['style']) {
                                                'modern' => 'text-indigo-600',
                                                'tech' => 'border-l-2 border-sky-500 pl-1.5 text-neutral-900',
                                                'harvard' => 'font-serif text-neutral-900',
                                                default => 'font-serif text-neutral-800',
                                            };
                                            $chipClass = match ($slide['style']) {
                                                'modern' => 'bg-indigo-50 text-indigo-700 ring-1 ring-indigo-100',
                                                'tech' => 'bg-neutral-900/5 font-mono text-neutral-800 ring-1 ring-neutral-200',
                                                'harvard' => 'border border-neutral-300 bg-white text-neutral-700',
                                                default => 'bg-neutral-100 text-neutral-700',
                                            };
                                            $sectionDivider = $isHarvard ? '<div class="h-px bg-neutral-300"></div>' : '';
                                        @endphp
                                        <article class="landing-cv-slide absolute inset-0 {{ $slideIndex === 0 ? 'is-active' : '' }}"
                                                 data-cv-slide
                                                 data-slide-label="{{ $slide['label'] }}"
                                                 aria-hidden="{{ $slideIndex === 0 ? 'false' : 'true' }}">
                                            <div class="flex h-full flex-col overflow-hidden rounded-xl bg-white p-2.5 text-left text-neutral-900 sm:p-3 lg:p-4 {{ $isClassic || $isHarvard ? 'font-serif' : '' }}">
                                                @php
                                                    $headingBase = 'text-[5.5px] font-bold uppercase tracking-[0.12em] sm:text-[7px] lg:text-[8px]';
                                                    $bodyBase = 'text-[5px] leading-[1.35] text-neutral-700 sm:text-[7px] lg:text-[8px]';
                                                    $roleBase = 'text-[6px] font-bold text-neutral-900 sm:text-[8px] lg:text-[9px]';
                                                    $metaBase = 'shrink-0 text-[4.5px] text-neutral-500 sm:text-[6px] lg:text-[7px]';
                                                    $sectionClass = 'mb-1.5 sm:mb-2';
                                                @endphp

                                                @if ($isTech)
                                                    <div class="-mx-2.5 -mt-2.5 mb-1.5 flex items-start justify-between gap-3 bg-neutral-900 px-2.5 py-2 text-white sm:-mx-3 sm:-mt-3 sm:mb-2 sm:px-3 sm:py-2.5 lg:-mx-4 lg:-mt-4 lg:px-4">
                                                        <div>
                                                            <p class="text-xs font-extrabold leading-none tracking-tight sm:text-base lg:text-lg">{{ $cvProfile['name'] }}</p>
                                                            <p class="mt-0.5 text-[5.5px] font-medium text-sky-300 sm:text-[7.5px] lg:text-[8.5px]">{{ $cvProfile['role'] }}</p>
                                                            <p class="mt-1 text-[4.5px] text-neutral-400 sm:text-[6px] lg:text-[7px]">{{ $cvProfile['email'] }} · {{ $cvProfile['phone'] }} · {{ $cvProfile['linkedin'] }}</p>
                                                        </div>
                                                        <span class="rounded-md border border-white/15 bg-white/10 px-1 py-0.5 font-mono text-[4.5px] text-sky-200 sm:px-1.5 sm:text-[5.5px] lg:text-[6.5px]">ATS READY</span>
                                                    </div>
                                                @elseif ($isModern)
                                                    <div class="mb-1.5 flex items-start justify-between gap-3 border-b border-neutral-200 pb-1.5 sm:mb-2 sm:pb-2">
                                                        <div class="border-l-4 border-indigo-500 pl-2 sm:pl-2.5">
                                                            <p class="text-xs font-extrabold leading-none tracking-tight sm:text-base lg:text-lg">{{ $cvProfile['name'] }}</p>
                                                            <p class="mt-0.5 text-[5.5px] font-semibold text-indigo-600 sm:text-[7.5px] lg:text-[8.5px]">{{ $cvProfile['role'] }}</p>
                                                            <p class="mt-1 text-[4.5px] text-neutral-500 sm:text-[6px] lg:text-[7px]">{{ $cvProfile['email'] }} · {{ $cvProfile['phone'] }}</p>
                                                        </div>
                                                        <div class="text-right text-[4.5px] leading-relaxed text-neutral-500 sm:text-[6px] lg:text-[7px]">
                                                            {{ $cvProfile['location'] }}<br>{{ $cvProfile['linkedin'] }}
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="mb-1.5 text-center sm:mb-2">
                                                        <p class="text-xs font-bold leading-none tracking-tight sm:text-base lg:text-lg {{ $isHarvard ? 'uppercase tracking-[0.1em]' : '' }}">{{ $cvProfile['name'] }}</p>
                                                        <p class="mt-0.5 text-[5.5px] font-medium text-neutral-600 sm:text-[7.5px] lg:text-[8.5px]">{{ $cvProfile['role'] }}</p>
                                                        <p class="mt-1 text-[4.5px] text-neutral-500 sm:text-[6px] lg:text-[7px]">{{ $cvProfile['email'] }} · {{ $cvProfile['phone'] }} · {{ $cvProfile['location'] }} · {{ $cvProfile['linkedin'] }}</p>
                                                        <div class="mt-1 h-px bg-neutral-900/80"></div>
                                                    </div>
                                                @endif

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Ringkasan Profil</p>
                                                    {!! $sectionDivider !!}
                                                    <p class="mt-0.5 {{ $bodyBase }}">{{ $cvProfile['summary'] }}</p>
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Pengalaman Kerja</p>
                                                    {!! $sectionDivider !!}
                                                    @foreach ($cvProfile['experiences'] as $experience)
                                                        <div class="mt-0.5 sm:mt-1">
                                                            <div class="flex items-baseline justify-between gap-2">
                                                                <p class="{{ $roleBase }}">{{ $experience['role'] }} <span class="font-normal text-neutral-500">· {{ $experience['company'] }} · {{ $experience['location'] }}</span></p>
                                                                <span class="{{ $metaBase }}">{{ $experience['period'] }}</span>
                                                            </div>
                                                            <ul class="mt-0.5 list-disc space-y-px pl-2 {{ $bodyBase }} sm:pl-2.5">
                                                                @foreach ($experience['bullets'] as $bullet)
                                                                    <li>{{ $bullet }}</li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Proyek Unggulan</p>
                                                    {!! $sectionDivider !!}
                                                    @foreach ($cvProfile['projects'] as $project)
                                                        <p class="mt-0.5 {{ $bodyBase }}"><span class="font-bold text-neutral-900">{{ $project['name'] }}</span> — {{ $project['description'] }}</p>
                                                    @endforeach
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Pendidikan</p>
                                                    {!! $sectionDivider !!}
                                                    @foreach ($cvProfile['education'] as $education)
                                                        <div class="mt-0.5 flex items-baseline justify-between gap-2">
                                                            <p class="{{ $roleBase }}">{{ $education['degree'] }} <span class="font-normal text-neutral-500">· {{ $education['school'] }}</span></p>
                                                            <span class="{{ $metaBase }}">{{ $education['period'] }}</span>
                                                        </div>
                                                        <p class="mt-0.5 text-[4.5px] text-neutral-600 sm:text-[6px] lg:text-[7px]">{{ $education['note'] }}</p>
                                                    @endforeach
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Sertifikasi &amp; Lisensi</p>
                                                    {!! $sectionDivider !!}
                                                    @foreach ($cvProfile['certifications'] as $certification)
                                                        <div class="mt-0.5 flex items-baseline justify-between gap-2">
                                                            <p class="{{ $roleBase }}">{{ $certification['name'] }} <span class="font-normal text-neutral-500">· {{ $certification['issuer'] }}</span></p>
                                                            <span class="{{ $metaBase }}">{{ $certification['period'] }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Pelatihan &amp; Seminar</p>
                                                    {!! $sectionDivider !!}
                                                    @foreach ($cvProfile['training'] as $training)
                                                        <div class="mt-0.5 flex items-baseline justify-between gap-2">
                                                            <p class="{{ $roleBase }}">{{ $training['name'] }} <span class="font-normal text-neutral-500">· {{ $training['issuer'] }}</span></p>
                                                            <span class="{{ $metaBase }}">{{ $training['period'] }}</span>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <div class="{{ $sectionClass }}">
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Keahlian &amp; Teknologi</p>
                                                    {!! $sectionDivider !!}
                                                    <div class="mt-0.5 flex flex-wrap gap-0.5 sm:gap-1">
                                                        @foreach ($cvProfile['skills'] as $skill)
                                                            <span class="rounded px-0.5 py-px text-[4.5px] font-medium sm:px-1 sm:text-[6px] lg:px-1.5 lg:text-[7px] {{ $chipClass }}">{{ $skill }}</span>
                                                        @endforeach
                                                    </div>
                                                </div>

                                                <div>
                                                    <p class="{{ $headingBase }} {{ $headingClass }}">Bahasa</p>
                                                    {!! $sectionDivider !!}
                                                    <div class="mt-0.5 flex flex-wrap gap-x-2 gap-y-0.5 sm:gap-x-3">
                                                        @foreach ($cvProfile['languages'] as $language)
                                                            <p class="{{ $bodyBase }}"><span class="font-bold text-neutral-900">{{ $language['name'] }}</span> — {{ $language['level'] }}</p>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="absolute -right-3 top-8 flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-3 py-2 text-[11px] font-bold text-emerald-700 shadow-xl shadow-emerald-950/10 dark:border-emerald-500/20 dark:bg-neutral-900 dark:text-emerald-300 sm:-right-6">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-500 text-white">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </span>
                            100% ATS Ready
                        </div>

                        <div class="absolute -bottom-4 -left-2 flex items-center gap-2 rounded-xl border border-neutral-200 bg-white px-3 py-2 text-[10px] font-semibold text-neutral-600 shadow-xl shadow-neutral-950/10 dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 sm:-left-6">
                            <span class="h-2 w-2 rounded-full bg-indigo-500"></span>
                            PDF A4 siap kirim HRD
                        </div>
                        </div>

                        <div class="mt-9 flex items-center justify-between gap-3 px-1">
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-neutral-400">Live preview</p>
                                <p class="truncate text-[11px] font-bold text-neutral-900 dark:text-white" data-slide-caption>{{ $cvSlides[0]['label'] }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1.5" aria-label="Pilih preview template">
                                    @foreach ($cvSlides as $slideIndex => $slide)
                                        <button type="button"
                                                data-slide-dot
                                                data-slide-index="{{ $slideIndex }}"
                                                aria-label="Tampilkan {{ $slide['label'] }}"
                                                aria-current="{{ $slideIndex === 0 ? 'true' : 'false' }}"
                                                class="h-1.5 w-1.5 rounded-full bg-neutral-300 transition-all cursor-pointer dark:bg-neutral-700"></button>
                                    @endforeach
                                </div>
                                <button type="button" data-slide-prev aria-label="Template sebelumnya"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-neutral-200 bg-white text-neutral-600 transition-colors hover:border-neutral-300 hover:text-neutral-950 cursor-pointer dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <button type="button" data-slide-next aria-label="Template berikutnya"
                                        class="inline-flex h-7 w-7 items-center justify-center rounded-lg border border-neutral-200 bg-white text-neutral-600 transition-colors hover:border-neutral-300 hover:text-neutral-950 cursor-pointer dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800 dark:hover:text-white">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section aria-label="Keunggulan singkat" class="border-y border-neutral-200/80 bg-neutral-50/70 dark:border-neutral-800/80 dark:bg-neutral-900/40">
                <div class="mx-auto grid max-w-6xl grid-cols-2 gap-6 px-4 py-8 sm:px-6 md:grid-cols-4">
                    <div class="text-center md:text-left">
                        <p class="text-2xl font-extrabold tracking-tight text-neutral-950 dark:text-white">13</p>
                        <p class="mt-1 text-[11px] font-medium text-neutral-500 dark:text-neutral-400">Template 1-Kolom ATS</p>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-2xl font-extrabold tracking-tight text-neutral-950 dark:text-white">Rp 0</p>
                        <p class="mt-1 text-[11px] font-medium text-neutral-500 dark:text-neutral-400">Gratis Tanpa Watermark</p>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-2xl font-extrabold tracking-tight text-neutral-950 dark:text-white">100%</p>
                        <p class="mt-1 text-[11px] font-medium text-neutral-500 dark:text-neutral-400">Tersimpan di Browser</p>
                    </div>
                    <div class="text-center md:text-left">
                        <p class="text-2xl font-extrabold tracking-tight text-neutral-950 dark:text-white">ID / EN</p>
                        <p class="mt-1 text-[11px] font-medium text-neutral-500 dark:text-neutral-400">Dua Bahasa Instan</p>
                    </div>
                </div>
            </section>

            <section id="fitur" class="scroll-mt-20">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-indigo-600 dark:text-indigo-300">Fitur Utama</p>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-neutral-950 sm:text-3xl dark:text-white">Semua yang dibutuhkan untuk CV yang lolos ATS.</h2>
                        <p class="mt-3 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Dirancang ringan, cepat, dan tetap menghormati privasi Anda.</p>
                    </div>

                    <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($features as $feature)
                            <article class="group rounded-2xl border border-neutral-200/90 bg-white p-5 transition-all hover:-translate-y-0.5 hover:border-neutral-300 hover:shadow-lg hover:shadow-neutral-950/5 dark:border-neutral-800 dark:bg-neutral-900/70 dark:hover:border-neutral-700">
                                <span class="flex h-10 w-10 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-700 transition-colors group-hover:border-indigo-200 group-hover:bg-indigo-50 group-hover:text-indigo-600 dark:border-neutral-800 dark:bg-neutral-800 dark:text-neutral-200 dark:group-hover:border-indigo-500/30 dark:group-hover:bg-indigo-500/10 dark:group-hover:text-indigo-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['path'] }}" />
                                    </svg>
                                </span>
                                <h3 class="mt-4 text-sm font-bold text-neutral-950 dark:text-white">{{ $feature['title'] }}</h3>
                                <p class="mt-1.5 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $feature['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="template" class="scroll-mt-20 border-t border-neutral-200/80 bg-neutral-50/70 dark:border-neutral-800/80 dark:bg-neutral-900/40">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-indigo-600 dark:text-indigo-300">Galeri Template</p>
                            <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-neutral-950 sm:text-3xl dark:text-white">Pilih gaya yang paling mewakili Anda.</h2>
                            <p class="mt-3 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Semua template 1 kolom, 100% ATS-friendly, dan bisa langsung dipakai di editor.</p>
                        </div>
                        <a href="{{ route('cv.editor') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-700 underline-offset-4 hover:underline dark:text-neutral-300">
                            Buka semua di editor
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="mt-7 flex flex-wrap gap-2" role="group" aria-label="Filter template">
                        @foreach ($templateFilters as $filter)
                            <button type="button"
                                    class="landing-filter-chip rounded-full border border-neutral-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-300 dark:hover:bg-neutral-800"
                                    data-template-filter="{{ $filter['key'] }}"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                {{ $filter['label'] }}
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($templates as $template)
                            <a href="{{ route('cv.editor', ['template' => $template['id']]) }}"
                               class="landing-template-card group flex items-start gap-3 rounded-2xl border border-neutral-200/90 bg-white p-4 transition-all hover:-translate-y-0.5 hover:border-neutral-300 hover:shadow-lg hover:shadow-neutral-950/5 dark:border-neutral-800 dark:bg-neutral-900/70 dark:hover:border-neutral-700"
                               data-template-card
                               data-group="{{ $template['groupKey'] }}"
                               data-photo="{{ $template['photoFeatured'] ? '1' : '0' }}">
                                <span class="flex h-20 w-16 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 dark:border-neutral-800 dark:bg-neutral-800">
                                    <span class="scale-125">
                                        <x-template-wireframe :id="$template['id']" />
                                    </span>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-bold leading-snug text-neutral-950 dark:text-white">{{ $template['label'] }}</span>
                                    <span class="mt-2 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-[9px] font-bold text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-300">100% ATS</span>
                                        <span class="inline-flex items-center rounded-full bg-neutral-100 px-2 py-0.5 text-[9px] font-semibold text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">{{ $template['badge'] }}</span>
                                    </span>
                                    <span class="mt-3 inline-flex items-center gap-1 text-[10px] font-semibold text-neutral-500 transition-colors group-hover:text-indigo-600 dark:text-neutral-400 dark:group-hover:text-indigo-300">
                                        Pakai template ini <span aria-hidden="true">→</span>
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="cara-kerja" class="scroll-mt-20">
                <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
                    <div class="mx-auto max-w-2xl text-center">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-indigo-600 dark:text-indigo-300">Cara Kerja</p>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-neutral-950 sm:text-3xl dark:text-white">Dari kosong ke CV siap kirim dalam 3 langkah.</h2>
                    </div>

                    <div class="mt-10 grid gap-4 md:grid-cols-3">
                        @foreach ($steps as $step)
                            <article class="relative rounded-2xl border border-neutral-200/90 bg-white p-5 dark:border-neutral-800 dark:bg-neutral-900/70">
                                <span class="font-mono text-[11px] font-bold text-indigo-600 dark:text-indigo-300">{{ $step['number'] }}</span>
                                <h3 class="mt-3 text-sm font-bold text-neutral-950 dark:text-white">{{ $step['title'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $step['description'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section id="privasi" class="scroll-mt-20 px-4 pb-16 sm:px-6 lg:pb-20">
                <div class="mx-auto max-w-6xl overflow-hidden rounded-3xl bg-neutral-950 px-6 py-10 text-white shadow-2xl shadow-neutral-950/20 sm:px-10 lg:px-12 lg:py-12">
                    <div class="grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                        <div>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-emerald-300">Transparansi Privasi</p>
                            <h2 class="mt-3 text-2xl font-extrabold tracking-tight sm:text-3xl">CV Anda tetap milik Anda.</h2>
                            <p class="mt-3 max-w-md text-sm leading-relaxed text-neutral-400">BikinCV tidak meminta login dan tidak menyimpan data CV Anda ke database server. Semua berjalan di browser.</p>
                        </div>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-400/15 text-emerald-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-xs font-semibold text-white">Penyimpanan lokal</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-neutral-400">Draft tersimpan di localStorage browser Anda.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-400/15 text-indigo-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-xs font-semibold text-white">AI bersifat opsional</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-neutral-400">Poles dan terjemah hanya berjalan saat Anda klik.</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-sky-400/15 text-sky-300">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </span>
                                <p class="mt-3 text-xs font-semibold text-white">Kontrol penuh</p>
                                <p class="mt-1 text-[11px] leading-relaxed text-neutral-400">Ekspor atau impor seluruh data lewat backup JSON.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="px-4 pb-16 sm:px-6 lg:pb-20">
                <div class="mx-auto max-w-6xl rounded-3xl border border-neutral-200/90 bg-neutral-50 px-6 py-10 text-center dark:border-neutral-800 dark:bg-neutral-900/60 lg:px-12">
                    <h2 class="text-2xl font-extrabold tracking-tight text-neutral-950 sm:text-3xl dark:text-white">Siap membuat CV yang lolos ATS?</h2>
                    <p class="mx-auto mt-3 max-w-lg text-sm text-neutral-500 dark:text-neutral-400">Gratis, tanpa login, dan bisa langsung diunduh ke PDF A4.</p>
                    <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                        <a href="{{ route('cv.editor') }}"
                           class="inline-flex h-11 w-full items-center justify-center rounded-xl bg-neutral-900 px-5 text-sm font-semibold text-white transition-colors hover:bg-neutral-800 sm:w-auto dark:bg-white dark:text-neutral-950 dark:hover:bg-neutral-200">
                            Buat CV Sekarang — Gratis
                        </a>
                        <a href="{{ route('cv.editor', ['lang' => 'en']) }}"
                           class="inline-flex h-11 w-full items-center justify-center rounded-xl border border-neutral-200 bg-white px-5 text-sm font-semibold text-neutral-700 transition-colors hover:bg-neutral-50 sm:w-auto dark:border-neutral-800 dark:bg-neutral-900 dark:text-neutral-200 dark:hover:bg-neutral-800">
                            Coba Mode English (EN)
                        </a>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-neutral-200/80 dark:border-neutral-800/80">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-4 py-6 text-center sm:flex-row sm:px-6 sm:text-left">
                <p class="text-[11px] text-neutral-500 dark:text-neutral-400">© {{ date('Y') }} BikinCV. Dibuat oleh Anang.</p>
                <div class="flex items-center gap-5 text-[11px] font-medium text-neutral-500 dark:text-neutral-400">
                    <a href="{{ route('cv.editor') }}" class="hover:text-neutral-950 dark:hover:text-white">Editor</a>
                    <a href="#privasi" class="hover:text-neutral-950 dark:hover:text-white">Privasi</a>
                    <a href="#template" class="hover:text-neutral-950 dark:hover:text-white">Template</a>
                    <button type="button" data-open-donation class="cursor-pointer hover:text-neutral-950 dark:hover:text-white">Donasi</button>
                </div>
            </div>
        </footer>

        <x-donation-modal />
    </div>
</x-layouts.app>
