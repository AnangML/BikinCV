{{-- Template 14: The Formal BUMN & Corporate ID (Structured Formal Indonesian CV) --}}
<div class="cv-template-body text-neutral-900 leading-relaxed">
    {{-- Header: Formal Masthead with Right Photo & 2-Column Contact Biodata --}}
    <header class="pb-3.5 mb-4 border-b-2" :style="'border-color: ' + accentColor">
        <div class="flex items-start justify-between gap-5">
            <div class="min-w-0 flex-1">
                <p class="text-[9.5px] font-bold uppercase tracking-[0.26em] text-neutral-500 mb-1">Curriculum Vitae</p>
                <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight leading-tight uppercase"
                    :style="'color: ' + accentColor"
                    x-text="cv.personal.fullName || 'NAMA LENGKAP'"></h1>
                <template x-if="cv.personal.jobTitle">
                    <p class="text-xs font-semibold text-neutral-700 mt-1" x-text="cv.personal.jobTitle"></p>
                </template>

                {{-- Formal Single-Flow Contact Strip (ATS-Safe) --}}
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] text-neutral-800 pt-2.5 border-t border-neutral-200">
                    <template x-if="cv.personal.email">
                        <span><strong class="font-semibold text-neutral-600" x-text="t('email') + ':'">Email:</strong> <span x-text="cv.personal.email"></span></span>
                    </template>
                    <template x-if="cv.personal.phone">
                        <span><strong class="font-semibold text-neutral-600" x-text="t('tel') + ':'">Telp:</strong> <span x-text="cv.personal.phone"></span></span>
                    </template>
                    <template x-if="cv.personal.location">
                        <span><strong class="font-semibold text-neutral-600" x-text="t('location') + ':'">Domisili:</strong> <span x-text="cv.personal.location"></span></span>
                    </template>
                    <template x-if="cv.personal.linkedin">
                        <span><strong class="font-semibold text-neutral-600">LinkedIn:</strong> <span x-text="cv.personal.linkedin"></span></span>
                    </template>
                    <template x-if="cv.personal.github">
                        <span><strong class="font-semibold text-neutral-600">GitHub:</strong> <span x-text="cv.personal.github"></span></span>
                    </template>
                    <template x-if="cv.personal.website">
                        <span><strong class="font-semibold text-neutral-600" x-text="t('web') + ':'">Web:</strong> <span x-text="cv.personal.website"></span></span>
                    </template>
                </div>
            </div>

            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <div class="p-1 border border-neutral-300 bg-white">
                        <img :src="cv.personal.photo" alt="Foto Profil"
                             class="object-cover"
                             :style="getPhotoStyle()">
                    </div>
                </div>
            </template>
        </div>
    </header>

    {{-- Seksi: Ringkasan Profil --}}
    <div class="cv-section-slot" data-cv-section="summary">
        <template x-if="cv.personal.summary">
            <section class="mb-4 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('summary')"></h2>
                <p class="text-xs text-neutral-800 leading-relaxed text-justify px-0.5" x-text="cv.personal.summary"></p>
            </section>
        </template>
    </div>

    {{-- Seksi: Riwayat Pendidikan --}}
    <div class="cv-section-slot" data-cv-section="education">
        <template x-if="cv.educations && cv.educations.length > 0">
            <section class="mb-4">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('education')"></h2>
                <div class="space-y-2.5 px-0.5">
                    <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                        <template x-if="edu.institution || edu.degree">
                            <div class="break-inside-avoid flex items-start justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-xs text-neutral-900" x-text="edu.institution"></div>
                                    <div class="text-xs text-neutral-700" x-text="edu.degree"></div>
                                    <div class="text-[11px] text-neutral-500" x-show="edu.location" x-text="edu.location"></div>
                                </div>
                                <div class="text-right shrink-0 text-[11px]">
                                    <template x-if="edu.startDate || edu.endDate">
                                        <div class="font-semibold text-neutral-700 whitespace-nowrap"
                                             x-text="formatDateRange(edu.startDate, edu.endDate)"></div>
                                    </template>
                                    <template x-if="edu.gpa">
                                        <div class="text-neutral-600 mt-0.5" x-text="t('gpa') + ': ' + edu.gpa"></div>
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
            <section class="mb-4">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('experience')"></h2>
                <div class="space-y-3 px-0.5">
                    <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                        <template x-if="exp.position || exp.company">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <div>
                                        <span class="font-bold text-xs text-neutral-900" x-text="exp.position || 'Jabatan'"></span>
                                        <span x-show="exp.position && exp.company" class="text-neutral-400 mx-1">·</span>
                                        <span class="font-semibold text-xs text-neutral-700" x-text="exp.company"></span>
                                    </div>
                                    <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                        <span class="text-[11px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></span>
                                    </template>
                                </div>
                                <div class="text-[11px] text-neutral-500 mb-1" x-show="exp.location" x-text="exp.location"></div>
                                <ul class="list-disc list-outside ml-4 space-y-0.5 text-xs text-neutral-800">
                                    <template x-for="(bullet, bIdx) in exp.bullets" :key="bIdx">
                                        <template x-if="bullet && bullet.trim().length > 0">
                                            <li class="pl-0.5 leading-normal" x-text="bullet"></li>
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

    {{-- Seksi: Keahlian & Keterampilan --}}
    <div class="cv-section-slot" data-cv-section="skills">
        <template x-if="hasVisibleSkills">
            <section class="mb-4 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('skills')"></h2>
                <div class="space-y-1.5 text-xs px-0.5">
                    <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                        <div>
                            <strong class="font-semibold text-neutral-900" x-text="skillCategoryTitle(category) + ': '"></strong>
                            <span class="text-neutral-700" x-text="category.items.join(', ')"></span>
                        </div>
                    </template>
                </div>
            </section>
        </template>
    </div>

    {{-- Seksi: Sertifikasi & Lisensi --}}
    <div class="cv-section-slot" data-cv-section="certifications">
        <template x-if="cv.certifications && cv.certifications.length > 0">
            <section class="mb-4 break-inside-avoid">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('certifications')"></h2>
                <div class="space-y-1.5 px-0.5 text-xs">
                    <template x-for="(cert, certIdx) in cv.certifications" :key="cert.id || certIdx">
                        <template x-if="cert.name">
                            <div class="flex items-baseline justify-between gap-3">
                                <div>
                                    <span class="font-bold text-neutral-900" x-text="cert.name"></span>
                                    <span x-show="cert.issuer" class="text-neutral-600" x-text="' — ' + cert.issuer"></span>
                                    <span x-show="cert.score" class="text-neutral-500" x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
                                </div>
                                <template x-if="cert.issueDate || cert.year || cert.expiryDate">
                                    <span class="text-[11px] text-neutral-600 whitespace-nowrap shrink-0"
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
            <section class="mb-4">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('trainings')"></h2>
                <div class="space-y-2 px-0.5">
                    <template x-for="(train, tIdx) in cv.trainings" :key="train.id || tIdx">
                        <template x-if="train.title || train.institution">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="font-bold text-xs text-neutral-900" x-text="train.title || train.institution"></span>
                                    <template x-if="train.startDate || train.endDate">
                                        <span class="text-[11px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                    </template>
                                </div>
                                <div class="text-[11px] text-neutral-600" x-show="train.institution && train.title">
                                    <span x-text="train.institution"></span>
                                    <span x-show="train.location" x-text="' · ' + train.location"></span>
                                </div>
                                <template x-if="train.description">
                                    <p class="text-xs text-neutral-800 leading-normal mt-0.5" x-text="train.description"></p>
                                </template>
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
            <section class="mb-4">
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('projects')"></h2>
                <div class="space-y-2 px-0.5">
                    <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                        <template x-if="proj.name">
                            <div class="break-inside-avoid">
                                <div class="flex items-baseline justify-between gap-3">
                                    <span class="font-bold text-xs text-neutral-900" x-text="proj.name"></span>
                                    <span x-show="proj.role" class="text-[11px] font-medium text-neutral-600 shrink-0" x-text="proj.role"></span>
                                </div>
                                <div x-show="proj.link" class="text-[10.5px] font-mono text-neutral-500" x-text="proj.link"></div>
                                <p class="text-xs text-neutral-800 leading-normal mt-0.5" x-text="proj.description"></p>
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
                <h2 class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 mb-2 bg-neutral-100 border-l-[3px]"
                    :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                    x-text="t('languages_spoken')"></h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1.5 px-0.5 text-xs">
                    <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                        <template x-if="lang.name">
                            <div>
                                <span class="font-bold text-neutral-900" x-text="lang.name"></span>
                                <span x-show="lang.level" class="text-neutral-700" x-text="' — ' + lang.level"></span>
                                <span x-show="lang.info" class="text-neutral-500 text-[11px]" x-text="' (' + lang.info + ')'"></span>
                            </div>
                        </template>
                    </template>
                </div>
            </section>
        </template>
    </div>
</div>
