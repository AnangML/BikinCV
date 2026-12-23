{{-- Template 13: The Harvard / Jake's ATS (Pure LaTeX-Inspired Global Standard) --}}
<div class="cv-template-body text-black leading-snug">
    {{-- Header: Centered Classic LaTeX Masthead with Optional Photo --}}
    <header class="pb-2.5 mb-3.5 text-center">
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3.5">
            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <img :src="cv.personal.photo" alt="Foto Profil"
                         class="object-cover border border-black/20"
                         :style="getPhotoStyle()">
                </div>
            </template>

            <div class="min-w-0">
                <h1 class="text-2xl sm:text-[26px] font-bold tracking-tight leading-tight"
                    :style="'color: ' + accentColor"
                    x-text="cv.personal.fullName || 'NAMA LENGKAP'"></h1>

                <template x-if="cv.personal.jobTitle">
                    <p class="text-xs font-medium tracking-wide text-neutral-700 mt-0.5"
                       x-text="cv.personal.jobTitle"></p>
                </template>

                <div class="mt-1.5 flex flex-wrap items-center justify-center gap-y-0.5 text-[10.5px] text-neutral-800"
                     x-show="cv.personal.location || cv.personal.phone || cv.personal.email || cv.personal.linkedin || cv.personal.github || cv.personal.website">
                    <template x-for="(item, idx) in [cv.personal.location, cv.personal.phone, cv.personal.email, cv.personal.linkedin, cv.personal.github, cv.personal.website].filter(v => v && String(v).trim().length > 0)" :key="idx">
                        <span class="inline-flex items-center">
                            <span x-show="idx > 0" class="mx-1.5 text-neutral-400">|</span>
                            <span x-text="item"></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </header>

    {{-- Seksi: Ringkasan Profil --}}
    <div class="cv-section-slot" data-cv-section="summary">
        <template x-if="cv.personal.summary">
            <section class="mb-3.5 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('summary')"></h2>
                <p class="text-xs text-neutral-900 leading-relaxed text-justify" x-text="cv.personal.summary"></p>
            </section>
        </template>
    </div>

    {{-- Seksi: Riwayat Pendidikan --}}
    <div class="cv-section-slot" data-cv-section="education">
        <template x-if="cv.educations && cv.educations.length > 0">
            <section class="mb-3.5">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('education')"></h2>
                <div class="space-y-2">
                    <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                        <template x-if="edu.institution || edu.degree">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="font-bold text-xs text-black" x-text="edu.institution"></span>
                                    <template x-if="edu.location">
                                        <span class="text-[11px] text-neutral-800 text-right shrink-0" x-text="edu.location"></span>
                                    </template>
                                </div>
                                <div class="flex items-baseline justify-between gap-3 text-[11px] italic text-neutral-800">
                                    <span>
                                        <span x-text="edu.degree"></span>
                                        <template x-if="edu.gpa">
                                            <span class="not-italic font-medium text-neutral-700" x-text="' — ' + t('gpa') + ': ' + edu.gpa"></span>
                                        </template>
                                    </span>
                                    <template x-if="edu.startDate || edu.endDate">
                                        <span class="whitespace-nowrap shrink-0" x-text="formatDateRange(edu.startDate, edu.endDate)"></span>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Pengalaman Kerja --}}
    <div class="cv-section-slot" data-cv-section="experience">
        <template x-if="cv.experiences && cv.experiences.length > 0">
            <section class="mb-3.5">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('experience')"></h2>
                <div class="space-y-2.5">
                    <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                        <template x-if="exp.position || exp.company">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="font-bold text-xs text-black" x-text="exp.position || 'Jabatan'"></span>
                                    <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                        <span class="text-[11px] text-neutral-900 whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></span>
                                    </template>
                                </div>
                                <div class="flex items-baseline justify-between gap-3 text-[11px] italic text-neutral-800 mb-1">
                                    <span x-text="exp.company || 'Nama Perusahaan'"></span>
                                    <span x-text="exp.location"></span>
                                </div>
                                <ul class="list-disc list-outside ml-4 space-y-0.5 text-xs text-neutral-900">
                                    <template x-for="(bullet, bIdx) in exp.bullets" :key="bIdx">
                                        <template x-if="bullet && bullet.trim().length > 0">
                                            <li class="pl-0.5 leading-snug" x-text="bullet"></li>
                                        </template>
                                    </template>
                                </ul>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Proyek Portofolio --}}
    <div class="cv-section-slot" data-cv-section="projects">
        <template x-if="cv.projects && cv.projects.length > 0">
            <section class="mb-3.5">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('projects')"></h2>
                <div class="space-y-2">
                    <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                        <template x-if="proj.name">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="text-xs">
                                        <strong class="font-bold text-black" x-text="proj.name"></strong>
                                        <template x-if="proj.role">
                                            <span class="italic text-neutral-800" x-text="' | ' + proj.role"></span>
                                        </template>
                                    </span>
                                    <template x-if="proj.link">
                                        <span class="text-[10.5px] font-mono text-neutral-700 shrink-0" x-text="proj.link"></span>
                                    </template>
                                </div>
                                <p class="text-xs text-neutral-900 leading-snug mt-0.5" x-text="proj.description"></p>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Keahlian & Keterampilan --}}
    <div class="cv-section-slot" data-cv-section="skills">
        <template x-if="hasVisibleSkills">
            <section class="mb-3.5 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('skills')"></h2>
                <div class="space-y-1 text-xs text-neutral-900">
                    <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                        <div>
                            <strong class="font-bold text-black" x-text="skillCategoryTitle(category) + ': '"></strong>
                            <span x-text="category.items.join(', ')"></span>
                        </div>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Sertifikasi & Lisensi --}}
    <div class="cv-section-slot" data-cv-section="certifications">
        <template x-if="cv.certifications && cv.certifications.length > 0">
            <section class="mb-3.5 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('certifications')"></h2>
                <div class="space-y-1 text-xs text-neutral-900">
                    <template x-for="(cert, certIdx) in cv.certifications" :key="cert.id || certIdx">
                        <template x-if="cert.name">
                            <div class="flex items-baseline justify-between gap-3">
                                <span>
                                    <strong class="font-bold text-black" x-text="cert.name"></strong>
                                    <template x-if="cert.issuer">
                                        <span class="italic text-neutral-800" x-text="' — ' + cert.issuer"></span>
                                    </template>
                                    <template x-if="cert.score">
                                        <span class="text-neutral-700" x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
                                    </template>
                                </span>
                                <template x-if="cert.issueDate || cert.year || cert.expiryDate">
                                    <span class="text-[11px] whitespace-nowrap shrink-0"
                                          x-text="formatDateRange(cert.issueDate || cert.year, cert.expiryDate)"></span>
                                </template>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Pelatihan & Seminar --}}
    <div class="cv-section-slot" data-cv-section="trainings">
        <template x-if="cv.trainings && cv.trainings.length > 0">
            <section class="mb-3.5">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('trainings')"></h2>
                <div class="space-y-2">
                    <template x-for="(train, tIdx) in cv.trainings" :key="train.id || tIdx">
                        <template x-if="train.title || train.institution">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="font-bold text-xs text-black" x-text="train.title || train.institution"></span>
                                    <template x-if="train.startDate || train.endDate">
                                        <span class="text-[11px] whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                    </template>
                                </div>
                                <div class="text-[11px] italic text-neutral-800" x-show="train.institution && train.title">
                                    <span x-text="train.institution"></span>
                                    <span x-show="train.location" x-text="' — ' + train.location"></span>
                                </div>
                                <template x-if="train.description">
                                    <p class="text-xs text-neutral-900 leading-snug mt-0.5" x-text="train.description"></p>
                                </template>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Bahasa --}}
    <div class="cv-section-slot" data-cv-section="languages">
        <template x-if="cv.languages && cv.languages.length > 0">
            <section class="break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-[0.08em] pb-0.5 mb-1.5 border-b"
                    :style="'color: ' + accentColor + '; border-color: ' + accentColor"
                    x-text="t('languages_spoken')"></h2>
                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-neutral-900">
                    <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                        <template x-if="lang.name">
                            <span>
                                <strong class="font-bold text-black" x-text="lang.name"></strong><span x-show="lang.level" x-text="': ' + lang.level"></span><span x-show="lang.info" class="text-neutral-700" x-text="' (' + lang.info + ')'"></span>
                            </span>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>
</div>
