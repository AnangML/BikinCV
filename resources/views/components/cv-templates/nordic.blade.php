{{-- Template 6: The Nordic Clean (Minimalist Scandinavian ATS Format) --}}
<div class="cv-template-body text-neutral-900 leading-relaxed">
    
    {{-- Header: Ultra-Clean Scandinavian Inline Contact with Optional Photo --}}
    <header class="pb-4 mb-5 border-b border-neutral-300">
        <div class="flex items-start gap-4">
            {{-- Foto Profil (Kiri) --}}
            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <img :src="cv.personal.photo" alt="Foto Profil"
                         class="object-cover border-2 shadow-xs"
                         :style="getPhotoStyle()">
                </div>
            </template>

            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold leading-tight tracking-tight text-neutral-900 sm:text-3xl"
                    :style="'color: ' + accentColor"
                    x-text="cv.personal.fullName || 'Nama Lengkap'"></h1>

                <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-neutral-500"
                   x-text="cv.personal.jobTitle || 'Target Posisi / Bidang Keahlian'"></p>

                {{-- Inline Contact Details --}}
                <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] font-medium leading-snug text-neutral-500">
                    <template x-if="cv.personal.email">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.email"></span>
                            <span class="text-neutral-300" x-show="cv.personal.phone || cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.phone">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.phone"></span>
                            <span class="text-neutral-300" x-show="cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.location">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.location"></span>
                            <span class="text-neutral-300" x-show="cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.linkedin">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.linkedin"></span>
                            <span class="text-neutral-300" x-show="cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.github">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.github"></span>
                            <span class="text-neutral-300" x-show="cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.website">
                        <span x-text="cv.personal.website"></span>
                    </template>
                </div>
            </div>
        </div>
    </header>

    {{-- Section: Professional Summary --}}
    <div class="cv-section-slot" data-cv-section="summary">
    <template x-if="cv.personal.summary">
        <section class="mb-4.5 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2 border-b border-neutral-200"
                x-text="t('summary')">
                PROFIL PROFESIONAL
            </h2>
            <p class="text-neutral-800 leading-normal text-justify text-xs" x-text="cv.personal.summary"></p>
        </section>
    </template>
    </div>

    {{-- Section: Work Experience --}}
    <div class="cv-section-slot" data-cv-section="experience">
    <template x-if="cv.experiences && cv.experiences.length > 0">
        <section class="mb-4.5">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2.5 border-b border-neutral-200"
                x-text="t('experience')">
                PENGALAMAN KERJA
            </h2>

            <div class="space-y-3.5">
                <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                    <template x-if="exp.position || exp.company">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="font-bold text-neutral-900 text-xs" x-text="exp.position"></span>
                                    <span class="text-neutral-400 mx-1" x-show="exp.position && exp.company">|</span>
                                    <span class="font-medium text-neutral-600 text-xs" x-text="exp.company"></span>
                                </div>
                                <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                    <div class="text-[11px] text-neutral-500 shrink-0 font-medium text-right"
                                         x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></div>
                                </template>
                            </div>

                            <div class="text-[11px] text-neutral-400 mb-1" x-show="exp.location" x-text="exp.location"></div>

                            <ul class="list-disc ml-4 space-y-1 text-neutral-700 text-xs marker:text-neutral-300">
                                <template x-for="(bullet, bIdx) in exp.bullets" :key="bIdx">
                                    <template x-if="bullet && bullet.trim().length > 0">
                                        <li class="leading-normal pl-0.5" x-text="bullet"></li>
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

    {{-- Section: Education --}}
    <div class="cv-section-slot" data-cv-section="education">
    <template x-if="cv.educations && cv.educations.length > 0">
        <section class="mb-4.5">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2.5 border-b border-neutral-200"
                x-text="t('education')">
                RIWAYAT PENDIDIKAN
            </h2>

            <div class="space-y-2.5">
                <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                    <template x-if="edu.institution || edu.degree">
                        <div class="break-inside-avoid flex items-baseline justify-between gap-2">
                            <div>
                                <span class="font-bold text-neutral-900 text-xs" x-text="edu.institution"></span>
                                <div class="text-neutral-600 text-xs">
                                    <span x-text="edu.degree"></span>
                                    <span class="text-neutral-400" x-show="edu.gpa && edu.gpa.trim().length > 0" x-text="' — ' + t('gpa') + ': ' + edu.gpa"></span>
                                </div>
                                <template x-if="edu.location">
                                    <div class="text-[11px] text-neutral-400" x-text="edu.location"></div>
                                </template>
                            </div>
                            <template x-if="edu.startDate || edu.endDate">
                                <div class="text-[11px] text-neutral-500 font-medium shrink-0 text-right"
                                     x-text="formatDateRange(edu.startDate, edu.endDate)"></div>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Skills & Competencies --}}
    <div class="cv-section-slot" data-cv-section="skills">
    <template x-if="hasVisibleSkills">
        <section class="mb-4.5 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2 border-b border-neutral-200"
                x-text="t('skills')">
                KEAHLIAN & KOMPETENSI
            </h2>

            <div class="space-y-1 text-xs">
                <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                    <div class="flex items-baseline">
                        <span class="w-36 font-semibold text-neutral-600 shrink-0 text-[11px]" x-text="skillCategoryTitle(category) + ':'"></span>
                        <span class="text-neutral-800" x-text="category.items.join(', ')"></span>
                    </div>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Featured Projects --}}
    <div class="cv-section-slot" data-cv-section="projects">
    <template x-if="cv.projects && cv.projects.length > 0">
        <section class="mb-4.5">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2 border-b border-neutral-200"
                x-text="t('projects')">
                PROYEK PORTOFOLIO
            </h2>

            <div class="space-y-2.5">
                <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                    <template x-if="proj.name">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-bold text-neutral-900 text-xs" x-text="proj.name"></span>
                                <span class="text-[11px] text-neutral-500 font-medium" x-show="proj.role" x-text="proj.role"></span>
                            </div>
                            <p class="text-xs text-neutral-700 leading-normal" x-text="proj.description"></p>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Certifications --}}
    <div class="cv-section-slot" data-cv-section="certifications">
    <template x-if="cv.certifications && cv.certifications.length > 0">
        <section class="mb-4 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2 border-b border-neutral-200"
                x-text="t('certifications')">
                SERTIFIKASI & LISENSI
            </h2>

            <div class="space-y-1.5 text-xs">
                <template x-for="(cert, cIdx) in cv.certifications" :key="cIdx">
                    <template x-if="cert.name">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <div>
                                <span class="font-semibold text-neutral-900" x-text="cert.name"></span>
                                <span class="text-neutral-500" x-show="cert.issuer" x-text="' — ' + cert.issuer"></span>
                                <span class="text-neutral-400 text-[11px]" x-show="cert.score" x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
                            </div>
                            <template x-if="cert.issueDate || cert.year || cert.expiryDate">
                                <span class="text-[11px] text-neutral-500 font-medium shrink-0"
                                      x-text="formatDateRange(cert.issueDate || cert.year, cert.expiryDate)"></span>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Pelatihan & Seminar --}}
    <div class="cv-section-slot" data-cv-section="trainings">
    <template x-if="cv.trainings && cv.trainings.length > 0">
        <section class="mb-4.5 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2 border-b border-neutral-200"
                x-text="t('trainings')">
                PELATIHAN & SEMINAR
            </h2>

            <div class="space-y-2.5">
                <template x-for="(train, tIdx) in cv.trainings" :key="tIdx">
                    <template x-if="train.title || train.institution">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-bold text-neutral-900 text-xs" x-text="train.title"></span>
                                <template x-if="train.startDate || train.endDate">
                                    <span class="text-[11px] text-neutral-500 font-medium shrink-0"
                                          x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                </template>
                            </div>
                            <div class="text-neutral-600 text-xs flex flex-wrap justify-between gap-x-2">
                                <span x-text="train.institution"></span>
                                <span class="text-neutral-400 text-[11px]" x-show="train.location" x-text="train.location"></span>
                            </div>
                            <template x-if="train.field || train.subField">
                                <div class="text-[11px] text-neutral-500">
                                    <span x-text="train.field"></span><span x-show="train.field && train.subField"> — </span><span x-text="train.subField"></span>
                                </div>
                            </template>
                            <template x-if="train.description">
                                <p class="text-xs text-neutral-700 leading-normal mt-0.5" x-text="train.description"></p>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Bahasa yang Dikuasai (Opsional) --}}
    <div class="cv-section-slot" data-cv-section="languages">
    <template x-if="cv.languages && cv.languages.length > 0">
        <section class="mb-4.5 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-[0.15em] text-neutral-400 pb-1 mb-2.5 border-b border-neutral-200"
                x-text="t('languages_spoken')">
                BAHASA
            </h2>

            <div class="space-y-1 text-xs">
                <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                    <template x-if="lang.name">
                        <div class="flex items-baseline">
                            <span class="w-36 font-semibold text-neutral-600 shrink-0 text-[11px]" x-text="lang.name + ':'"></span>
                            <span class="text-neutral-800">
                                <span x-text="lang.level"></span>
                                <template x-if="lang.info">
                                    <span class="text-neutral-400 text-[11px]" x-text="' (' + lang.info + ')'"></span>
                                </template>
                            </span>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>
</div>
