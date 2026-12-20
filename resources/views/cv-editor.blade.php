<x-layouts.app>
    <script>
        window.__BIKINCV_SEED__ = @json($seededCv ?? null);
        window.__BIKINCV_AI_ENABLED__ = @json((bool) ($cvAiEnabled ?? false));
    </script>
    @php
        $styleTemplateGroups = [
            [
                'key' => 'ats',
                'label' => 'Klasik & Korporat (1 Kolom · Foto Opsional)',
                'items' => [
                    ['id' => 'classic', 'label' => 'The Classic Executive', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                    ['id' => 'modern', 'label' => 'Modern Minimalist', 'groupKey' => 'ats', 'photoFeatured' => true, 'badge' => '1 Kolom · Foto'],
                    ['id' => 'tech', 'label' => 'Tech & Engineering', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                    ['id' => 'compact', 'label' => 'Compact One-Pager', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Padat'],
                    ['id' => 'academic', 'label' => 'Academic & Ivy League', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Akademik'],
                    ['id' => 'nordic', 'label' => 'The Nordic Clean', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Minimalis'],
                    ['id' => 'finance', 'label' => 'Finance & Wall Street', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                    ['id' => 'corporate', 'label' => 'Corporate Enterprise', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Korporat'],
                ],
            ],
            [
                'key' => 'modern',
                'label' => 'Modern, 2 Kolom & Kreatif (Foto Opsional)',
                'items' => [
                    ['id' => 'dual', 'label' => 'The Modern Two-Column (Foto)', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => '2 Kolom · Foto'],
                    ['id' => 'swiss', 'label' => 'The Swiss International (Timeline)', 'groupKey' => 'modern', 'photoFeatured' => false, 'badge' => 'Timeline'],
                    ['id' => 'bold', 'label' => 'The Bold Header (Foto & Banner)', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => 'Banner · Foto'],
                    ['id' => 'editorial', 'label' => 'The Editorial / Modern Creative', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => 'Editorial · Foto'],
                ],
            ],
        ];

        $styleFontGroups = [
            [
                'label' => 'Sans-Serif',
                'items' => [
                    ['id' => 'inter', 'label' => 'Inter', 'stack' => 'Inter, sans-serif'],
                    ['id' => 'roboto', 'label' => 'Roboto', 'stack' => 'Roboto, sans-serif'],
                    ['id' => 'jakarta', 'label' => 'Plus Jakarta', 'stack' => 'Plus Jakarta Sans, sans-serif'],
                    ['id' => 'arial', 'label' => 'Arial', 'stack' => 'Arial, Helvetica, sans-serif'],
                ],
            ],
            [
                'label' => 'Serif',
                'items' => [
                    ['id' => 'merriweather', 'label' => 'Merriweather', 'stack' => 'Merriweather, Georgia, serif'],
                    ['id' => 'georgia', 'label' => 'Georgia', 'stack' => 'Georgia, Cambria, serif'],
                    ['id' => 'garamond', 'label' => 'Garamond', 'stack' => 'EB Garamond, Garamond, serif'],
                ],
            ],
        ];

        $styleFontSizes = [
            ['id' => 'doc-size-sm', 'label' => '10pt', 'hint' => 'Padat'],
            ['id' => 'doc-size-base', 'label' => '11pt', 'hint' => 'Standar'],
            ['id' => 'doc-size-lg', 'label' => '12pt', 'hint' => 'Longgar'],
        ];

        $styleDensities = [
            ['id' => 'density-compact', 'label' => 'Padat', 'hint' => 'Rapat'],
            ['id' => 'density-normal', 'label' => 'Normal', 'hint' => 'Seimbang'],
            ['id' => 'density-relaxed', 'label' => 'Lega', 'hint' => 'Longgar'],
        ];

        $styleAccentColors = [
            ['value' => '#111827', 'label' => 'Hitam'],
            ['value' => '#1e3a8a', 'label' => 'Navy'],
            ['value' => '#334155', 'label' => 'Charcoal'],
            ['value' => '#14532d', 'label' => 'Forest'],
        ];
    @endphp
    <div x-data="cvEditor()" class="h-screen h-dvh flex flex-col bg-neutral-100 text-neutral-800 overflow-hidden" @keydown.escape.window="showStylePanel = false">
        
        {{-- ================================================================= --}}
        {{-- TOP NAVIGATION BAR (Edge-to-Edge, Clean, Streamlined App Bar)    --}}
        {{-- ================================================================= --}}
        <header class="no-print sticky top-0 z-40 bg-white border-b border-neutral-200/90 w-full shrink-0">
            <div class="w-full px-2.5 sm:px-4 md:px-6 h-13 flex items-center justify-between gap-1.5 sm:gap-3">
                
                {{-- Left: Brand, Document Title & Autosave Status --}}
                <div class="flex items-center gap-2 shrink-0 sm:min-w-0 sm:gap-2.5">
                    <a href="{{ route('cv.editor') }}" class="flex items-center gap-2 shrink-0" title="BikinCV Editor">
                        <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-neutral-900 text-white shadow-2xs">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold tracking-tight text-neutral-900">Bikin<span class="text-neutral-400 font-normal">CV</span></span>
                    </a>

                    <span class="text-neutral-300 hidden sm:inline">/</span>

                    {{-- Document Title Inline Edit --}}
                    <input type="text" x-model="cvTitle" placeholder="Judul CV..." aria-label="Judul dokumen CV"
                           class="hidden sm:inline-block text-xs font-medium text-neutral-700 hover:text-neutral-900 bg-transparent hover:bg-neutral-100/70 focus:bg-white rounded px-2 py-1 border-none focus:ring-1 focus:ring-neutral-400 max-w-[100px] md:max-w-[150px] xl:max-w-[190px] truncate"
                           title="Klik untuk mengubah judul dokumen">

                    {{-- Autosave Indicator --}}
                    <div class="hidden xl:flex items-center gap-1.5 ml-1 text-[11px] text-neutral-400 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span x-text="saveStatusText"></span>
                    </div>
                </div>

                {{-- Center: Gaya Dokumen Trigger + Responsive Style Panel --}}
                <div class="relative shrink-0" @click.outside="showStylePanel = false">
                    <button type="button" @click="showStylePanel = !showStylePanel"
                            :aria-expanded="showStylePanel"
                            aria-controls="style-panel"
                            aria-label="Pengaturan gaya dokumen"
                            class="inline-flex h-8 items-center gap-1 rounded-lg border border-neutral-200/90 bg-white px-2 text-xs font-semibold text-neutral-700 shadow-2xs transition-colors hover:bg-neutral-50 hover:text-neutral-900 sm:gap-1.5 md:gap-2 md:px-2.5 cursor-pointer">
                        <svg class="h-3.5 w-3.5 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h10m4 0h2M4 17h2m4 0h10M14 5v4M8 15v4" />
                        </svg>
                        <span>Gaya</span>
                        <span class="hidden md:inline">Dokumen</span>
                        <span class="hidden h-5 items-center gap-1.5 border-l border-neutral-200 pl-2 lg:inline-flex">
                            <span class="h-2.5 w-2.5 rounded-full border border-black/10" :style="'background-color: ' + accentColor"></span>
                            <span class="max-w-[105px] truncate text-[10px] font-medium text-neutral-400 xl:max-w-[150px]" x-text="selectedTemplateLabel"></span>
                        </span>
                        <svg class="h-3 w-3 text-neutral-400 transition-transform" :class="showStylePanel ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="showStylePanel" x-cloak x-transition.opacity.duration.150ms
                         class="fixed inset-0 z-40 bg-neutral-950/35 backdrop-blur-[2px] sm:hidden"
                         @click="showStylePanel = false"></div>

                    <div id="style-panel" x-show="showStylePanel" x-cloak x-transition.opacity.duration.150ms
                         class="fixed inset-x-0 bottom-0 z-50 flex max-h-[88vh] flex-col overflow-hidden rounded-t-2xl border border-neutral-200 bg-white shadow-2xl shadow-neutral-950/15 sm:absolute sm:bottom-auto sm:left-1/2 sm:right-auto sm:top-full sm:mt-3 sm:max-h-[min(78vh,640px)] sm:w-[540px] sm:-translate-x-1/2 sm:rounded-xl lg:w-[590px]">
                        <div class="flex items-center justify-between gap-3 border-b border-neutral-100 bg-white/95 px-5 py-3.5 backdrop-blur-xs">
                            <div class="min-w-0">
                                <p class="text-xs font-semibold text-neutral-900">Gaya Dokumen</p>
                                <p class="mt-0.5 text-[11px] text-neutral-400">Pilih template, tipografi, dan warna aksen CV.</p>
                            </div>
                            <button type="button" @click="showStylePanel = false"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer"
                                    aria-label="Tutup pengaturan gaya">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <div class="border-b border-neutral-100 bg-neutral-50/70 px-5 py-2">
                            <div class="grid grid-cols-3 gap-1 rounded-lg bg-neutral-200/70 p-0.5">
                                <button type="button" @click="stylePanelTab = 'template'"
                                        :aria-pressed="stylePanelTab === 'template'"
                                        :class="stylePanelTab === 'template' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                                        class="rounded-md py-1.5 text-[11px] transition-all cursor-pointer">
                                    Template
                                </button>
                                <button type="button" @click="stylePanelTab = 'typography'"
                                        :aria-pressed="stylePanelTab === 'typography'"
                                        :class="stylePanelTab === 'typography' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                                        class="rounded-md py-1.5 text-[11px] transition-all cursor-pointer">
                                    Tipografi &amp; Warna
                                </button>
                                <button type="button" @click="stylePanelTab = 'layout'"
                                        :aria-pressed="stylePanelTab === 'layout'"
                                        :class="stylePanelTab === 'layout' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                                        class="rounded-md py-1.5 text-[11px] transition-all cursor-pointer">
                                    Spasi &amp; Urutan
                                </button>
                            </div>
                        </div>

                        <div class="custom-scrollbar flex-1 space-y-5 overflow-y-auto px-5 py-4 sm:py-5">
                            <section x-show="stylePanelTab === 'template'">
                                <div class="mb-2.5 flex items-center justify-between gap-3">
                                    <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Template</h4>
                                    <span class="truncate text-[10px] font-medium text-neutral-500" x-text="selectedTemplateLabel"></span>
                                </div>
                                <div class="mb-3 flex flex-wrap gap-1.5">
                                    <button type="button" @click="templateFilter = 'all'"
                                            :aria-pressed="templateFilter === 'all'"
                                            :class="templateFilter === 'all' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'"
                                            class="rounded-full border px-2.5 py-1 text-[10px] font-medium transition-colors cursor-pointer">
                                        Semua (12)
                                    </button>
                                    <button type="button" @click="templateFilter = 'ats'"
                                            :aria-pressed="templateFilter === 'ats'"
                                            :class="templateFilter === 'ats' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'"
                                            class="rounded-full border px-2.5 py-1 text-[10px] font-medium transition-colors cursor-pointer">
                                        1 Kolom ATS (8)
                                    </button>
                                    <button type="button" @click="templateFilter = 'modern'"
                                            :aria-pressed="templateFilter === 'modern'"
                                            :class="templateFilter === 'modern' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'"
                                            class="rounded-full border px-2.5 py-1 text-[10px] font-medium transition-colors cursor-pointer">
                                        Modern &amp; Kreatif (4)
                                    </button>
                                    <button type="button" @click="templateFilter = 'photo'"
                                            :aria-pressed="templateFilter === 'photo'"
                                            :class="templateFilter === 'photo' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'"
                                            class="rounded-full border px-2.5 py-1 text-[10px] font-medium transition-colors cursor-pointer">
                                        Unggulan Foto (4)
                                    </button>
                                </div>
                                <div class="space-y-3">
                                    @foreach ($styleTemplateGroups as $group)
                                        <div x-show="templateFilter === 'all' || templateFilter === '{{ $group['key'] }}' || templateFilter === 'photo'">
                                            <div class="mb-1.5 flex items-center gap-1.5 text-[10px] font-medium text-neutral-500">
                                                <span class="h-1.5 w-1.5 rounded-full bg-neutral-300"></span>
                                                <span>{{ $group['label'] }}</span>
                                            </div>
                                            <div class="grid grid-cols-2 gap-2">
                                                @foreach ($group['items'] as $template)
                                                    <button type="button" @click="selectedTemplate = '{{ $template['id'] }}'"
                                                            x-show="templateFilter === 'all' || templateFilter === '{{ $template['groupKey'] }}' || (templateFilter === 'photo' && {{ $template['photoFeatured'] ? 'true' : 'false' }})"
                                                            :aria-pressed="selectedTemplate === '{{ $template['id'] }}'"
                                                            :class="selectedTemplate === '{{ $template['id'] }}' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70 hover:text-neutral-900'"
                                                            class="flex min-h-[60px] items-center gap-2.5 rounded-lg border p-2 text-left text-[11px] font-medium leading-snug transition-all cursor-pointer">
                                                        <x-template-wireframe :id="$template['id']" />
                                                        <span class="min-w-0 flex-1">
                                                            <span class="block">{!! $template['label'] !!}</span>
                                                            <span class="mt-1 inline-flex items-center rounded bg-neutral-100 px-1.5 py-0.5 text-[9px] font-medium text-neutral-500">{{ $template['badge'] }}</span>
                                                        </span>
                                                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-colors"
                                                              :class="selectedTemplate === '{{ $template['id'] }}' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-transparent'">
                                                            <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        </span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            <section x-show="stylePanelTab === 'typography'" x-cloak>
                                <div class="mb-2.5 flex items-center justify-between gap-3">
                                    <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Font</h4>
                                    <span class="text-[10px] font-medium text-neutral-500" x-text="selectedFontLabel"></span>
                                </div>
                                <div class="space-y-3">
                                    @foreach ($styleFontGroups as $fontGroup)
                                        <div>
                                            <div class="mb-1.5 text-[10px] font-medium text-neutral-500">{{ $fontGroup['label'] }}</div>
                                            <div class="grid grid-cols-2 gap-1.5 sm:grid-cols-4">
                                                @foreach ($fontGroup['items'] as $font)
                                                    <button type="button" @click="selectedFont = '{{ $font['id'] }}'"
                                                            :aria-pressed="selectedFont === '{{ $font['id'] }}'"
                                                            :class="selectedFont === '{{ $font['id'] }}' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70 hover:text-neutral-900'"
                                                            class="flex items-center justify-between gap-1.5 rounded-lg border px-2.5 py-2 text-left text-[11px] font-medium transition-all cursor-pointer">
                                                        <span class="truncate" style="font-family: {{ $font['stack'] }}">{{ $font['label'] }}</span>
                                                        <span class="h-1.5 w-1.5 shrink-0 rounded-full" :class="selectedFont === '{{ $font['id'] }}' ? 'bg-neutral-900' : 'bg-transparent'"></span>
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>

                            <div x-show="stylePanelTab === 'typography'" x-cloak class="grid gap-4 border-t border-neutral-100 pt-4 sm:grid-cols-2">
                                <section>
                                    <div class="mb-2.5 flex items-center justify-between gap-3">
                                        <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Ukuran Teks</h4>
                                        <span class="text-[10px] font-medium text-neutral-500" x-text="selectedFontSizeLabel"></span>
                                    </div>
                                    <div class="grid grid-cols-3 gap-1.5">
                                        @foreach ($styleFontSizes as $size)
                                            <button type="button" @click="docFontSize = '{{ $size['id'] }}'"
                                                    :aria-pressed="docFontSize === '{{ $size['id'] }}'"
                                                    :class="docFontSize === '{{ $size['id'] }}' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70 hover:text-neutral-900'"
                                                    class="flex flex-col items-center gap-0.5 rounded-lg border px-2 py-2 transition-all cursor-pointer">
                                                <span class="text-[11px] font-semibold">{{ $size['label'] }}</span>
                                                <span class="text-[9px] text-neutral-400">{{ $size['hint'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </section>

                                <section>
                                    <div class="mb-2.5 flex items-center justify-between gap-3">
                                        <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Warna Aksen</h4>
                                        <span class="text-[10px] font-medium text-neutral-500" x-text="selectedAccentLabel"></span>
                                    </div>
                                    <div class="grid grid-cols-2 gap-1.5">
                                        @foreach ($styleAccentColors as $color)
                                            <button type="button" @click="accentColor = '{{ $color['value'] }}'"
                                                    :aria-pressed="accentColor === '{{ $color['value'] }}'"
                                                    :class="accentColor === '{{ $color['value'] }}' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70 hover:text-neutral-900'"
                                                    class="flex items-center gap-2 rounded-lg border px-2.5 py-2 text-left transition-all cursor-pointer">
                                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-black/10 shadow-2xs" style="background-color: {{ $color['value'] }}">
                                                    <svg x-show="accentColor === '{{ $color['value'] }}'" class="h-3 w-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </span>
                                                <span class="text-[11px] font-medium">{{ $color['label'] }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                </section>
                            </div>

                        <div x-show="stylePanelTab === 'layout'" x-cloak class="space-y-4">
                            <section>
                                <div class="mb-2.5 flex items-center justify-between gap-3">
                                    <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Kerapatan Spasi</h4>
                                    <span class="text-[10px] font-medium text-neutral-500" x-text="selectedDensityLabel"></span>
                                </div>
                                <div class="grid grid-cols-3 gap-1.5">
                                    @foreach ($styleDensities as $density)
                                        <button type="button" @click="docDensity = '{{ $density['id'] }}'"
                                                :aria-pressed="docDensity === '{{ $density['id'] }}'"
                                                :class="docDensity === '{{ $density['id'] }}' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70 hover:text-neutral-900'"
                                                class="flex flex-col items-center gap-0.5 rounded-lg border px-2 py-2 transition-all cursor-pointer">
                                            <span class="text-[11px] font-semibold">{{ $density['label'] }}</span>
                                            <span class="text-[9px] text-neutral-400">{{ $density['hint'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </section>

                            <section class="border-t border-neutral-100 pt-4">
                                <div class="flex w-full items-center justify-between gap-3 text-left">
                                    <div>
                                        <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Urutan Seksi CV</h4>
                                        <p class="mt-0.5 text-[10px] text-neutral-500"
                                           x-text="isCustomSectionOrder ? 'Urutan kustom aktif' : 'Mengikuti urutan bawaan template'"></p>
                                    </div>
                                </div>

                                <div class="mt-3 space-y-2.5">
                                    <div class="flex flex-wrap gap-1.5">
                                        <button type="button" @click="applySectionPreset('template')"
                                                :class="!isCustomSectionOrder ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50'"
                                                class="rounded-md border px-2 py-1 text-[10px] font-medium transition-colors cursor-pointer">Bawaan Template</button>
                                        <button type="button" @click="applySectionPreset('standard')"
                                                class="rounded-md border border-neutral-200 bg-white px-2 py-1 text-[10px] font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 transition-colors cursor-pointer">Standar</button>
                                        <button type="button" @click="applySectionPreset('freshgrad')"
                                                class="rounded-md border border-neutral-200 bg-white px-2 py-1 text-[10px] font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 transition-colors cursor-pointer">Fresh Grad</button>
                                        <button type="button" @click="applySectionPreset('tech')"
                                                class="rounded-md border border-neutral-200 bg-white px-2 py-1 text-[10px] font-medium text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 transition-colors cursor-pointer">Tech / Dev</button>
                                    </div>

                                    <div class="divide-y divide-neutral-100 overflow-hidden rounded-lg border border-neutral-200 bg-white">
                                        <template x-for="(secKey, sIdx) in effectiveSectionOrder" :key="secKey">
                                            <div class="flex items-center justify-between gap-2 px-2.5 py-1.5 text-[11px]">
                                                <div class="flex min-w-0 items-center gap-2">
                                                    <span class="w-4 font-mono text-[9px] text-neutral-400" x-text="(sIdx + 1) + '.'"></span>
                                                    <span class="truncate font-medium text-neutral-700" x-text="sectionLabel(secKey)"></span>
                                                </div>
                                                <div class="flex shrink-0 items-center gap-0.5 rounded border border-neutral-200/80 bg-neutral-50 p-0.5 text-[10px] text-neutral-500">
                                                    <button type="button" @click="moveCvSection(sIdx, -1)" :disabled="sIdx === 0"
                                                            class="inline-flex h-5 w-5 items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-25 cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveCvSection(sIdx, 1)" :disabled="sIdx === effectiveSectionOrder.length - 1"
                                                            class="inline-flex h-5 w-5 items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-25 cursor-pointer" title="Turun">↓</button>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </section>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-neutral-100 bg-neutral-50/80 px-5 py-3">
                            <div class="flex min-w-0 items-center gap-2 text-[10px] text-neutral-400">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-500"></span>
                                <span class="truncate">Perubahan tersimpan otomatis</span>
                            </div>
                            <button type="button" @click="showStylePanel = false"
                                    class="h-8 shrink-0 rounded-lg bg-neutral-900 px-3.5 text-[11px] font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer">
                                Selesai
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Right: Actions (Drafts, Demo, ATS Score, Print CTA) --}}
                <div class="flex shrink-0 items-center gap-1 sm:gap-2">
                    {{-- Multi-Draft Manager Button --}}
                    <button type="button" @click="openDraftsModal()"
                            class="inline-flex h-8 w-8 items-center justify-center gap-1 rounded-lg border border-transparent bg-transparent text-xs font-medium text-neutral-600 transition-all hover:border-neutral-200/80 hover:bg-neutral-100/80 hover:text-neutral-900 active:scale-[0.98] sm:w-auto sm:px-2 md:px-2.5 cursor-pointer"
                            title="Kelola beberapa draft CV di browser" aria-label="Kelola Draft CV">
                        <svg class="h-3.5 w-3.5 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                        </svg>
                        <span class="hidden sm:inline">Draft</span>
                        <span x-show="drafts.length > 1" x-cloak
                              class="hidden rounded bg-neutral-100 px-1 py-0.5 font-mono text-[9px] font-semibold leading-none text-neutral-600 sm:inline"
                              x-text="drafts.length"></span>
                    </button>

                    {{-- Load Demo Data Dropdown (1 Lembar vs Multi-Page 3+ Lembar) --}}
                    <div class="relative" x-data="{ openDemoMenu: false }" @click.outside="openDemoMenu = false">
                        <button type="button" @click="openDemoMenu = !openDemoMenu"
                                class="inline-flex h-8 px-2 md:px-2.5 items-center gap-1 md:gap-1.5 text-xs font-medium text-neutral-600 hover:text-neutral-900 bg-transparent hover:bg-neutral-100/80 border border-transparent hover:border-neutral-200/80 rounded-lg transition-all active:scale-[0.98] cursor-pointer"
                                title="Pilih contoh data CV untuk pengujian template" aria-label="Pilih contoh data CV">
                            <span>Demo</span>
                            <svg class="w-3 h-3 text-neutral-400 transition-transform" :class="openDemoMenu ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openDemoMenu" x-cloak x-transition.opacity.duration.150ms
                             class="absolute right-0 z-50 mt-2 w-72 max-w-[calc(100vw-1.5rem)] rounded-xl border border-neutral-200 bg-white p-1.5 shadow-xl shadow-neutral-950/10">
                            <p class="px-2.5 pb-1.5 pt-1 text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Contoh Data CV</p>
                            <button type="button" @click="loadDemoData('default'); openDemoMenu = false"
                                    class="flex w-full items-start gap-2.5 rounded-lg px-2.5 py-2 text-left transition-colors hover:bg-neutral-50 cursor-pointer">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-200 bg-neutral-50 text-[10px] font-semibold text-neutral-500">1P</span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-neutral-800">Demo Standar (1 Lembar)</span>
                                        <span class="rounded-md bg-neutral-100 px-1.5 py-0.5 font-mono text-[9px] font-medium text-neutral-500">1 Lembar</span>
                                    </span>
                                    <span class="mt-0.5 block text-[10px] leading-relaxed text-neutral-500">Pengalaman 2 posisi dengan format ringkas ATS.</span>
                                </span>
                            </button>
                            <button type="button" @click="loadDemoData('multipage'); openDemoMenu = false"
                                    class="flex w-full items-start gap-2.5 rounded-lg px-2.5 py-2 text-left transition-colors hover:bg-neutral-50 cursor-pointer">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-200 bg-neutral-50 text-[10px] font-semibold text-neutral-500">3P</span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-neutral-800">Demo Multi-Page (3+ Lembar)</span>
                                        <span class="rounded-md bg-neutral-100 px-1.5 py-0.5 font-mono text-[9px] font-medium text-neutral-500">3-4 Lembar</span>
                                    </span>
                                    <span class="mt-0.5 block text-[10px] leading-relaxed text-neutral-500">6 posisi kerja, S1 &amp; S2, 4 proyek, sertifikasi dan pelatihan.</span>
                                </span>
                            </button>
                            <button type="button" @click="loadDemoData('english'); openDemoMenu = false"
                                    class="flex w-full items-start gap-2.5 rounded-lg px-2.5 py-2 text-left transition-colors hover:bg-neutral-50 cursor-pointer">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-200 bg-neutral-50 text-[10px] font-semibold text-neutral-500">EN</span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-neutral-800">Demo English ATS</span>
                                        <span class="rounded-md bg-neutral-100 px-1.5 py-0.5 font-mono text-[9px] font-medium text-neutral-500">Global</span>
                                    </span>
                                    <span class="mt-0.5 block text-[10px] leading-relaxed text-neutral-500">Resume Bahasa Inggris dengan action verbs berbobot.</span>
                                </span>
                            </button>
                        </div>
                    </div>

                    {{-- ATS Score Button (Minimalist Pill) --}}
                    <button type="button" @click="showAtsAuditModal = true"
                            class="h-8 inline-flex items-center gap-1.5 px-2 sm:px-2.5 rounded-md border border-neutral-200/90 hover:border-neutral-300 bg-white text-xs font-medium text-neutral-700 hover:bg-neutral-50 transition-colors cursor-pointer"
                            title="Buka laporan audit skor ATS">
                        <span class="w-1.5 h-1.5 rounded-full" :class="atsScore >= 80 ? 'bg-emerald-500' : (atsScore >= 50 ? 'bg-amber-500' : 'bg-rose-500')"></span>
                        <span><span class="hidden sm:inline">ATS </span><strong class="text-neutral-900 font-semibold" x-text="atsScore + '%'"></strong></span>
                    </button>

                    {{-- Primary CTA: Unduh PDF (Desktop/Tablet; Mobile uses sticky bottom Cetak button) --}}
                    <button type="button" @click="triggerDownloadPdf()"
                            class="hidden sm:inline-flex h-8 px-2.5 sm:px-3.5 items-center gap-1.5 text-xs font-semibold text-white bg-neutral-900 hover:bg-neutral-800 rounded-lg transition-all active:scale-[0.98] cursor-pointer shadow-xs"
                            title="Unduh / Cetak PDF (Ctrl+P)">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v11m0 0l-4-4m4 4l4-4M5 19h14" />
                        </svg>
                        <span>Unduh PDF</span>
                    </button>
                </div>
            </div>
        </header>

        {{-- ================================================================= --}}
        {{-- MAIN SPLIT SCREEN (Sidebar Ramping di Kiri, A4 Canvas di Kanan)  --}}
        {{-- ================================================================= --}}
        <main class="flex-1 flex overflow-hidden min-h-0">
            
            {{-- ----------------------------------------------------------------- --}}
            {{-- PANEL KIRI: Sidebar Ramping & Rapih (Fixed Width 380-410px)       --}}
            {{-- ----------------------------------------------------------------- --}}
            <aside class="cv-sidebar no-print print:hidden w-full shrink-0 bg-white border-r border-neutral-200 overflow-y-auto custom-scrollbar flex flex-col h-full overscroll-contain"
                   :style="sidebarWidth ? ('--cv-sidebar-w: ' + sidebarWidth + 'px') : ''"
                   :class="isFocusPreview ? 'hidden' : (mobileTab === 'form' ? 'block' : 'hidden lg:flex')"
                   @input.debounce.100ms="checkPageOverflow()"
                   @change="checkPageOverflow()">
                
                {{-- Sidebar Header: Compact Quick Tools & Progress --}}
                <div class="sticky top-0 z-10 px-4 py-2.5 border-b border-neutral-200/80 bg-white/95 backdrop-blur-xs flex items-center justify-between gap-3 shrink-0">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-baseline justify-between gap-2">
                            <span class="text-[10px] uppercase tracking-wider font-semibold text-neutral-600">Formulir CV</span>
                            <span class="text-[10px] font-mono text-neutral-500 shrink-0" x-text="sidebarFilledCount + '/' + sidebarTotalCount + ' bagian'"></span>
                        </div>
                        <div class="mt-1.5 h-1 w-full rounded-full bg-neutral-100 overflow-hidden">
                            <div class="h-full rounded-full bg-neutral-900 transition-all duration-300"
                                 :style="'width: ' + sidebarProgressPercent + '%'"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-0.5 p-0.5 rounded-lg border border-neutral-200/90 bg-neutral-50/80 shrink-0">
                        <label class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-medium text-neutral-600 hover:text-neutral-900 hover:bg-white hover:shadow-2xs cursor-pointer transition-all"
                               title="Impor file .json" aria-label="Impor file JSON">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v12m0 0l-4-4m4 4l4-4M4 19h16" />
                            </svg>
                            <span class="hidden sm:inline">Impor</span>
                            <input type="file" accept=".json" @change="importJson($event)" class="hidden">
                        </label>
                        <button type="button" @click="exportJson()"
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-medium text-neutral-600 hover:text-neutral-900 hover:bg-white hover:shadow-2xs cursor-pointer transition-all"
                                title="Unduh backup .json" aria-label="Ekspor backup JSON">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21V9m0 0l-4 4m4-4l4 4M4 5h16" />
                            </svg>
                            <span class="hidden sm:inline">Ekspor</span>
                        </button>
                        <button type="button" @click="resetForm()"
                                class="inline-flex items-center gap-1 px-2 py-1 rounded-md text-[10px] font-medium text-neutral-500 hover:text-rose-600 hover:bg-white hover:shadow-2xs cursor-pointer transition-all"
                                title="Kosongkan formulir" aria-label="Kosongkan formulir">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v6h6M20 20v-6h-6M5.6 9a7 7 0 0111.8-2.6L20 9M18.4 15a7 7 0 01-11.8 2.6L4 15" />
                            </svg>
                            <span class="hidden sm:inline">Reset</span>
                        </button>
                    </div>
                </div>

                {{-- Mobile Document Title Input --}}
                <div class="px-3.5 pt-3 sm:hidden shrink-0">
                    <label for="mobile-cv-title" class="block text-[10px] uppercase tracking-wider font-semibold text-neutral-500 mb-1">Judul Dokumen</label>
                    <input id="mobile-cv-title" type="text" x-model="cvTitle" placeholder="Judul CV..." aria-label="Judul CV"
                           class="w-full min-h-[36px] text-xs font-medium text-neutral-800 rounded-lg border border-neutral-200/90 bg-white px-2.5 py-1.5 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 placeholder:text-neutral-400 transition-colors">
                </div>

                {{-- Compact Studio AI & Bahasa Drawer (Collapsible) --}}
                <div class="px-3.5 pt-2.5 shrink-0">
                    <div class="overflow-hidden rounded-xl border border-neutral-200/90 bg-neutral-50/70 shadow-2xs">
                        <button type="button" @click="showSidebarTools = !showSidebarTools"
                                :aria-expanded="showSidebarTools || isTranslating"
                                class="flex w-full items-center justify-between gap-2 px-3 py-2 text-left transition-colors hover:bg-neutral-100/80 cursor-pointer">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-1.5 w-1.5 shrink-0 rounded-full"
                                      :class="!cvAiEnabled ? 'bg-neutral-300' : (refine.quota && !refine.quota.available ? 'bg-amber-500' : 'bg-emerald-500')"></span>
                                <span class="truncate text-[11px] font-semibold text-neutral-800">Alat AI &amp; Bahasa</span>
                                <span class="rounded bg-neutral-200/80 px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase leading-none text-neutral-600"
                                      x-text="docLanguage === 'en' ? 'EN' : 'ID'"></span>
                                <span x-show="isTranslating" x-cloak
                                      class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-1.5 py-0.5 text-[9px] font-medium text-blue-700">
                                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600 animate-ping"></span>
                                    <span>Menerjemahkan...</span>
                                </span>
                            </span>
                            <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-200"
                                 :class="(showSidebarTools || isTranslating) ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="showSidebarTools || isTranslating" x-collapse class="border-t border-neutral-200/70">
                            <div class="grid grid-cols-2 gap-0.5 border-b border-neutral-200/70 bg-neutral-100/80 p-1">
                                <button type="button" @click="sidebarToolTab = 'refine'"
                                        :aria-pressed="sidebarToolTab === 'refine'"
                                        :class="sidebarToolTab === 'refine' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-800'"
                                        class="inline-flex h-6 items-center justify-center gap-1.5 rounded-lg text-[10px] transition-all cursor-pointer">
                                    <span class="h-1.5 w-1.5 rounded-full shrink-0"
                                          :class="!cvAiEnabled ? 'bg-neutral-300' : (refine.quota && !refine.quota.available ? 'bg-amber-500' : 'bg-emerald-500')"></span>
                                    <span>Koreksi Teks</span>
                                </button>
                                <button type="button" @click="sidebarToolTab = 'translate'"
                                        :aria-pressed="sidebarToolTab === 'translate'"
                                        :class="sidebarToolTab === 'translate' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-800'"
                                        class="inline-flex h-6 items-center justify-center gap-1.5 rounded-lg text-[10px] transition-all cursor-pointer">
                                    <span>Bahasa Dokumen</span>
                                    <span class="rounded bg-neutral-200/80 px-1 py-0.5 font-mono text-[8px] font-bold uppercase leading-none text-neutral-600"
                                          x-text="docLanguage === 'en' ? 'EN' : 'ID'"></span>
                                </button>
                            </div>

                        <div x-show="sidebarToolTab === 'refine'" class="p-2.5">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="truncate text-[10px] font-medium text-neutral-500"
                                      x-text="refineQuotaSummaryText()"></span>
                            </div>
                            <div class="grid grid-cols-2 gap-1.5">
                                <button type="button" @click="openLocalRefine('all')"
                                        :disabled="refine.loading || !hasRefinableCvText()"
                                        class="inline-flex h-7 items-center justify-center gap-1 rounded-md border border-neutral-200/90 bg-white px-2 text-[10px] font-semibold text-neutral-700 shadow-2xs transition-all hover:bg-neutral-100 hover:text-neutral-900 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                        title="Rapikan typo seluruh CV dengan Hunspell lokal tanpa kuota AI">
                                    <svg class="h-3 w-3 shrink-0 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="truncate">Rapikan Semua</span>
                                </button>
                                <button type="button" @click="openAiRefine('all')"
                                        :disabled="!cvAiEnabled || refine.loading || !hasRefinableCvText() || (refine.quota && !refine.quota.available)"
                                        class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-neutral-900 px-2 text-[10px] font-semibold text-white shadow-2xs transition-all hover:bg-neutral-800 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                        :title="cvAiEnabled ? 'Koreksi ringkasan, pengalaman, proyek, dan pelatihan dalam 1 permintaan review' : 'Koreksi AI belum dikonfigurasi'">
                                    <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                    </svg>
                                    <span class="truncate">Poles Seluruh CV</span>
                                </button>
                            </div>
                        </div>

                        <div x-show="sidebarToolTab === 'translate'" x-cloak class="p-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-2 h-2 rounded-full shrink-0" :class="docLanguage === 'en' ? 'bg-blue-600' : 'bg-emerald-600'"></span>
                                    <span class="text-[11px] font-semibold text-neutral-800 truncate"
                                          x-text="docLanguage === 'en' ? 'English (ATS)' : 'Bahasa Indonesia'"></span>
                                </div>

                                <div class="flex flex-wrap items-center justify-end gap-1.5 shrink-0 ml-auto">
                                    <template x-if="(hasIndonesianBackup || docLanguage === 'en') && !isTranslating">
                                        <button type="button" @click="restoreOriginalIndonesian()"
                                                class="inline-flex h-7 items-center gap-1 px-2 bg-white hover:bg-neutral-100 text-neutral-700 border border-neutral-300 rounded-md text-[10px] font-semibold transition-all active:scale-[0.98] cursor-pointer shadow-2xs"
                                                title="Kembalikan seluruh isi CV ke Bahasa Indonesia">
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14L4 9l5-5M4 9h10a6 6 0 016 6v1" />
                                            </svg>
                                            <span>Balik ke ID</span>
                                        </button>
                                    </template>

                                    <button type="button" @click="translateAllToEnglish()" :disabled="isTranslating"
                                            class="inline-flex h-7 items-center gap-1.5 px-2.5 rounded-md text-[10px] font-semibold transition-all active:scale-[0.98] cursor-pointer shadow-2xs disabled:opacity-50"
                                            :class="docLanguage === 'en' ? 'bg-white hover:bg-neutral-100 text-neutral-700 border border-neutral-300/80' : 'bg-neutral-900 hover:bg-neutral-800 text-white'"
                                            title="Terjemahkan seluruh formulir ke Bahasa Inggris standar ATS menggunakan Google Gemini AI">
                                        <template x-if="!isTranslating">
                                            <span class="flex items-center gap-1.5">
                                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                                </svg>
                                                <span x-text="docLanguage === 'en' ? 'Re-Translate' : 'Auto EN (AI)'"></span>
                                            </span>
                                        </template>
                                        <template x-if="isTranslating">
                                            <span class="flex items-center gap-1.5">
                                                <svg class="animate-spin w-3 h-3 text-current" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                                </svg>
                                                <span>Proses...</span>
                                            </span>
                                        </template>
                                    </button>
                                </div>
                            </div>

                            <div x-show="isTranslating" x-cloak class="mt-2 pt-2 border-t border-neutral-200/70 flex items-center justify-between text-[10px] text-blue-700 font-medium">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-ping shrink-0"></span>
                                    <span class="truncate" x-text="translationProgressText"></span>
                                </div>
                                <span class="text-[9px] text-neutral-400 font-mono shrink-0">Gemini AI</span>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                {{-- Accordion Sections (Ramping & Rapih, Scrollable dengan Bottom Space) --}}
                <div class="divide-y divide-neutral-100 flex-1 pb-24 pt-2">
                    
                    {{-- 1. SECTION: DATA DIRI & KONTAK --}}
                    <div data-sidebar-section="personal">
                        <button type="button" @click="activeSection = (activeSection === 'personal' ? '' : 'personal')"
                                :aria-expanded="activeSection === 'personal'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'personal' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'personal' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">01</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'personal' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Informasi Pribadi</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('personal') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'personal' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'personal'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                {{-- Foto Profil --}}
                                <div x-show="supportsPhoto" x-cloak
                                     class="bg-white rounded-lg border border-neutral-200/90 p-3 shadow-2xs">
                                    <div class="flex items-center gap-3">
                                        <div class="shrink-0 overflow-hidden bg-neutral-100 border border-neutral-200 flex items-center justify-center rounded-full"
                                             style="width: 48px; height: 48px;">
                                            <template x-if="cv.personal.photo">
                                                <img :src="cv.personal.photo" alt="Foto Profil" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!cv.personal.photo">
                                                <svg class="w-5 h-5 text-neutral-300" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                                </svg>
                                            </template>
                                        </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="text-xs font-semibold text-neutral-800">Foto Profil (Opsional)</span>
                                            <template x-if="cv.personal.photo">
                                                <button type="button" @click="removePhoto()" class="text-[10px] text-rose-600 hover:text-rose-800 font-medium cursor-pointer">
                                                    Hapus Foto
                                                </button>
                                            </template>
                                        </div>
                                        <label class="inline-flex items-center gap-1.5 px-2.5 py-1.5 bg-neutral-50 hover:bg-neutral-100 border border-neutral-200/90 rounded-lg text-[11px] font-medium text-neutral-700 cursor-pointer transition-colors shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-neutral-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2z" />
                                            </svg>
                                            <span x-text="cv.personal.photo ? 'Ganti Foto' : 'Pilih Foto'"></span>
                                            <input type="file" accept="image/png, image/jpeg, image/webp" @change="handlePhotoUpload($event)" class="hidden">
                                        </label>
                                        <p class="text-[10px] text-neutral-400 mt-1">Rekomendasi rasio 1:1, JPG/PNG maks 3MB</p>
                                    </div>
                                </div>

                                {{-- Pengaturan Foto (Collapsible, muncul setelah ada foto) --}}
                                <template x-if="cv.personal.photo">
                                    <details class="mt-3 pt-3 border-t border-neutral-100" x-cloak x-data="{ openPhotoSettings: true }" @toggle="openPhotoSettings = $event.target.open" open>
                                        <summary class="cursor-pointer flex items-center gap-2 text-xs font-medium text-neutral-700 select-none list-none [&::-webkit-details-marker]:hidden">
                                            <svg class="w-4 h-4 text-neutral-400 shrink-0 transition-transform duration-200" :class="openPhotoSettings ? 'rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                            <span>Pengaturan Foto</span>
                                        </summary>
                                        <div class="mt-3 space-y-3">
                                            {{-- Bentuk Foto --}}
                                            <div>
                                                <label class="block text-[11px] font-semibold text-neutral-600 mb-1.5">Bentuk Foto</label>
                                                <div class="grid grid-cols-3 gap-1.5">
                                                    <button type="button" @click="cv.personal.photoShape = 'circle'"
                                                            title="Lingkaran"
                                                            :aria-pressed="cv.personal.photoShape === 'circle'"
                                                            :class="cv.personal.photoShape === 'circle' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70'"
                                                            class="flex items-center justify-center gap-1.5 rounded-lg border px-2 py-1.5 text-[11px] font-medium transition-all cursor-pointer">
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-full border border-current/40 bg-current/10"></span>
                                                        <span>Bulat</span>
                                                    </button>
                                                    <button type="button" @click="cv.personal.photoShape = 'rounded'"
                                                            title="Kotak Tumpul"
                                                            :aria-pressed="cv.personal.photoShape === 'rounded'"
                                                            :class="cv.personal.photoShape === 'rounded' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70'"
                                                            class="flex items-center justify-center gap-1.5 rounded-lg border px-2 py-1.5 text-[11px] font-medium transition-all cursor-pointer">
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-[4px] border border-current/40 bg-current/10"></span>
                                                        <span>Tumpul</span>
                                                    </button>
                                                    <button type="button" @click="cv.personal.photoShape = 'square'"
                                                            title="Kotak"
                                                            :aria-pressed="cv.personal.photoShape === 'square'"
                                                            :class="cv.personal.photoShape === 'square' ? 'border-neutral-900 bg-neutral-50 text-neutral-900 shadow-2xs' : 'border-neutral-200 bg-white text-neutral-600 hover:border-neutral-300 hover:bg-neutral-50/70'"
                                                            class="flex items-center justify-center gap-1.5 rounded-lg border px-2 py-1.5 text-[11px] font-medium transition-all cursor-pointer">
                                                        <span class="h-3.5 w-3.5 shrink-0 rounded-none border border-current/40 bg-current/10"></span>
                                                        <span>Kotak</span>
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- Ukuran Foto (px) --}}
                                            <div>
                                                <div class="flex items-center justify-between mb-1.5">
                                                    <label class="block text-[11px] font-semibold text-neutral-600">Ukuran Foto</label>
                                                    <span class="text-[10px] font-mono font-semibold text-neutral-700" x-text="getEffectivePhotoSize() + 'px'"></span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[10px] text-neutral-400 shrink-0">48px</span>
                                                    <input type="range" min="48" max="160" step="4"
                                                           x-model.number="cv.personal.photoSize"
                                                           @input="cv.personal.photoSize = clampPhotoSize(cv.personal.photoSize)"
                                                           class="flex-1 h-1.5 bg-neutral-200 rounded-lg appearance-none cursor-pointer accent-neutral-900">
                                                    <span class="text-[10px] text-neutral-400 shrink-0">160px</span>
                                                </div>
                                            </div>
                                        </div>
                                    </details>
                                </template>
                                        </div>

                                {{-- Identitas --}}
                                <div class="p-3 bg-white border border-neutral-200/90 rounded-lg space-y-2.5 shadow-2xs">
                                    <span class="block uppercase tracking-wider text-[10px] font-semibold text-neutral-400">Identitas</span>
                                    <div class="space-y-2.5">
                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Nama Lengkap</label>
                                            <input type="text" x-model="cv.personal.fullName" placeholder="misal: Budi Pratama, S.Kom"
                                                   class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Target Posisi / Jabatan</label>
                                            <input type="text" x-model="cv.personal.jobTitle" placeholder="misal: Full Stack Developer"
                                                   class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                        </div>
                                    </div>
                                </div>

                                {{-- Kontak --}}
                                <div class="p-3 bg-white border border-neutral-200/90 rounded-lg space-y-2.5 shadow-2xs">
                                    <span class="block uppercase tracking-wider text-[10px] font-semibold text-neutral-400">Kontak</span>
                                    <div class="space-y-2.5">
                                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 sm:gap-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Email</label>
                                                <input type="email" x-model="cv.personal.email" placeholder="nama@email.com"
                                                       class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Nomor Telepon</label>
                                                <input type="text" x-model="cv.personal.phone" placeholder="+62 812-xxxx"
                                                       class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Domisili</label>
                                            <input type="text" x-model="cv.personal.location" placeholder="Jakarta, Indonesia"
                                                   class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                        </div>
                                    </div>
                                </div>

                                {{-- Tautan & Sosial --}}
                                <div class="p-3 bg-white border border-neutral-200/90 rounded-lg space-y-2.5 shadow-2xs">
                                    <span class="block uppercase tracking-wider text-[10px] font-semibold text-neutral-400">Tautan & Sosial</span>
                                    <div class="space-y-2.5">
                                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2 sm:gap-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">LinkedIn</label>
                                                <input type="text" x-model="cv.personal.linkedin" placeholder="linkedin.com/in/user"
                                                       class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">GitHub / Portofolio</label>
                                                <input type="text" x-model="cv.personal.github" placeholder="github.com/user"
                                                       class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Website Pribadi</label>
                                            <input type="text" x-model="cv.personal.website" placeholder="namadomain.com"
                                                   class="w-full min-h-[36px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors">
                                        </div>
                                    </div>
                                </div>
                                <x-section-nav section="personal" />
                            </div>
                        </div>
                    </div>

                    {{-- 2. SECTION: RINGKASAN PROFIL (SUMMARY) --}}
                    <div data-sidebar-section="summary">
                        <button type="button" @click="activeSection = (activeSection === 'summary' ? '' : 'summary')"
                                :aria-expanded="activeSection === 'summary'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'summary' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'summary' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">02</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'summary' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Ringkasan Profil</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('summary') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'summary' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'summary'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <textarea x-model="cv.personal.summary" rows="4"
                                          placeholder="Tuliskan pengalaman, bidang keahlian utama, dan pencapaian terbesarmu..."
                                          class="w-full text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 p-2.5 bg-white text-neutral-900 placeholder:text-neutral-400 transition-colors"></textarea>
                                
                                <div class="space-y-1.5">
                                    <div class="h-1 w-full overflow-hidden rounded-full bg-neutral-200/80">
                                        <div class="h-full rounded-full transition-all duration-300"
                                             :class="summaryLengthMeta.barClass"
                                             :style="'width: ' + summaryLengthMeta.pct + '%'"></div>
                                    </div>
                                    <div class="flex items-center justify-between text-[10px]">
                                        <span class="font-medium" :class="summaryLengthMeta.textClass" x-text="summaryLengthMeta.label"></span>
                                        <span class="font-mono text-neutral-400" x-text="summaryLengthMeta.len + ' / 400'"></span>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" @click="openLocalRefine('summary')"
                                            :disabled="refine.loading || !cv.personal.summary || !cv.personal.summary.trim()"
                                            class="inline-flex items-center gap-1.5 rounded-md border border-neutral-200/80 bg-white px-2 py-1.5 text-[10px] font-semibold text-neutral-600 shadow-2xs transition-colors hover:bg-neutral-100 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            title="Rapikan typo dan format dengan Hunspell lokal tanpa AI">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 12l2-2m0 0l7-7 7 7M7 12l2 2m8-8l5 5m-5-5l-5 5" />
                                        </svg>
                                        Rapikan
                                    </button>
                                    <button type="button" @click="openAiRefine('summary')"
                                            :disabled="!cvAiEnabled || refine.loading || !cv.personal.summary || !cv.personal.summary.trim()"
                                            class="inline-flex items-center gap-1.5 rounded-md bg-neutral-900 px-2.5 py-1.5 text-[10px] font-semibold text-white shadow-2xs transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            :title="cvAiEnabled ? 'Koreksi kalimat ringkasan dengan AI dan tinjau setiap saran' : 'Koreksi AI belum dikonfigurasi'">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                        </svg>
                                        Poles AI
                                    </button>
                                </div>
                                <x-section-nav section="summary" />
                            </div>
                        </div>
                    </div>

                    {{-- 3. SECTION: PENGALAMAN KERJA (EXPERIENCES) --}}
                    <div data-sidebar-section="experience">
                        <button type="button" @click="activeSection = (activeSection === 'experience' ? '' : 'experience')"
                                :aria-expanded="activeSection === 'experience'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'experience' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'experience' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">03</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'experience' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Pengalaman Kerja</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.experiences.length"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('experience') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'experience' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'experience'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <button type="button" @click="showActionVerbsModal = true"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-neutral-200/80 bg-white hover:bg-neutral-100 text-[11px] font-medium text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer shadow-2xs">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        Kamus Kata Kerja Aktif
                                        <span aria-hidden="true">→</span>
                                    </button>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <button type="button" @click="openLocalRefine('experience.section')"
                                                :disabled="refine.loading || !(cv.experiences || []).some(exp => (exp.bullets || []).some(bullet => bullet && bullet.trim()))"
                                                class="inline-flex items-center gap-1 rounded-md border border-neutral-200/80 bg-white px-2 py-1.5 text-[10px] font-semibold text-neutral-600 shadow-2xs transition-colors hover:bg-neutral-100 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                title="Rapikan typo semua poin pengalaman dengan Hunspell lokal tanpa AI">
                                            Rapikan Typo
                                        </button>
                                        <button type="button" @click="openAiRefine('experience.section')"
                                                :disabled="!cvAiEnabled || refine.loading || !(cv.experiences || []).some(exp => (exp.bullets || []).some(bullet => bullet && bullet.trim()))"
                                                class="inline-flex items-center gap-1 rounded-md bg-neutral-900 px-2.5 py-1.5 text-[10px] font-semibold text-white shadow-2xs transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                :title="cvAiEnabled ? 'Koreksi semua poin pengalaman dengan AI' : 'Koreksi AI belum dikonfigurasi'">
                                            Poles Bagian
                                        </button>
                                    </div>
                                </div>

                                <x-sidebar-empty show="(cv.experiences || []).length === 0"
                                                 title="Belum ada pengalaman kerja."
                                                 description="Tambahkan posisi dan pencapaian agar ATS menilai relevansi pengalamanmu." />

                                <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('experience', exp, expIdx)"
                                                    :aria-expanded="!isCardCollapsed('experience', exp, expIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('experience', exp, expIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (expIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="exp.position || exp.company || ('Pekerjaan #' + (expIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([exp.company, formatDateRange(exp.startDate, exp.isCurrent ? 'Present' : exp.endDate)])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([exp.company, formatDateRange(exp.startDate, exp.isCurrent ? 'Present' : exp.endDate)])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveExperience(expIdx, -1)" :disabled="expIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveExperience(expIdx, 1)" :disabled="expIdx === cv.experiences.length - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeExperience(expIdx)"
                                                        class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>

                                        <div x-show="!isCardCollapsed('experience', exp, expIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-2.5">
                                        <div class="space-y-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Posisi</label>
                                                <input type="text" x-model="exp.position" placeholder="Frontend Developer"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Perusahaan</label>
                                                <input type="text" x-model="exp.company" placeholder="PT Maju Bersama"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Mulai</label>
                                                <input type="text" x-model="exp.startDate" placeholder="Jan 2022"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Selesai</label>
                                                <input type="text" x-model="exp.endDate" :disabled="exp.isCurrent" placeholder="Des 2023"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors disabled:bg-neutral-100 disabled:text-neutral-400 disabled:cursor-not-allowed">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Lokasi</label>
                                            <input type="text" x-model="exp.location" placeholder="Jakarta (Remote)"
                                                   class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                        </div>

                                        <div class="flex items-center gap-1.5 pt-0.5">
                                            <input type="checkbox" :id="'current_' + (exp.id || expIdx)" x-model="exp.isCurrent" class="rounded border-neutral-300 text-neutral-900 focus:ring-0 w-3.5 h-3.5">
                                            <label :for="'current_' + (exp.id || expIdx)" class="text-[11px] text-neutral-600 cursor-pointer">Masih bekerja di posisi ini</label>
                                        </div>

                                        {{-- Bullet Points --}}
                                        <div class="space-y-1.5 pt-1 border-t border-neutral-100">
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Poin Pencapaian</label>
                                            <template x-for="(bullet, bIdx) in exp.bullets" :key="bIdx">
                                                <div class="flex items-start gap-1.5">
                                                    <span class="text-neutral-400 text-[10px] mt-2.5">•</span>
                                                    <textarea x-model="exp.bullets[bIdx]" rows="3" placeholder="Pencapaian & dampak..."
                                                              class="flex-1 min-h-[78px] resize-y text-xs leading-relaxed rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-2 bg-white transition-colors"></textarea>
                                                    <div class="flex flex-col gap-1 shrink-0 pt-0.5">
                                                        <button type="button" @click="openAiRefine('experience.bullet', { expIdx, bIdx })"
                                                                :disabled="!cvAiEnabled || refine.loading || !bullet || !bullet.trim()"
                                                                class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-neutral-200 bg-white text-neutral-600 transition-colors hover:border-neutral-300 hover:bg-neutral-50 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                                aria-label="Poles poin dengan AI"
                                                                :title="cvAiEnabled ? 'Poles poin ini dengan AI' : 'Koreksi AI belum dikonfigurasi'">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                                            </svg>
                                                        </button>
                                                        <button type="button" @click="removeBullet(expIdx, bIdx)" aria-label="Hapus poin"
                                                                class="inline-flex h-7 w-7 items-center justify-center rounded-md border border-neutral-200 bg-white text-neutral-500 transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 text-[11px] cursor-pointer">✕</button>
                                                    </div>
                                                </div>
                                            </template>
                                            <button type="button" @click="addBullet(expIdx)"
                                                    class="inline-flex items-center gap-1 text-[11px] font-medium text-neutral-600 hover:text-neutral-900 cursor-pointer pt-0.5">
                                                + Tambah Poin
                                            </button>
                                        </div>
                                        </div>
                                    </div>
                                </template>

                                <button type="button" @click="addExperience()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Pengalaman
                                </button>
                                <x-section-nav section="experience" />
                            </div>
                        </div>
                    </div>

                    {{-- 4. SECTION: PENDIDIKAN (EDUCATIONS) --}}
                    <div data-sidebar-section="education">
                        <button type="button" @click="activeSection = (activeSection === 'education' ? '' : 'education')"
                                :aria-expanded="activeSection === 'education'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'education' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'education' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4L2 9l10 5 10-5-10-5zM5 12.5V17c0 1.657 3.134 3 7 3s7-1.343 7-3v-4.5" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">04</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'education' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Riwayat Pendidikan</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.educations.length"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('education') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'education' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'education'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <x-sidebar-empty show="(cv.educations || []).length === 0"
                                                 title="Belum ada riwayat pendidikan."
                                                 description="Cantumkan institusi dan gelar terakhir untuk melengkapi kualifikasi." />

                                <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('education', edu, eduIdx)"
                                                    :aria-expanded="!isCardCollapsed('education', edu, eduIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('education', edu, eduIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (eduIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="edu.degree || edu.institution || ('Pendidikan #' + (eduIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([edu.institution, formatDateRange(edu.startDate, edu.endDate)])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([edu.institution, formatDateRange(edu.startDate, edu.endDate)])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveEducation(eduIdx, -1)" :disabled="eduIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveEducation(eduIdx, 1)" :disabled="eduIdx === cv.educations.length - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeEducation(eduIdx)" class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>

                                        <div x-show="!isCardCollapsed('education', edu, eduIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-2.5">
                                        <div class="space-y-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Institusi / Universitas</label>
                                                <input type="text" x-model="edu.institution" placeholder="Universitas Indonesia"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Gelar & Jurusan</label>
                                                <input type="text" x-model="edu.degree" placeholder="S1 Teknik Informatika"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Alamat Lengkap / Lokasi Institusi</label>
                                                <input type="text" x-model="edu.location" placeholder="Kebayoran Lama Selatan, Kebayoran Lama, KOTA ADM. JAKARTA SELATAN, DKI JAKARTA"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-3 gap-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Mulai</label>
                                                <input type="text" x-model="edu.startDate" placeholder="2018"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Lulus</label>
                                                <input type="text" x-model="edu.endDate" placeholder="2022"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">IPK</label>
                                                <input type="text" x-model="edu.gpa" placeholder="3.80"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                        </div>
                                        </div>
                                    </div>
                                </template>

                                <button type="button" @click="addEducation()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Pendidikan
                                </button>
                                <x-section-nav section="education" />
                            </div>
                        </div>
                    </div>

                    {{-- 5. SECTION: SKILLS / KEAHLIAN --}}
                    <div data-sidebar-section="skills">
                        <button type="button" @click="activeSection = (activeSection === 'skills' ? '' : 'skills')"
                                :aria-expanded="activeSection === 'skills'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'skills' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'skills' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">05</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'skills' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Keahlian & Keterampilan</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.skills?.categories?.length || 0"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('skills') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'skills' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'skills'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <p class="rounded-lg border border-neutral-200/70 bg-white/70 px-3 py-2 text-[11px] leading-relaxed text-neutral-500">
                                    Buat kategori keahlian sesuai kebutuhanmu, misal Bahasa Pemrograman, Frameworks, atau Tools.
                                    Kosongkan judul untuk memakai label default bahasa dokumen. Tekan Enter, klik di luar, atau pisahkan dengan koma.
                                </p>

                                <template x-for="(category, catIdx) in (cv.skills?.categories || [])" :key="category.id">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg space-y-3 shadow-2xs">
                                        <div class="flex items-start gap-2">
                                            <div class="flex flex-col rounded-md border border-neutral-200/80 bg-neutral-50 overflow-hidden shrink-0">
                                                <button type="button" @click="moveSkillCategory(catIdx, -1)" :disabled="catIdx === 0"
                                                        class="w-5 h-4 inline-flex items-center justify-center text-[10px] text-neutral-500 hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer"
                                                        title="Naik">↑</button>
                                                <button type="button" @click="moveSkillCategory(catIdx, 1)" :disabled="catIdx === (cv.skills?.categories?.length || 1) - 1"
                                                        class="w-5 h-4 inline-flex items-center justify-center text-[10px] text-neutral-500 hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer border-t border-neutral-200/80"
                                                        title="Turun">↓</button>
                                            </div>

                                            <div class="flex-1 min-w-0">
                                                <span class="block text-[9px] font-mono uppercase tracking-wider text-neutral-400 mb-1" x-text="'Kategori ' + (catIdx + 1)"></span>
                                                <input type="text" x-model="category.title" :placeholder="skillCategoryTitle(category)"
                                                       title="Judul kategori (kosongkan untuk label default)"
                                                       class="w-full text-xs font-semibold text-neutral-900 rounded-md border border-transparent hover:border-neutral-200 focus:border-neutral-900 focus:bg-white focus:ring-2 focus:ring-neutral-900/5 bg-transparent px-1.5 py-0.5 transition-colors placeholder:text-neutral-400 placeholder:font-normal">
                                            </div>

                                            <button type="button" @click="removeSkillCategory(category.id)"
                                                    class="w-7 h-7 inline-flex items-center justify-center rounded-md text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer shrink-0"
                                                    title="Hapus kategori" aria-label="Hapus kategori">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-1.5 p-2 bg-neutral-50/80 border border-neutral-200/80 rounded-lg min-h-[40px] focus-within:border-neutral-400 transition-colors">
                                            <template x-for="(skill, sIdx) in category.items" :key="sIdx">
                                                <span class="inline-flex items-center gap-1 pl-2 pr-1 py-1 rounded-md bg-white border border-neutral-200/80 text-[11px] font-medium text-neutral-700 shadow-2xs">
                                                    <span x-text="skill"></span>
                                                    <button type="button" @click="removeSkillTag(category.id, sIdx)"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                                            title="Hapus keahlian" aria-label="Hapus keahlian">×</button>
                                                </span>
                                            </template>
                                            <input type="text" @keydown.enter.prevent="addSkillTag(category.id, $event)" @blur="addSkillTag(category.id, $event)"
                                                   placeholder="Contoh: PHP, Excel, SOP"
                                                   class="flex-1 min-w-[100px] bg-transparent border-none text-xs focus:ring-0 p-0.5 text-neutral-800 placeholder:text-neutral-400">
                                        </div>
                                    </div>
                                </template>

                                <div x-show="(cv.skills?.categories?.length || 0) === 0"
                                     class="rounded-lg border border-dashed border-neutral-300 bg-white/60 px-4 py-5 text-center">
                                    <p class="text-[11px] font-medium text-neutral-500">Belum ada kategori keahlian.</p>
                                    <p class="text-[10px] text-neutral-400 mt-0.5">Tambahkan kategori seperti Bahasa Pemrograman, Tools, atau Metode.</p>
                                </div>

                                <button type="button" @click="addSkillCategory()"
                                        class="w-full py-2 inline-flex items-center justify-center gap-1.5 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14" />
                                    </svg>
                                    Tambah Kategori Keahlian
                                </button>
                                <x-section-nav section="skills" />
                            </div>
                        </div>
                    </div>

                    {{-- 6. SECTION: PROYEK UNGGULAN --}}
                    <div data-sidebar-section="projects">
                        <button type="button" @click="activeSection = (activeSection === 'projects' ? '' : 'projects')"
                                :aria-expanded="activeSection === 'projects'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'projects' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'projects' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">06</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'projects' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Proyek Portofolio</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.projects.length"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('projects') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'projects' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'projects'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" @click="openLocalRefine('projects.section')"
                                            :disabled="refine.loading || !(cv.projects || []).some(project => project.description && project.description.trim())"
                                            class="inline-flex items-center gap-1 rounded-md border border-neutral-200/80 bg-white px-2 py-1.5 text-[10px] font-semibold text-neutral-600 shadow-2xs transition-colors hover:bg-neutral-100 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            title="Rapikan typo semua deskripsi proyek dengan Hunspell lokal tanpa AI">
                                        Rapikan Typo
                                    </button>
                                    <button type="button" @click="openAiRefine('projects.section')"
                                            :disabled="!cvAiEnabled || refine.loading || !(cv.projects || []).some(project => project.description && project.description.trim())"
                                            class="inline-flex items-center gap-1 rounded-md bg-neutral-900 px-2.5 py-1.5 text-[10px] font-semibold text-white shadow-2xs transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            :title="cvAiEnabled ? 'Koreksi semua deskripsi proyek dengan AI' : 'Koreksi AI belum dikonfigurasi'">
                                        Poles Bagian
                                    </button>
                                </div>

                                <x-sidebar-empty show="(cv.projects || []).length === 0"
                                                 title="Belum ada proyek."
                                                 description="Tambahkan proyek relevan untuk menunjukkan hasil kerja dan teknologi yang kamu kuasai." />

                                <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('project', proj, projIdx)"
                                                    :aria-expanded="!isCardCollapsed('project', proj, projIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('project', proj, projIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (projIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="proj.name || ('Proyek #' + (projIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([proj.role, proj.link])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([proj.role, proj.link])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveProject(projIdx, -1)" :disabled="projIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveProject(projIdx, 1)" :disabled="projIdx === cv.projects.length - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeProject(projIdx)" class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>

                                        <div x-show="!isCardCollapsed('project', proj, projIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-2">
                                        <div class="space-y-2">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Nama Proyek</label>
                                                <input type="text" x-model="proj.name" placeholder="misal: Mobile E-Commerce" 
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Peran / Role</label>
                                                <input type="text" x-model="proj.role" placeholder="misal: Lead Backend Developer" 
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[11px] font-medium text-neutral-600 mb-1">Link Demo / Repo</label>
                                            <input type="text" x-model="proj.link" placeholder="github.com/user/project" 
                                                   class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                        </div>

                                        <div>
                                            <div class="mb-1 flex items-center justify-between gap-2">
                                                <label class="block text-[11px] font-medium text-neutral-600">Deskripsi Singkat</label>
                                                <div class="flex items-center gap-1">
                                                    <button type="button" @click="openLocalRefine('project.description', { projIdx })"
                                                            :disabled="refine.loading || !proj.description || !proj.description.trim()"
                                                            class="inline-flex items-center rounded border border-neutral-200 bg-white px-1.5 py-0.5 text-[9px] font-semibold text-neutral-500 transition-colors hover:bg-neutral-50 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                                title="Rapikan typo dan format dengan Hunspell lokal tanpa AI">Rapikan</button>
                                                    <button type="button" @click="openAiRefine('project.description', { projIdx })"
                                                            :disabled="!cvAiEnabled || refine.loading || !proj.description || !proj.description.trim()"
                                                            class="inline-flex items-center rounded bg-neutral-900 px-1.5 py-0.5 text-[9px] font-semibold text-white transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                            :title="cvAiEnabled ? 'Poles deskripsi proyek dengan AI' : 'Koreksi AI belum dikonfigurasi'">Poles AI</button>
                                                </div>
                                            </div>
                                            <textarea x-model="proj.description" rows="2" placeholder="Masalah yang diselesaikan & teknologi..." 
                                                      class="w-full text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 p-2.5 bg-white transition-colors"></textarea>
                                        </div>
                                        </div>
                                    </div>
                                </template>

                                <button type="button" @click="addProject()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Proyek
                                </button>
                                <x-section-nav section="projects" />
                            </div>
                        </div>
                    </div>

                    {{-- 7. SECTION: SERTIFIKASI --}}
                    <div data-sidebar-section="certifications">
                        <button type="button" @click="activeSection = (activeSection === 'certifications' ? '' : 'certifications')"
                                :aria-expanded="activeSection === 'certifications'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'certifications' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'certifications' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">07</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'certifications' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Sertifikasi & Lisensi</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.certifications.length"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('certifications') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'certifications' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'certifications'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <x-sidebar-empty show="(cv.certifications || []).length === 0"
                                                 title="Belum ada sertifikasi."
                                                 description="Tambahkan sertifikasi atau lisensi untuk memperkuat kredibilitas profesionalmu." />

                                <template x-for="(cert, cIdx) in cv.certifications" :key="cert.id || cIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('certification', cert, cIdx)"
                                                    :aria-expanded="!isCardCollapsed('certification', cert, cIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('certification', cert, cIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (cIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="cert.name || ('Sertifikat #' + (cIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([cert.issuer, cert.issueDate || cert.year])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([cert.issuer, cert.issueDate || cert.year])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveCertification(cIdx, -1)" :disabled="cIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveCertification(cIdx, 1)" :disabled="cIdx === cv.certifications.length - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeCertification(cIdx)" class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>
                                        <div x-show="!isCardCollapsed('certification', cert, cIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-1.5">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Program Sertifikasi</label>
                                                <input type="text" x-model="cert.name" placeholder="Contoh: AWS Certified Solutions Architect"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Lembaga Sertifikasi</label>
                                                    <input type="text" x-model="cert.issuer" placeholder="Contoh: Amazon Web Services"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Nilai (apabila ada)</label>
                                                    <input type="text" x-model="cert.score" placeholder="Contoh: 920/1000, Grade A"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Tanggal Dikeluarkan</label>
                                                    <input type="text" x-model="cert.issueDate" placeholder="Bln/Thn (e.g. Jan 2024)"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Tanggal Berakhir</label>
                                                    <input type="text" x-model="cert.expiryDate" placeholder="Bln/Thn / Seumur Hidup"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                
                                <button type="button" @click="addCertification()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Sertifikat
                                </button>
                                <x-section-nav section="certifications" />
                            </div>
                        </div>
                    </div>

                    {{-- 8. SECTION: PELATIHAN & SEMINAR --}}
                    <div data-sidebar-section="trainings">
                        <button type="button" @click="activeSection = (activeSection === 'trainings' ? '' : 'trainings')"
                                :aria-expanded="activeSection === 'trainings'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'trainings' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'trainings' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">08</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'trainings' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Pelatihan & Seminar</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.trainings?.length || 0"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('trainings') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'trainings' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'trainings'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <button type="button" @click="openLocalRefine('trainings.section')"
                                            :disabled="refine.loading || !(cv.trainings || []).some(training => training.description && training.description.trim())"
                                            class="inline-flex items-center gap-1 rounded-md border border-neutral-200/80 bg-white px-2 py-1.5 text-[10px] font-semibold text-neutral-600 shadow-2xs transition-colors hover:bg-neutral-100 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            title="Rapikan typo semua deskripsi pelatihan dengan Hunspell lokal tanpa AI">
                                        Rapikan Typo
                                    </button>
                                    <button type="button" @click="openAiRefine('trainings.section')"
                                            :disabled="!cvAiEnabled || refine.loading || !(cv.trainings || []).some(training => training.description && training.description.trim())"
                                            class="inline-flex items-center gap-1 rounded-md bg-neutral-900 px-2.5 py-1.5 text-[10px] font-semibold text-white shadow-2xs transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                            :title="cvAiEnabled ? 'Koreksi semua deskripsi pelatihan dengan AI' : 'Koreksi AI belum dikonfigurasi'">
                                        Poles Bagian
                                    </button>
                                </div>

                                <x-sidebar-empty show="(cv.trainings || []).length === 0"
                                                 title="Belum ada pelatihan."
                                                 description="Tambahkan pelatihan, seminar, atau bootcamp yang relevan dengan target posisimu." />

                                <template x-for="(train, tIdx) in (cv.trainings || [])" :key="train.id || tIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('training', train, tIdx)"
                                                    :aria-expanded="!isCardCollapsed('training', train, tIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('training', train, tIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (tIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="train.title || train.institution || ('Pelatihan #' + (tIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([train.institution, formatDateRange(train.startDate, train.endDate)])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([train.institution, formatDateRange(train.startDate, train.endDate)])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveTraining(tIdx, -1)" :disabled="tIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveTraining(tIdx, 1)" :disabled="tIdx === (cv.trainings?.length || 1) - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeTraining(tIdx)" class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>

                                        <div x-show="!isCardCollapsed('training', train, tIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-1.5">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Lembaga Pelatihan</label>
                                                <input type="text" x-model="train.institution" placeholder="Contoh: Balai Latihan Kerja / DTS Kominfo"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Program Pelatihan</label>
                                                <input type="text" x-model="train.title" placeholder="Contoh: Full Stack Web Development"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Kejuruan</label>
                                                    <input type="text" x-model="train.field" placeholder="Contoh: Teknologi Informasi"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Sub Kejuruan</label>
                                                    <input type="text" x-model="train.subField" placeholder="Contoh: Web Developer"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Lokasi (Alamat)</label>
                                                <input type="text" x-model="train.location" placeholder="Contoh: Jakarta Selatan / Online"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div class="grid grid-cols-2 gap-1.5">
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Tanggal Mulai</label>
                                                    <input type="text" x-model="train.startDate" placeholder="Bln/Thn (e.g. Jan 2024)"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-medium text-neutral-600 mb-1">Tanggal Akhir</label>
                                                    <input type="text" x-model="train.endDate" placeholder="Bln/Thn (e.g. Mar 2024)"
                                                           class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                                </div>
                                            </div>
                                            <div>
                                                <div class="mb-1 flex items-center justify-between gap-2">
                                                    <label class="block text-[11px] font-medium text-neutral-600">Deskripsi</label>
                                                    <div class="flex items-center gap-1">
                                                        <button type="button" @click="openLocalRefine('training.description', { trainIdx: tIdx })"
                                                                :disabled="refine.loading || !train.description || !train.description.trim()"
                                                                class="inline-flex items-center rounded border border-neutral-200 bg-white px-1.5 py-0.5 text-[9px] font-semibold text-neutral-500 transition-colors hover:bg-neutral-50 hover:text-neutral-900 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                            title="Rapikan typo dan format dengan Hunspell lokal tanpa AI">Rapikan</button>
                                                        <button type="button" @click="openAiRefine('training.description', { trainIdx: tIdx })"
                                                                :disabled="!cvAiEnabled || refine.loading || !train.description || !train.description.trim()"
                                                                class="inline-flex items-center rounded bg-neutral-900 px-1.5 py-0.5 text-[9px] font-semibold text-white transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer"
                                                                :title="cvAiEnabled ? 'Poles deskripsi pelatihan dengan AI' : 'Koreksi AI belum dikonfigurasi'">Poles AI</button>
                                                    </div>
                                                </div>
                                                <textarea x-model="train.description" rows="2" placeholder="Uraian materi pelatihan, proyek akhir, atau kompetensi yang diraih..."
                                                          class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                
                                <button type="button" @click="addTraining()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Pelatihan / Seminar
                                </button>
                                <x-section-nav section="trainings" />
                            </div>
                        </div>
                    </div>

                    {{-- 9. SECTION: BAHASA YANG DIKUASAI --}}
                    <div data-sidebar-section="languages">
                        <button type="button" @click="activeSection = (activeSection === 'languages' ? '' : 'languages')"
                                :aria-expanded="activeSection === 'languages'"
                                class="group relative w-full px-4 py-2.5 bg-white hover:bg-neutral-50/80 aria-expanded:bg-neutral-50/80 flex items-center justify-between gap-3 text-left transition-colors cursor-pointer border-b border-neutral-100">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 h-7 w-0.5 rounded-r-full bg-neutral-900 transition-opacity duration-200"
                                  :class="activeSection === 'languages' ? 'opacity-100' : 'opacity-0'"></span>
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition-all duration-200"
                                      :class="activeSection === 'languages' ? 'bg-neutral-900 text-white shadow-2xs' : 'bg-neutral-100 text-neutral-500 group-hover:bg-neutral-200/80'">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0zM3.6 9h16.8M3.6 15h16.8M12 3a15 15 0 010 18M12 3a15 15 0 000 18" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="block text-[9px] font-mono leading-none text-neutral-400 mb-1">09</span>
                                    <span class="block text-xs font-semibold truncate transition-colors"
                                          :class="activeSection === 'languages' ? 'text-neutral-900' : 'text-neutral-700 group-hover:text-neutral-900'">Bahasa yang Dikuasai</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="min-w-[20px] text-center text-[10px] font-mono font-semibold text-neutral-600 bg-neutral-100 px-1.5 py-0.5 rounded-full" x-text="cv.languages?.length || 0"></span>
                                <span class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors"
                                      :class="isSidebarSectionFilled('languages') ? 'bg-emerald-50 border-emerald-200 text-emerald-600' : 'bg-white border-neutral-200 text-transparent'">
                                    <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </span>
                                <svg class="w-3.5 h-3.5 text-neutral-400 transition-all duration-200 group-hover:text-neutral-600"
                                     :class="activeSection === 'languages' ? 'rotate-180 text-neutral-700' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </button>

                        <div x-show="activeSection === 'languages'" x-collapse>
                            <div class="p-4 space-y-3 bg-neutral-50/60">
                                <x-sidebar-empty show="(cv.languages || []).length === 0"
                                                 title="Belum ada bahasa yang dicantumkan."
                                                 description="Tambahkan bahasa dan tingkat kemahiran untuk melengkapi profilmu." />

                                <template x-for="(lang, lIdx) in (cv.languages || [])" :key="lang.id || lIdx">
                                    <div class="p-3 bg-white border border-neutral-200/90 rounded-lg shadow-2xs">
                                        <div class="flex items-center justify-between gap-2">
                                            <button type="button" @click="toggleCardCollapse('language', lang, lIdx)"
                                                    :aria-expanded="!isCardCollapsed('language', lang, lIdx)"
                                                    class="flex min-w-0 flex-1 items-center gap-2 text-left cursor-pointer group/card">
                                                <svg class="h-3.5 w-3.5 shrink-0 text-neutral-400 transition-transform duration-150 group-hover/card:text-neutral-700"
                                                     :class="isCardCollapsed('language', lang, lIdx) ? '-rotate-90' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                </svg>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-mono text-[9px] font-semibold text-neutral-400" x-text="'#' + (lIdx + 1)"></span>
                                                        <span class="truncate text-[11px] font-semibold text-neutral-800"
                                                              x-text="lang.name || ('Bahasa #' + (lIdx + 1))"></span>
                                                    </div>
                                                    <p x-show="cardSubtitle([lang.level, lang.info])"
                                                       class="truncate text-[10px] text-neutral-400"
                                                       x-text="cardSubtitle([lang.level, lang.info])"></p>
                                                </div>
                                            </button>

                                            <div class="flex shrink-0 items-center gap-1">
                                                <div class="inline-flex items-center gap-0.5 p-0.5 rounded-md border border-neutral-200/80 bg-neutral-50 text-[10px] text-neutral-400">
                                                    <button type="button" @click="moveLanguage(lIdx, -1)" :disabled="lIdx === 0"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Naik">↑</button>
                                                    <button type="button" @click="moveLanguage(lIdx, 1)" :disabled="lIdx === (cv.languages?.length || 1) - 1"
                                                            class="w-4 h-4 inline-flex items-center justify-center rounded hover:bg-white hover:text-neutral-900 disabled:opacity-20 disabled:hover:bg-transparent cursor-pointer" title="Turun">↓</button>
                                                </div>
                                                <button type="button" @click="removeLanguage(lIdx)" class="inline-flex items-center rounded-md px-1.5 py-0.5 text-[10px] font-medium text-neutral-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">Hapus</button>
                                            </div>
                                        </div>

                                        <div x-show="!isCardCollapsed('language', lang, lIdx)" x-collapse class="mt-2.5 pt-2.5 border-t border-neutral-100 space-y-1.5">
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Nama Bahasa</label>
                                                <input type="text" x-model="lang.name" list="suggested-languages-list" placeholder="Contoh: Bahasa Indonesia / English / Mandarin"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Tingkat Kemahiran</label>
                                                <input type="text" x-model="lang.level" list="suggested-levels-list" placeholder="Contoh: Penutur Asli / Tingkat Kerja Profesional / Fasih"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-medium text-neutral-600 mb-1">Keterangan / Skor Tes (Opsional)</label>
                                                <input type="text" x-model="lang.info" placeholder="Contoh: TOEFL ITP: 600 / IELTS 7.5 / JLPT N2"
                                                       class="w-full min-h-[34px] text-xs rounded-lg border border-neutral-200/90 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5 px-2.5 py-1.5 bg-white transition-colors">
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <datalist id="suggested-languages-list">
                                    <option value="Bahasa Indonesia"></option>
                                    <option value="Bahasa Inggris (English)"></option>
                                    <option value="Bahasa Mandarin"></option>
                                    <option value="Bahasa Jepang"></option>
                                    <option value="Bahasa Arab"></option>
                                    <option value="Bahasa Jerman"></option>
                                    <option value="Bahasa Prancis"></option>
                                    <option value="Bahasa Korea"></option>
                                </datalist>

                                <datalist id="suggested-levels-list">
                                    <option value="Penutur Asli (Native)"></option>
                                    <option value="Tingkat Kerja Profesional (Full Professional)"></option>
                                    <option value="Tingkat Kerja Terbatas (Working Proficiency)"></option>
                                    <option value="Tingkat Dasar (Elementary)"></option>
                                    <option value="Fasih (Fluent)"></option>
                                </datalist>

                                <button type="button" @click="addLanguage()"
                                        class="w-full py-2 bg-transparent hover:bg-white border border-dashed border-neutral-300 hover:border-neutral-400 rounded-lg text-[11px] font-semibold text-neutral-600 hover:text-neutral-900 transition-colors cursor-pointer">
                                    + Tambah Bahasa
                                </button>
                                <x-section-nav section="languages" />
                            </div>
                        </div>
                    </div>

                </div>

                <div class="no-print h-[calc(4.75rem+env(safe-area-inset-bottom))] shrink-0 lg:hidden"></div>
            </aside>

            {{-- Resizable Split Pane Divider (Desktop Only) --}}
            <div x-show="!isFocusPreview"
                 @mousedown.prevent="startSidebarResize($event)"
                 @dblclick="resetSidebarWidth()"
                 :class="isResizingSidebar ? 'bg-neutral-900/15' : 'hover:bg-neutral-300/60'"
                 class="no-print hidden lg:flex w-1.5 shrink-0 cursor-col-resize items-center justify-center bg-transparent transition-colors group/resizer select-none"
                 role="separator"
                 aria-orientation="vertical"
                 title="Geser untuk mengubah lebar panel · Klik ganda untuk reset">
                <span :class="isResizingSidebar ? 'bg-neutral-900 h-10' : 'bg-neutral-300 group-hover/resizer:bg-neutral-500 h-7'"
                      class="w-0.5 rounded-full transition-all"></span>
            </div>

            {{-- ----------------------------------------------------------------- --}}
            {{-- ----------------------------------------------------------------- --}}
            {{-- PANEL KANAN: Canvas Dokumen A4 Realistis (Live Preview)           --}}
            {{-- ----------------------------------------------------------------- --}}
            <section class="flex-1 flex flex-col h-full overflow-hidden bg-neutral-100"
                     :class="isFocusPreview ? 'flex' : (mobileTab === 'preview' ? 'flex' : 'hidden lg:flex')">
                
                {{-- Fixed Control Bar (Never scrolls, never overlaps document) --}}
                <div class="no-print flex h-11 shrink-0 items-center justify-between gap-1.5 sm:gap-3 border-b border-neutral-200 bg-white px-2.5 sm:px-6 text-xs text-neutral-600 z-10">
                    <div class="flex min-w-0 items-center gap-2">
                        <button type="button" @click="toggleFocusPreview()"
                                :aria-pressed="isFocusPreview"
                                :class="isFocusPreview ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900'"
                                class="hidden lg:inline-flex h-7 shrink-0 items-center gap-1.5 rounded-lg border px-2 text-[10px] font-semibold transition-all active:scale-[0.98] cursor-pointer"
                                title="Mode Fokus Pratinjau (Ctrl+\)">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path x-show="!isFocusPreview" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h10M4 18h16M19 9l-3 3 3 3" />
                                <path x-show="isFocusPreview" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h10M4 18h16M16 9l3 3-3 3" />
                            </svg>
                            <span x-text="isFocusPreview ? 'Tampilkan Form' : 'Fokus'"></span>
                        </button>
                        <span class="hidden h-3.5 w-px bg-neutral-200 lg:inline"></span>
                        <span class="inline-flex items-center gap-1.5 rounded-md border border-neutral-200/90 bg-neutral-50 px-2 py-0.5 text-[11px] font-medium text-neutral-700 shrink-0">
                            <span class="h-1.5 w-1.5 rounded-full" :class="totalPages === 1 ? 'bg-emerald-500' : 'bg-neutral-900'"></span>
                            <span class="font-semibold text-neutral-800" x-text="'A4 · ' + totalPages + ' Hal'"></span>
                            <span class="hidden xl:inline text-[10px] text-neutral-500"
                                  x-text="totalPages === 1 ? '(Standar)' : '(Multi-Page)'"></span>
                        </span>

                        {{-- Quick Template Switcher --}}
                        <div class="hidden md:inline-flex items-center gap-0.5 rounded-lg border border-neutral-200 bg-neutral-50 p-0.5 ml-1">
                            <button type="button" @click="cycleTemplate(-1)"
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-md text-neutral-500 hover:bg-white hover:text-neutral-900 transition-colors cursor-pointer"
                                    title="Template sebelumnya" aria-label="Template sebelumnya">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                </svg>
                            </button>
                            <button type="button" @click.stop="if (showStylePanel && stylePanelTab === 'template') { showStylePanel = false; } else { stylePanelTab = 'template'; showStylePanel = true; }"
                                    :aria-expanded="showStylePanel && stylePanelTab === 'template'"
                                    class="inline-flex h-6 items-center gap-1 rounded-md px-1.5 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-white hover:text-neutral-900 cursor-pointer"
                                    title="Klik untuk melihat semua template">
                                <span class="max-w-[140px] truncate xl:max-w-[165px]" x-text="selectedTemplateLabel"></span>
                                <svg class="h-2.5 w-2.5 shrink-0 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <button type="button" @click="cycleTemplate(1)"
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-md text-neutral-500 hover:bg-white hover:text-neutral-900 transition-colors cursor-pointer"
                                    title="Template berikutnya" aria-label="Template berikutnya">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-1 sm:gap-1.5">
                        <div class="flex shrink-0 items-center gap-0.5 sm:gap-1 rounded-lg border border-neutral-200 bg-neutral-50 p-0.5">
                            <button type="button" @click="zoomOut()"
                                    :disabled="zoomLevel <= 40"
                                    :class="zoomLevel <= 40 ? 'opacity-30 cursor-not-allowed' : 'cursor-pointer hover:bg-white hover:text-neutral-900'"
                                    class="inline-flex h-6 w-6 sm:h-7 sm:w-7 items-center justify-center rounded-md text-neutral-600 transition-colors"
                                    title="Perkecil Tampilan Layar (Zoom Out)" aria-label="Perkecil tampilan">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14" />
                                </svg>
                            </button>
                            <span class="w-8 sm:w-10 select-none text-center font-mono text-[10px] sm:text-[11px] font-semibold tabular-nums text-neutral-800" x-text="zoomLevel + '%'"></span>
                            <button type="button" @click="zoomIn()"
                                    :disabled="zoomLevel >= 150"
                                    :class="zoomLevel >= 150 ? 'opacity-30 cursor-not-allowed' : 'cursor-pointer hover:bg-white hover:text-neutral-900'"
                                    class="inline-flex h-6 w-6 sm:h-7 sm:w-7 items-center justify-center rounded-md text-neutral-600 transition-colors"
                                    title="Perbesar Tampilan Layar (Zoom In)" aria-label="Perbesar tampilan">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14" />
                                </svg>
                            </button>
                            <span class="mx-0.5 h-3.5 sm:h-4 w-px bg-neutral-200"></span>
                            <button type="button" @click="fitZoomToPreview(true)"
                                    class="inline-flex h-6 sm:h-7 cursor-pointer items-center gap-1 rounded-md px-1.5 sm:px-2 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-white hover:text-neutral-900"
                                    title="Sesuaikan dengan lebar layar" aria-label="Sesuaikan tampilan ke lebar layar">
                                <span>Pas</span>
                            </button>
                            <button type="button" @click="resetZoom()"
                                    :class="zoomLevel !== 100 ? 'text-neutral-900 hover:bg-white' : 'text-neutral-500 hover:text-neutral-700'"
                                    class="inline-flex h-6 sm:h-7 cursor-pointer items-center gap-1 rounded-md px-1.5 sm:px-2 text-[10px] font-medium transition-colors"
                                    title="Kembalikan ke 100%" aria-label="Reset zoom ke 100 persen">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5" />
                                </svg>
                                <span class="hidden sm:inline">Reset</span>
                            </button>
                        </div>

                        <button type="button" @click="togglePreviewBackdrop()"
                                :aria-pressed="previewBackdrop === 'dark'"
                                :class="previewBackdrop === 'dark' ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-neutral-50 text-neutral-600 hover:bg-white hover:text-neutral-900'"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border transition-colors cursor-pointer"
                                title="Ganti tema meja pratinjau (Terang / Gelap)" aria-label="Ganti tema meja pratinjau">
                            <svg x-show="previewBackdrop !== 'dark'" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                            </svg>
                            <svg x-show="previewBackdrop === 'dark'" x-cloak class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364-6.364l-1.414 1.414M7.05 16.95l-1.414 1.414m12.728 0l-1.414-1.414M7.05 7.05L5.636 5.636M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </button>

                        <div class="relative hidden sm:block" x-data="{ showShortcutsPopover: false }" @click.outside="showShortcutsPopover = false" @keydown.escape.window="showShortcutsPopover = false">
                            <button type="button" @click="showShortcutsPopover = !showShortcutsPopover"
                                    :aria-expanded="showShortcutsPopover"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-neutral-200 bg-neutral-50 text-xs font-semibold text-neutral-600 transition-colors hover:bg-white hover:text-neutral-900 cursor-pointer"
                                    title="Pintasan Keyboard & Tips" aria-label="Pintasan Keyboard">
                                ?
                            </button>
                            <div x-show="showShortcutsPopover" x-cloak x-transition.opacity.duration.150ms
                                 class="absolute right-0 z-50 mt-2 w-64 rounded-xl border border-neutral-200 bg-white p-3 shadow-xl shadow-neutral-950/10">
                                <p class="text-[11px] font-semibold text-neutral-900">Pintasan Keyboard</p>
                                <div class="mt-2 space-y-1.5 text-[11px] text-neutral-600">
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Unduh / Cetak PDF</span>
                                        <kbd class="rounded border border-neutral-200 bg-neutral-50 px-1.5 py-0.5 font-mono text-[10px] font-medium text-neutral-700">Ctrl + P</kbd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Simpan Draft</span>
                                        <kbd class="rounded border border-neutral-200 bg-neutral-50 px-1.5 py-0.5 font-mono text-[10px] font-medium text-neutral-700">Ctrl + S</kbd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Mode Fokus Pratinjau</span>
                                        <kbd class="rounded border border-neutral-200 bg-neutral-50 px-1.5 py-0.5 font-mono text-[10px] font-medium text-neutral-700">Ctrl + \</kbd>
                                    </div>
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Tutup Modal / Popover</span>
                                        <kbd class="rounded border border-neutral-200 bg-neutral-50 px-1.5 py-0.5 font-mono text-[10px] font-medium text-neutral-700">Esc</kbd>
                                    </div>
                                </div>
                                <p class="mt-2.5 border-t border-neutral-100 pt-2 text-[10px] leading-relaxed text-neutral-400">
                                    Tip: Klik langsung bagian mana saja di kertas A4 untuk membuka formulirnya.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Scrollable Canvas Area (Penuh, Bersih, Lembar Dokumen A4) --}}
                <div class="preview-canvas flex-1 overflow-y-auto custom-scrollbar px-4 pt-4 pb-[calc(6rem+env(safe-area-inset-bottom))] sm:px-6 sm:pt-6 lg:p-8 flex flex-col items-center justify-start relative overscroll-contain transition-colors duration-200"
                     :class="previewBackdrop === 'dark' ? 'preview-canvas-studio-dark' : 'preview-canvas-studio'">
                    
                    {{-- Dynamic Multi-Page Information Banner --}}
                    <div x-show="totalPages > 1 && !isMultiPageDismissed" x-cloak
                         :class="previewBackdrop === 'dark' ? 'border-zinc-700/80 bg-zinc-900/95 text-zinc-200' : 'border-neutral-200 bg-white/95 text-neutral-700'"
                         class="no-print mb-3 sm:mb-4 flex w-full max-w-2xl flex-col gap-2 sm:gap-3 rounded-xl border px-3 py-2.5 sm:px-4 sm:py-3 text-[11px] sm:text-xs shadow-xs backdrop-blur-xs sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-2.5 sm:items-center sm:gap-3">
                            <span :class="previewBackdrop === 'dark' ? 'border-zinc-700 bg-zinc-800 text-zinc-400' : 'border-neutral-200 bg-neutral-50 text-neutral-500'"
                                  class="hidden sm:flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M4.93 19h14.14a2 2 0 001.72-3L13.72 4a2 2 0 00-3.44 0L3.2 16a2 2 0 001.73 3z" />
                                </svg>
                            </span>
                            <span class="leading-relaxed">CV Anda terdiri dari <strong :class="previewBackdrop === 'dark' ? 'text-white' : 'text-neutral-900'" class="font-semibold" x-text="totalPages + ' Halaman'"></strong>. Format multi-page didukung penuh untuk pengalaman ekstensif.</span>
                        </div>
                        <div class="flex shrink-0 items-center justify-end gap-1.5">
                            <button type="button" @click="docDensity = 'density-compact'" x-show="docDensity !== 'density-compact'"
                                    :class="previewBackdrop === 'dark' ? 'border-zinc-700 bg-zinc-800 text-zinc-200 hover:bg-zinc-700 hover:text-white' : 'border-neutral-200 bg-white text-neutral-700 hover:bg-neutral-50 hover:text-neutral-900'"
                                    class="h-7 sm:h-8 rounded-lg border px-2 sm:px-2.5 text-[10px] sm:text-[11px] font-medium shadow-2xs transition-colors cursor-pointer">
                                Padatkan Spasi
                            </button>
                            <button type="button" @click="docFontSize = 'doc-size-sm'"
                                    :class="previewBackdrop === 'dark' ? 'border-zinc-700 bg-zinc-800 text-zinc-200 hover:bg-zinc-700 hover:text-white' : 'border-neutral-200 bg-white text-neutral-700 hover:bg-neutral-50 hover:text-neutral-900'"
                                    class="h-7 sm:h-8 rounded-lg border px-2 sm:px-2.5 text-[10px] sm:text-[11px] font-medium shadow-2xs transition-colors cursor-pointer">
                                Padatkan (10pt)
                            </button>
                            <button type="button" @click="isMultiPageDismissed = true"
                                    :class="previewBackdrop === 'dark' ? 'text-zinc-400 hover:bg-zinc-800 hover:text-white' : 'text-neutral-500 hover:bg-neutral-100 hover:text-neutral-700'"
                                    class="inline-flex h-7 w-7 sm:h-8 sm:w-8 items-center justify-center rounded-lg transition-colors cursor-pointer"
                                    title="Sembunyikan pesan" aria-label="Sembunyikan pesan multi-page">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Zoom Viewport: Mengatur area scroll kanvas visual secara dinamis sesuai skala zoom --}}
                    <div class="zoom-viewport flex justify-center w-full transition-all duration-150 ease-out"
                         :style="{
                             minWidth: zoomLevel > 100 ? 'calc(210mm * ' + (zoomLevel / 100) + ' + 32px)' : '100%',
                             height: 'calc(' + (totalPages * 297) + 'mm * ' + (zoomLevel / 100) + ' + 40px)',
                             minHeight: 'calc(' + (totalPages * 297) + 'mm * ' + (zoomLevel / 100) + ' + 40px)'
                         }">

                        {{-- Zoom Scaler: Murni mengatur perbesaran/perkecilan visual tampilan layar (kaca pembesar) --}}
                        <div id="cv-sheet-scaler"
                             class="origin-top transition-transform duration-150 ease-out shrink-0"
                             :style="'transform: scale(' + (zoomLevel / 100) + '); width: 210mm;'">

                            {{-- The Real A4 Sheet Container (Dinamis: selalu kelipatan penuh 297mm per lembar, unscaled 1:1) --}}
                            <div id="cv-sheet"
                                 @click="handlePreviewClick($event)"
                                 class="a4-sheet a4-sheet-paper border border-neutral-200/80 relative"
                                 :class="[ 'font-' + selectedFont, docFontSize, docDensity ]"
                                 :style="'font-family: ' + getFontFamily(selectedFont) + '; min-height: ' + (totalPages * 297) + 'mm;'">
                        
                        {{-- Realistic Multi-Page Paper Gap & Divider (Visual pemisah lembar fisik seperti kertas cetak nyata) --}}
                        <template x-for="p in (totalPages - 1)" :key="p">
                            <div class="no-print absolute inset-x-[-1px] pointer-events-none z-20 -translate-y-1/2"
                                 :style="'top: ' + (p * 297) + 'mm'">
                                <div class="cv-page-break-bar flex h-7 w-full items-center justify-between gap-2 border-y border-neutral-200/90 bg-neutral-100/95 px-4 shadow-2xs transition-colors duration-200">
                                    <span class="cv-page-break-pill rounded-md border border-neutral-200 bg-white px-2 py-0.5 font-mono text-[9px] font-medium text-neutral-500 shadow-2xs transition-colors duration-200"
                                          x-text="(docLanguage === 'en' ? 'End of Page ' : 'Akhir Lembar ') + p"></span>
                                    <span class="cv-page-break-pill hidden rounded-full border border-neutral-200/80 bg-white/90 px-2.5 py-0.5 text-[8px] font-sans font-semibold uppercase tracking-[0.16em] text-neutral-400 sm:inline transition-colors duration-200"
                                          x-text="docLanguage === 'en' ? 'A4 PAGE BREAK' : 'PEMISAH HALAMAN A4'">
                                        Pemisah Halaman A4
                                    </span>
                                    <span class="cv-page-break-pill rounded-md border border-neutral-200 bg-white px-2 py-0.5 font-mono text-[9px] font-semibold text-neutral-700 shadow-2xs transition-colors duration-200"
                                          x-text="(docLanguage === 'en' ? 'Start of Page ' : 'Awal Lembar ') + (p + 1)"></span>
                                </div>
                            </div>
                        </template>

                    {{-- Template 1: The Classic Executive --}}
                    <template x-if="selectedTemplate === 'classic'">
                        <div data-template-id="classic">
                            @include('components.cv-templates.classic')
                        </div>
                    </template>

                    {{-- Template 2: Modern Minimalist --}}
                    <template x-if="selectedTemplate === 'modern'">
                        <div data-template-id="modern">
                            @include('components.cv-templates.modern')
                        </div>
                    </template>

                    {{-- Template 3: Tech & Engineering Specialist --}}
                    <template x-if="selectedTemplate === 'tech'">
                        <div data-template-id="tech">
                            @include('components.cv-templates.tech')
                        </div>
                    </template>

                    {{-- Template 4: Compact One-Pager --}}
                    <template x-if="selectedTemplate === 'compact'">
                        <div data-template-id="compact">
                            @include('components.cv-templates.compact')
                        </div>
                    </template>

                    {{-- Template 5: Academic & Ivy League --}}
                    <template x-if="selectedTemplate === 'academic'">
                        <div data-template-id="academic">
                            @include('components.cv-templates.academic')
                        </div>
                    </template>

                    {{-- Template 6: The Nordic Clean --}}
                    <template x-if="selectedTemplate === 'nordic'">
                        <div data-template-id="nordic">
                            @include('components.cv-templates.nordic')
                        </div>
                    </template>

                    {{-- Template 7: Finance & Wall Street Elite --}}
                    <template x-if="selectedTemplate === 'finance'">
                        <div data-template-id="finance">
                            @include('components.cv-templates.finance')
                        </div>
                    </template>

                    {{-- Template 8: Corporate Enterprise --}}
                    <template x-if="selectedTemplate === 'corporate'">
                        <div data-template-id="corporate">
                            @include('components.cv-templates.corporate')
                        </div>
                    </template>

                    {{-- Template 9: The Modern Two-Column (Dual Grid + Foto) --}}
                    <template x-if="selectedTemplate === 'dual'">
                        <div data-template-id="dual">
                            @include('components.cv-templates.dual')
                        </div>
                    </template>

                    {{-- Template 10: The Swiss International (Timeline / Margin-Date) --}}
                    <template x-if="selectedTemplate === 'swiss'">
                        <div data-template-id="swiss">
                            @include('components.cv-templates.swiss')
                        </div>
                    </template>

                    {{-- Template 11: The Bold Header (Modern Banner & Foto) --}}
                    <template x-if="selectedTemplate === 'bold'">
                        <div data-template-id="bold">
                            @include('components.cv-templates.bold')
                        </div>
                    </template>

                    {{-- Template 12: The Editorial / Modern Creative --}}
                    <template x-if="selectedTemplate === 'editorial'">
                        <div data-template-id="editorial">
                            @include('components.cv-templates.editorial')
                        </div>
                    </template>
                </div> {{-- Akhir #cv-sheet --}}
            </div> {{-- Akhir #cv-sheet-scaler --}}
        </div> {{-- Akhir .zoom-viewport --}}
            </section>
        </main>

        {{-- ================================================================= --}}
        {{-- MODAL: BANK KATA KERJA AKTIF (ACTION VERBS) --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="showActionVerbsModal" max-width="max-w-lg">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 px-5 py-4 sm:px-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 3L4 14h7l-1 7 9-11h-7l1-7z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-neutral-900">Kata Kerja Kuat (Action Verbs)</h3>
                        <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">Klik kata kerja untuk menyalin ke clipboard.</p>
                    </div>
                </div>
                <button type="button" @click="showActionVerbsModal = false" aria-label="Tutup modal kata kerja"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="custom-scrollbar flex-1 space-y-4 overflow-y-auto px-5 py-5 sm:px-6">
                <div>
                    <h4 class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Teknis &amp; Rekayasa</h4>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Designed' : 'Merancang')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Merancang (Designed)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Built' : 'Membangun')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Membangun (Built)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Developed' : 'Mengembangkan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengembangkan (Developed)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Optimized' : 'Mengoptimalkan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengoptimalkan (Optimized)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Integrated' : 'Mengintegrasikan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengintegrasikan (Integrated)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Automated' : 'Mengotomatisasi')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengotomatisasi (Automated)</button>
                    </div>
                </div>

                <div>
                    <h4 class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Kepemimpinan &amp; Manajemen</h4>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Led' : 'Memimpin')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Memimpin (Led)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Coordinated' : 'Mengoordinasikan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengoordinasikan (Coordinated)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Directed' : 'Mengarahkan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengarahkan (Directed)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Delegated' : 'Mendelegasikan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mendelegasikan (Delegated)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Mentored' : 'Membimbing')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Membimbing (Mentored)</button>
                    </div>
                </div>

                <div>
                    <h4 class="mb-2 text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Hasil &amp; Pertumbuhan</h4>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Increased' : 'Meningkatkan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Meningkatkan (Increased)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Reduced' : 'Mengurangi')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mengurangi (Reduced)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Maximized' : 'Memaksimalkan')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Memaksimalkan (Maximized)</button>
                        <button type="button" @click="copyActionVerb(docLanguage === 'en' ? 'Attained' : 'Mencapai')" class="rounded-lg border border-neutral-200 bg-neutral-50 px-2.5 py-1.5 text-[11px] font-medium text-neutral-700 hover:border-neutral-400 hover:bg-white hover:text-neutral-900 cursor-pointer transition-colors">Mencapai (Attained)</button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:justify-between sm:px-6">
                <span class="hidden text-[11px] text-neutral-400 sm:inline">Awali setiap poin dengan kata kerja aktif.</span>
                <button type="button" @click="showActionVerbsModal = false"
                        class="h-8 rounded-lg bg-neutral-900 px-3.5 text-[11px] font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer">
                    Tutup
                </button>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- MODAL: AUDIT KELAYAKAN ATS & CHECKLIST REKOMENDASI --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="showAtsAuditModal" max-width="max-w-xl">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 px-5 py-4 sm:px-6">
                <div class="flex items-start gap-3">
                    <div class="flex h-11 w-11 shrink-0 flex-col items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50">
                        <span class="text-sm font-bold leading-none text-neutral-900" x-text="atsScore"></span>
                        <span class="mt-1 text-[8px] font-semibold uppercase tracking-wider text-neutral-400">Skor</span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold text-neutral-900">Audit Skor ATS</h3>
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-neutral-200 bg-neutral-50 px-2 py-0.5 text-[10px] font-medium text-neutral-600">
                                <span class="h-1.5 w-1.5 rounded-full" :class="atsBadge.bg"></span>
                                <span x-text="atsBadge.label"></span>
                            </span>
                        </div>
                        <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">Pemeriksaan struktur dokumen, kelengkapan kontak, dan kata kerja aktif.</p>
                    </div>
                </div>
                <button type="button" @click="showAtsAuditModal = false" aria-label="Tutup audit ATS"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="border-b border-neutral-100 bg-neutral-50/70 px-5 py-2 sm:px-6">
                <div class="grid grid-cols-2 gap-1 rounded-lg bg-neutral-200/70 p-0.5">
                    <button type="button" @click="atsModalTab = 'audit'"
                            :aria-pressed="atsModalTab === 'audit'"
                            :class="atsModalTab === 'audit' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                            class="rounded-md py-1.5 text-[11px] transition-all cursor-pointer">
                        Checklist ATS
                    </button>
                    <button type="button" @click="atsModalTab = 'matcher'"
                            :aria-pressed="atsModalTab === 'matcher'"
                            :class="atsModalTab === 'matcher' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                            class="rounded-md py-1.5 text-[11px] transition-all cursor-pointer">
                        Cocokkan Lowongan (JD)
                    </button>
                </div>
            </div>

            <div x-show="atsModalTab === 'audit'" class="custom-scrollbar flex-1 space-y-3 overflow-y-auto px-5 py-5 sm:px-6">
                <template x-for="(cat, cIdx) in atsAudit.categories" :key="cIdx">
                    <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
                        <div class="border-b border-neutral-100 bg-neutral-50/70 px-4 py-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-semibold text-neutral-800" x-text="cat.name"></span>
                                <span class="font-mono text-[10px] font-medium text-neutral-500" x-text="cat.earned + ' / ' + cat.max + ' poin'"></span>
                            </div>
                            <div class="mt-2 h-1 w-full overflow-hidden rounded-full bg-neutral-200/80">
                                <div class="h-full rounded-full transition-all duration-300"
                                     :class="cat.pct >= 100 ? 'bg-emerald-500' : 'bg-neutral-900'"
                                     :style="'width: ' + cat.pct + '%'"></div>
                            </div>
                        </div>

                        <div class="divide-y divide-neutral-100">
                            <template x-for="(item, iIdx) in cat.items" :key="iIdx">
                                <div class="flex items-start justify-between gap-3 px-4 py-2.5">
                                    <div class="flex min-w-0 items-start gap-2.5">
                                        <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded-full border"
                                              :class="item.passed ? 'border-emerald-200 bg-emerald-50 text-emerald-600' : 'border-neutral-200 bg-neutral-50 text-neutral-400'">
                                            <svg x-show="item.passed" class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <svg x-show="!item.passed" class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 12h14" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <span class="block text-xs font-medium text-neutral-800" x-text="item.title"></span>
                                            <span class="mt-0.5 block text-[11px] leading-relaxed text-neutral-400" x-text="item.tip"></span>
                                        </div>
                                    </div>

                                    <template x-if="!item.passed">
                                        <button type="button" @click="jumpToSection(item.section)"
                                                class="shrink-0 rounded-md border border-neutral-200 bg-white px-2 py-1 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer">
                                            Perbaiki
                                        </button>
                                    </template>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="atsModalTab === 'matcher'" x-cloak class="custom-scrollbar flex-1 space-y-4 overflow-y-auto px-5 py-5 sm:px-6">
                <div class="space-y-2">
                    <label for="jd-matcher-input" class="block text-xs font-semibold text-neutral-800">Tempel Deskripsi Lowongan Kerja</label>
                    <textarea id="jd-matcher-input" x-model="jobDescriptionText" rows="5"
                              placeholder="Tempel kualifikasi atau job description dari loker yang ingin kamu lamar..."
                              class="w-full resize-y rounded-xl border border-neutral-200 bg-white p-3 text-xs leading-relaxed text-neutral-800 placeholder:text-neutral-400 focus:border-neutral-900 focus:ring-2 focus:ring-neutral-900/5"></textarea>
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[10px] text-neutral-400">Analisis berjalan 100% di browser tanpa mengirim data ke server.</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="clearKeywordMatch()" x-show="jobDescriptionText || keywordMatchResult"
                                    class="h-8 rounded-lg border border-neutral-200 bg-white px-2.5 text-[11px] font-medium text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer">
                                Bersihkan
                            </button>
                            <button type="button" @click="runKeywordMatch()"
                                    class="h-8 rounded-lg bg-neutral-900 px-3 text-[11px] font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 cursor-pointer">
                                Analisis Kata Kunci
                            </button>
                        </div>
                    </div>
                </div>

                <template x-if="keywordMatchResult">
                    <div class="space-y-4">
                        <div class="rounded-xl border border-neutral-200 bg-neutral-50/70 p-4">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-neutral-800">Tingkat Kecocokan Kata Kunci</p>
                                    <p class="mt-0.5 text-[11px] text-neutral-500"
                                       x-text="keywordMatchResult.matched.length + ' dari ' + keywordMatchResult.total + ' kata kunci ditemukan di CV kamu.'"></p>
                                </div>
                                <span class="font-mono text-lg font-bold"
                                      :class="keywordMatchResult.matchPercent >= 70 ? 'text-emerald-600' : (keywordMatchResult.matchPercent >= 40 ? 'text-amber-600' : 'text-rose-600')"
                                      x-text="keywordMatchResult.matchPercent + '%'"></span>
                            </div>
                            <div class="mt-2.5 h-1.5 w-full overflow-hidden rounded-full bg-neutral-200">
                                <div class="h-full rounded-full transition-all duration-300"
                                     :class="keywordMatchResult.matchPercent >= 70 ? 'bg-emerald-500' : (keywordMatchResult.matchPercent >= 40 ? 'bg-amber-500' : 'bg-rose-500')"
                                     :style="'width: ' + keywordMatchResult.matchPercent + '%'"></div>
                            </div>
                        </div>

                        <div x-show="keywordMatchResult.missing.length > 0" class="space-y-2">
                            <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-500">
                                Belum Ada di CV (<span x-text="keywordMatchResult.missing.length"></span>)
                            </h4>
                            <p class="text-[11px] text-neutral-400">Klik tanda <strong>+</strong> untuk menambahkan langsung ke kategori keahlian pertama (hanya jika memang kamu kuasai).</p>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="kw in keywordMatchResult.missing" :key="'miss-' + kw">
                                    <button type="button" @click="addMissingKeywordToSkills(kw)"
                                            class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-medium text-amber-800 transition-colors hover:border-amber-300 hover:bg-amber-100 cursor-pointer"
                                            title="Tambah ke Keahlian">
                                        <span class="font-bold text-amber-600">+</span>
                                        <span x-text="kw"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div x-show="keywordMatchResult.matched.length > 0" class="space-y-2">
                            <h4 class="text-[10px] font-semibold uppercase tracking-wider text-neutral-500">
                                Sudah Cocok di CV (<span x-text="keywordMatchResult.matched.length"></span>)
                            </h4>
                            <div class="flex flex-wrap gap-1.5">
                                <template x-for="kw in keywordMatchResult.matched" :key="'hit-' + kw">
                                    <span class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[11px] font-medium text-emerald-700">
                                        <span>✓</span>
                                        <span x-text="kw"></span>
                                    </span>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:px-6">
                <span class="text-[11px] text-neutral-400">Target skor minimal yang disarankan: <strong class="font-semibold text-neutral-600">80%+</strong>.</span>
                <button type="button" @click="showAtsAuditModal = false"
                        class="h-8 shrink-0 rounded-lg bg-neutral-900 px-3.5 text-[11px] font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer">
                    Selesai
                </button>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- MODAL: PANDUAN UNDUH PDF BERSIH STANDAR ATS --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="showPrintGuideModal" max-width="max-w-lg">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 px-5 py-4 sm:px-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3h7l5 5v13H7V3zm7 0v5h5M9 13h6M9 17h6" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-sm font-semibold text-neutral-900">Tips Unduh PDF Bersih Standar ATS</h3>
                        <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">Hilangkan tanggal, jam, judul &amp; URL halaman secara permanen.</p>
                    </div>
                </div>
                <button type="button" @click="showPrintGuideModal = false" aria-label="Tutup panduan cetak"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="custom-scrollbar flex-1 space-y-4 overflow-y-auto px-5 py-5 sm:px-6">
                <div class="overflow-hidden rounded-xl border border-neutral-200 bg-white">
                    <div class="flex items-center gap-2.5 border-b border-neutral-100 bg-neutral-50/70 px-4 py-3">
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-neutral-900 text-[10px] font-bold text-white">1</span>
                        <span class="text-xs font-semibold text-neutral-800">Saat dialog cetak browser terbuka</span>
                    </div>
                    <div class="space-y-3 px-4 py-4 text-xs leading-relaxed text-neutral-600">
                        <p>Pilih tujuan <strong class="font-semibold text-neutral-800">Simpan sebagai PDF (Save as PDF)</strong>.</p>
                        <p>Buka menu <strong class="font-semibold text-neutral-800">Setelan lainnya (More settings)</strong>, lalu hilangkan centang opsi berikut:</p>
                        <div class="flex items-start gap-2.5 rounded-lg border border-neutral-200 bg-neutral-50 px-3 py-2.5">
                            <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded border border-rose-200 bg-white text-rose-500">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </span>
                            <span class="min-w-0">
                                <strong class="block text-[11px] font-semibold text-neutral-800">Hapus centang pada opsi "Header dan footer"</strong>
                                <span class="mt-0.5 block text-[11px] leading-relaxed text-neutral-500">Agar tanggal, URL, dan nomor halaman tidak ikut tercetak.</span>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex items-start gap-2.5 rounded-xl border border-neutral-200 bg-neutral-50/80 px-3.5 py-3 text-[11px] leading-relaxed text-neutral-600">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-neutral-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p><strong class="font-semibold text-neutral-800">Penting:</strong> Google Chrome dan Edge akan <strong class="font-semibold text-neutral-800">mengingat setelan ini</strong>. Pada unduhan berikutnya, PDF Anda otomatis bersih tanpa tanggal, judul, atau URL halaman.</p>
                </div>

                <label for="dontShowPrintGuideCheckbox" class="flex cursor-pointer items-start gap-2.5 rounded-lg px-0.5 py-0.5">
                    <input type="checkbox" id="dontShowPrintGuideCheckbox"
                           :checked="dontShowPrintGuide"
                           @change="toggleDontShowPrintGuide()"
                           class="mt-0.5 h-4 w-4 cursor-pointer rounded border-neutral-300 accent-neutral-900">
                    <span class="text-[11px] leading-relaxed text-neutral-600">Jangan tampilkan tips ini lagi (langsung buka dialog cetak)</span>
                </label>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:px-6">
                <button type="button" @click="showPrintGuideModal = false"
                        class="h-8 rounded-lg px-3 text-[11px] font-medium text-neutral-600 transition-colors hover:bg-neutral-200/60 hover:text-neutral-900 cursor-pointer">
                    Batal
                </button>
                <button type="button" @click="showPrintGuideModal = false; printCv()"
                        class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-neutral-900 px-3.5 text-[11px] font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-5a2 2 0 012-2h14a2 2 0 012 2v5a1 1 0 01-1 1h-2M6 14h12v7H6v-7z" />
                    </svg>
                    <span>Lanjutkan Cetak / Unduh PDF</span>
                </button>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- MODAL: REVIEW SARAN KOREKSI LOKAL / AI (HYBRID) --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="refine.open" max-width="max-w-3xl" close="closeRefineModal()">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 px-5 py-4 sm:px-6">
                <div class="flex min-w-0 items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z" />
                        </svg>
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="text-sm font-semibold text-neutral-900" x-text="refine.scopeLabel || 'Review Koreksi'"></h3>
                            <span class="inline-flex items-center rounded-full border border-neutral-200 bg-neutral-50 px-2 py-0.5 text-[10px] font-medium text-neutral-600"
                                  x-text="refine.mode === 'ai' ? 'Cloudflare Workers AI' : 'Lokal · Hunspell'"></span>
                        </div>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-neutral-500">Tinjau setiap perubahan sebelum diterapkan ke CV.</p>
                    </div>
                </div>
                <button type="button" @click="closeRefineModal()" :disabled="refine.loading" aria-label="Tutup review koreksi"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="custom-scrollbar flex-1 space-y-4 overflow-y-auto px-5 py-4 sm:px-6">
                <div class="rounded-lg border border-neutral-200 bg-neutral-50/70 px-3 py-2.5 text-[11px] leading-relaxed text-neutral-500">
                    <template x-if="refine.mode === 'ai'">
                        <span>Hanya field yang dipilih yang dikirim ke Cloudflare Workers AI untuk dikoreksi. BikinCV tidak menyimpan teks CV di server, dan saran tidak diterapkan tanpa persetujuanmu.</span>
                    </template>
                    <template x-if="refine.mode !== 'ai'">
                        <span>Koreksi ejaan dikerjakan lokal di server BikinCV dengan Hunspell + aturan PHP, tanpa memanggil AI dan tanpa memakai kuota.</span>
                    </template>
                </div>

                <div x-show="refine.loading" class="flex flex-col items-center justify-center gap-3 py-10 text-center">
                    <svg class="h-6 w-6 animate-spin text-neutral-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <div>
                        <p class="text-xs font-semibold text-neutral-900" x-text="refine.mode === 'ai' ? 'Menyiapkan saran koreksi AI...' : 'Merapikan typo dan format...'"></p>
                        <p class="mt-1 text-[11px] text-neutral-500" x-text="refine.mode === 'ai' ? 'Teks terpilih sedang diproses. Jangan tutup jendela ini.' : 'Proses lokal berlangsung cepat tanpa kuota AI.'"></p>
                    </div>
                </div>

                <div x-show="!refine.loading && refine.error" class="flex items-start gap-2.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-3 text-[11px] leading-relaxed text-rose-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span x-text="refine.error"></span>
                </div>

                <div x-show="!refine.loading && !refine.error && refineTotalSuggestions() === 0" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-neutral-200 bg-neutral-50/70 px-5 py-9 text-center">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border border-emerald-200 bg-emerald-50 text-emerald-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    <p class="text-xs font-semibold text-neutral-800">Tidak ada perubahan</p>
                    <p class="max-w-md text-[11px] leading-relaxed text-neutral-500" x-text="refine.statusMessage || 'Tidak ada perubahan yang disarankan untuk teks ini.'"></p>
                </div>

                <div x-show="!refine.loading && refineTotalSuggestions() > 0" class="space-y-4">
                    <template x-for="target in refine.responseTargets" :key="target.key">
                        <div x-show="refineTargetHasSuggestions(target)" class="space-y-2">
                            <div class="flex items-center gap-2">
                                <span class="h-1.5 w-1.5 rounded-full bg-neutral-400"></span>
                                <h4 class="text-[11px] font-semibold text-neutral-700" x-text="refineTargetLabel(target.key)"></h4>
                            </div>

                            <template x-for="(segment, segIdx) in target.segments" :key="target.key + ':' + (segment.id || ('fixed-' + segIdx))">
                                <div x-show="segment.type === 'suggestion'" class="rounded-xl border border-neutral-200 bg-white p-3.5 shadow-2xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex items-center rounded-full border px-2 py-0.5 text-[10px] font-semibold"
                                                  :class="segment.source === 'hunspell' ? 'border-teal-200 bg-teal-50 text-teal-700' : (segment.source === 'local' ? 'border-sky-200 bg-sky-50 text-sky-700' : 'border-neutral-200 bg-neutral-50 text-neutral-700')"
                                                  x-text="refineKindLabel(segment)"></span>
                                            <span class="text-[10px] text-neutral-400"
                                                  x-text="refineDecisionFor(segment.id) === 'accepted' ? 'Disetujui' : (refineDecisionFor(segment.id) === 'rejected' ? 'Ditolak' : 'Belum dipilih')"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" @click="setRefineDecision(segment.id, 'accepted')"
                                                    :aria-pressed="refineDecisionFor(segment.id) === 'accepted'"
                                                    class="inline-flex h-7 items-center gap-1 rounded-md border px-2.5 text-[10px] font-semibold transition-colors cursor-pointer"
                                                    :class="refineDecisionFor(segment.id) === 'accepted' ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-neutral-200 bg-white text-neutral-500 hover:bg-neutral-50 hover:text-neutral-900'">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Setuju
                                            </button>
                                            <button type="button" @click="setRefineDecision(segment.id, 'rejected')"
                                                    :aria-pressed="refineDecisionFor(segment.id) === 'rejected'"
                                                    class="inline-flex h-7 items-center gap-1 rounded-md border px-2.5 text-[10px] font-semibold transition-colors cursor-pointer"
                                                    :class="refineDecisionFor(segment.id) === 'rejected' ? 'border-rose-300 bg-rose-50 text-rose-700' : 'border-neutral-200 bg-white text-neutral-500 hover:bg-neutral-50 hover:text-neutral-900'">
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                                Tolak
                                            </button>
                                        </div>
                                    </div>

                                    <div class="mt-2.5 whitespace-pre-wrap rounded-lg border border-neutral-100 bg-neutral-50/70 px-3 py-2.5 text-xs leading-relaxed text-neutral-600">
                                        <template x-for="(part, pIdx) in segment.diff" :key="pIdx">
                                            <span x-text="part.text"
                                                  :class="part.type === 'del' ? 'bg-rose-50 text-rose-700 line-through decoration-rose-300' : (part.type === 'ins' ? 'rounded bg-emerald-50 text-emerald-800 no-underline' : '')"></span>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <div x-show="!refine.loading" class="border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:px-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0 space-y-1">
                        <p class="text-[10px] text-neutral-500"
                           x-show="refineTotalSuggestions() > 0"
                           x-text="refineAcceptedCount() + ' disetujui · ' + refinePendingCount() + ' menunggu · ' + refineRejectedCount() + ' ditolak'"></p>
                        <p class="text-[10px] text-neutral-500"
                           x-show="refine.mode === 'ai' && refine.quota"
                           x-text="refine.quota ? ('Sisa kuota gratis: ' + refine.quota.remaining.chars + ' karakter · Reset ' + refine.quota.reset_label) : ''"></p>
                        <p class="text-[10px] text-neutral-400" x-show="refine.mode !== 'ai'">Hunspell lokal · tidak memakai kuota AI.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="acceptAllRefineSuggestions()"
                                x-show="refineTotalSuggestions() > 0"
                                class="h-8 rounded-lg border border-neutral-200 bg-white px-2.5 text-[10px] font-semibold text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer">
                            Setujui Semua
                        </button>
                        <button type="button" @click="rejectAllRefineSuggestions()"
                                x-show="refineTotalSuggestions() > 0"
                                class="h-8 rounded-lg border border-neutral-200 bg-white px-2.5 text-[10px] font-semibold text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer">
                            Tolak Semua
                        </button>
                        <button type="button" @click="closeRefineModal()"
                                class="h-8 rounded-lg px-2.5 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-neutral-200/60 hover:text-neutral-900 cursor-pointer">
                            Tutup
                        </button>
                        <button type="button" @click="applyRefineChanges()"
                                x-show="refineTotalSuggestions() > 0"
                                :disabled="refineAcceptedCount() === 0"
                                class="h-8 rounded-lg bg-neutral-900 px-3.5 text-[10px] font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-40 cursor-pointer">
                            Terapkan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- MODAL: KELOLA DRAFT CV (MULTI-DRAFT LOCALSTORAGE) --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="showDraftsModal" max-width="max-w-lg" close="closeDraftsModal()">
            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 px-5 py-4 sm:px-6">
                <div class="flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-neutral-200 bg-neutral-50 text-neutral-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z" />
                        </svg>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-semibold text-neutral-900">Kelola Draft CV</h3>
                            <span class="rounded-full border border-neutral-200 bg-neutral-100 px-2 py-0.5 font-mono text-[10px] font-semibold text-neutral-600"
                                  x-text="`${drafts.length} / 15`"></span>
                        </div>
                        <p class="mt-0.5 text-xs leading-relaxed text-neutral-500">Simpan beberapa versi CV di browser ini untuk posisi berbeda.</p>
                    </div>
                </div>
                <button type="button" @click="cancelRenameDraft(); showDraftsModal = false" aria-label="Tutup kelola draft"
                        class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-neutral-400 transition-colors hover:bg-neutral-100 hover:text-neutral-700 cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="custom-scrollbar flex-1 space-y-2 overflow-y-auto px-5 py-4 sm:px-6">
                <div x-show="getSortedDrafts().length === 0" x-cloak
                     class="rounded-xl border border-dashed border-neutral-200 bg-neutral-50/70 px-4 py-8 text-center">
                    <p class="text-xs font-medium text-neutral-600">Belum ada draft tersimpan di browser ini.</p>
                    <p class="mt-1 text-[11px] text-neutral-400">Klik tombol + Draft Baru di bawah untuk mulai membuat CV.</p>
                </div>

                <template x-for="draft in getSortedDrafts()" :key="draft.id">
                    <div class="rounded-xl border p-3 transition-colors"
                         :class="draft.id === activeDraftId ? 'border-neutral-900 bg-neutral-50/80 shadow-2xs' : 'border-neutral-200 bg-white hover:border-neutral-300'">
                        <template x-if="editingDraftId === draft.id">
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text"
                                       data-draft-rename-input
                                       x-model="editingDraftTitle"
                                       @keydown.enter.prevent="commitRenameDraft()"
                                       @keydown.escape.stop.prevent="cancelRenameDraft()"
                                       placeholder="Nama draft CV"
                                       class="h-8 min-w-0 flex-1 rounded-lg border border-neutral-300 bg-white px-2.5 text-xs font-medium text-neutral-900 outline-none transition-colors focus:border-neutral-900" />
                                <div class="flex shrink-0 items-center gap-1">
                                    <button type="button" @click="commitRenameDraft()"
                                            class="h-8 rounded-lg bg-neutral-900 px-2.5 text-[10px] font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer">
                                        Simpan
                                    </button>
                                    <button type="button" @click="cancelRenameDraft()"
                                            class="h-8 rounded-lg border border-neutral-200 bg-white px-2.5 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-neutral-100 cursor-pointer">
                                        Batal
                                    </button>
                                </div>
                            </div>
                        </template>

                        <template x-if="editingDraftId !== draft.id">
                            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-start sm:justify-between sm:gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="truncate text-xs font-semibold text-neutral-900" x-text="draft.title || 'Resume Saya'"></span>
                                        <span x-show="draft.id === activeDraftId"
                                              class="rounded-full bg-neutral-900 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wider text-white">Aktif</span>
                                        <span class="rounded bg-neutral-100 px-1.5 py-0.5 font-mono text-[9px] uppercase text-neutral-500"
                                              x-text="(draft.docLanguage || 'id')"></span>
                                    </div>
                                    <div class="mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[10px] text-neutral-500">
                                        <template x-if="draft.cv?.personal?.fullName">
                                            <span class="font-medium text-neutral-600" x-text="draft.cv.personal.fullName"></span>
                                        </template>
                                        <template x-if="draft.cv?.personal?.fullName">
                                            <span class="text-neutral-300">·</span>
                                        </template>
                                        <span x-text="templateLabel(draft.selectedTemplate)"></span>
                                        <span class="text-neutral-300">·</span>
                                        <span class="text-neutral-400" x-text="formatDraftTimestamp(draft.updatedAt)"></span>
                                    </div>
                                </div>

                                <div class="flex shrink-0 flex-wrap items-center gap-1">
                                    <button type="button" x-show="draft.id !== activeDraftId" @click="switchDraft(draft.id)"
                                            class="h-7 rounded-md border border-neutral-900 bg-neutral-900 px-2 text-[10px] font-semibold text-white transition-colors hover:bg-neutral-800 cursor-pointer">
                                        Buka
                                    </button>
                                    <button type="button" @click="startRenameDraft(draft)"
                                            class="h-7 rounded-md border border-neutral-200 bg-white px-2 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-neutral-100 hover:text-neutral-900 cursor-pointer">
                                        Ubah
                                    </button>
                                    <button type="button" @click="duplicateDraft(draft.id)"
                                            class="h-7 rounded-md border border-neutral-200 bg-white px-2 text-[10px] font-medium text-neutral-600 transition-colors hover:bg-neutral-100 hover:text-neutral-900 cursor-pointer">
                                        Duplikat
                                    </button>
                                    <button type="button" @click="deleteDraft(draft.id)" :disabled="drafts.length <= 1"
                                            class="h-7 rounded-md border border-neutral-200 bg-white px-2 text-[10px] font-medium text-neutral-400 transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-600 disabled:cursor-not-allowed disabled:opacity-35 cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:px-6">
                <button type="button" @click="duplicateDraft()"
                        class="h-8 rounded-lg border border-neutral-200 bg-white px-3 text-[11px] font-semibold text-neutral-700 transition-colors hover:bg-neutral-100 cursor-pointer">
                    + Duplikat Aktif
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" @click="createNewDraft()"
                            class="h-8 rounded-lg bg-neutral-900 px-3.5 text-[11px] font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 cursor-pointer">
                        + Draft Baru
                    </button>
                </div>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- MODAL: KONFIRMASI AKSI CUSTOM --}}
        {{-- ================================================================= --}}
        <x-cv-modal show="confirmDialog.open" max-width="max-w-md" close="cancelConfirm()">
            <div class="p-5 sm:p-6">
                <div class="flex items-start gap-3.5">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border"
                          :class="confirmDialog.tone === 'danger' ? 'border-rose-200 bg-rose-50 text-rose-600' : 'border-neutral-200 bg-neutral-50 text-neutral-700'">
                        <svg x-show="confirmDialog.tone === 'danger'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                        </svg>
                        <svg x-show="confirmDialog.tone !== 'danger'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div class="min-w-0 pt-0.5">
                        <h3 class="text-sm font-semibold text-neutral-900" x-text="confirmDialog.title"></h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-neutral-500" x-text="confirmDialog.message"></p>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 border-t border-neutral-100 bg-neutral-50/70 px-5 py-3.5 sm:px-6">
                <button type="button" @click="cancelConfirm()"
                        class="h-8 rounded-lg border border-neutral-200 bg-white px-3 text-[11px] font-medium text-neutral-600 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer"
                        x-text="confirmDialog.cancelText"></button>
                <button type="button" @click="acceptConfirm()"
                        :class="confirmDialog.tone === 'danger' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-neutral-900 hover:bg-neutral-800'"
                        class="h-8 rounded-lg px-3.5 text-[11px] font-semibold text-white shadow-xs transition-colors cursor-pointer"
                        x-text="confirmDialog.confirmText"></button>
            </div>
        </x-cv-modal>

        {{-- ================================================================= --}}
        {{-- NOTIFIKASI TOAST --}}
        {{-- ================================================================= --}}
        <div class="no-print pointer-events-none fixed right-4 top-4 z-[80] flex w-[calc(100vw-2rem)] max-w-sm flex-col gap-2 sm:right-5 sm:top-5" aria-live="polite">
            <template x-for="toast in toasts" :key="toast.id">
                <div x-transition.opacity.duration.150ms
                     class="relative overflow-hidden pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-3.5 shadow-lg shadow-neutral-950/10"
                     :class="toast.tone === 'success' ? 'border-emerald-200/80' : (toast.tone === 'error' ? 'border-rose-200/80' : (toast.tone === 'warning' ? 'border-amber-200/80' : 'border-neutral-200'))">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border"
                          :class="toast.tone === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-600' : (toast.tone === 'error' ? 'border-rose-200 bg-rose-50 text-rose-600' : (toast.tone === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-600' : 'border-neutral-200 bg-neutral-50 text-neutral-600'))">
                        <svg x-show="toast.tone === 'success'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" />
                        </svg>
                        <svg x-show="toast.tone === 'error'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <svg x-show="toast.tone === 'warning'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                        </svg>
                        <svg x-show="toast.tone === 'info'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11v5m0-8h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1 pt-0.5">
                        <p class="text-xs font-semibold text-neutral-900" x-text="toast.title"></p>
                        <p class="mt-0.5 text-[11px] leading-relaxed text-neutral-500" x-text="toast.message"></p>
                        <button type="button" x-show="toast.action" @click="runToastAction(toast)"
                                class="mt-1.5 inline-flex items-center rounded-md border border-neutral-200 bg-white px-2 py-1 text-[10px] font-semibold text-neutral-700 transition-colors hover:bg-neutral-50 hover:text-neutral-900 cursor-pointer"
                                x-text="toast.action ? toast.action.label : ''"></button>
                    </div>
                    <button type="button" @click="dismissToast(toast.id)"
                            class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-neutral-300 transition-colors hover:bg-neutral-100 hover:text-neutral-600 cursor-pointer"
                            aria-label="Tutup notifikasi">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                    <span class="toast-progress-bar absolute inset-x-0 bottom-0 h-0.5"
                          :class="toast.tone === 'success' ? 'bg-emerald-500/80' : (toast.tone === 'error' ? 'bg-rose-500/80' : (toast.tone === 'warning' ? 'bg-amber-500/80' : 'bg-neutral-900/60'))"
                          :style="'animation-duration: ' + (toast.duration || 4200) + 'ms'"></span>
                </div>
            </template>
        </div>

        {{-- ================================================================= --}}
        {{-- MOBILE STICKY BOTTOM SWITCH BAR --}}
        {{-- ================================================================= --}}
        <div class="mobile-tab-bar no-print lg:hidden fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-2 border-t border-neutral-200/90 bg-white/95 px-3 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] shadow-[0_-8px_24px_-16px_rgba(0,0,0,0.25)] backdrop-blur-xs">
            <div class="grid flex-1 grid-cols-2 gap-0.5 rounded-xl bg-neutral-100 p-1">
                <button type="button" @click="mobileTab = 'form'"
                        :aria-pressed="mobileTab === 'form'"
                        :class="mobileTab === 'form' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg py-2 text-[11px] transition-all cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM8 9h8M8 13h8M8 17h5" />
                    </svg>
                    Editor Form
                </button>
                <button type="button" @click="mobileTab = 'preview'"
                        :aria-pressed="mobileTab === 'preview'"
                        :class="mobileTab === 'preview' ? 'bg-white text-neutral-900 font-semibold shadow-2xs' : 'text-neutral-500 font-medium hover:text-neutral-700'"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg py-2 text-[11px] transition-all cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12zm10 3a3 3 0 100-6 3 3 0 000 6z" />
                    </svg>
                    Pratinjau A4
                </button>
            </div>

            <button type="button" @click="triggerDownloadPdf()"
                    class="inline-flex h-9 shrink-0 items-center justify-center gap-1.5 rounded-xl bg-neutral-900 px-3.5 text-[11px] font-semibold text-white shadow-xs transition-colors hover:bg-neutral-800 cursor-pointer">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-5a2 2 0 012-2h14a2 2 0 012 2v5a1 1 0 01-1 1h-2M6 14h12v7H6v-7z" />
                </svg>
                <span>Cetak</span>
            </button>
        </div>

    </div>
</x-layouts.app>
