{{-- Template 8: Corporate Enterprise (Fortune 500 & Operations ATS Standard) --}}
<div class="cv-template-body text-neutral-900 leading-relaxed">
    
    {{-- Header: Corporate Split Header with Optional Photo --}}
    <header class="pb-3 mb-4 border-b-2" :style="'border-color: ' + accentColor">
        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2">
            <div class="flex flex-col sm:flex-row items-center gap-4">
                {{-- Foto Profil (Kiri) --}}
                <template x-if="cv.personal.photo">
                    <div class="shrink-0">
                        <img :src="cv.personal.photo" alt="Foto Profil"
                             class="w-16 h-16 rounded-full object-cover border-2 shadow-xs"
                             :style="getPhotoStyle()">
                    </div>
                </template>

                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight"
                        :style="'color: ' + accentColor"
                        x-text="cv.personal.fullName || 'NAMA LENGKAP'"></h1>
                    
                    <p class="text-xs font-semibold tracking-wide text-neutral-600 mt-0.5 uppercase"
                       x-text="cv.personal.jobTitle || 'TARGET POSISI / BIDANG KEAHLIAN'"></p>
                </div>
            </div>

            {{-- Right: Compact Contact Strip (All Links Visible, Separator-Safe) --}}
            <div class="text-[11px] text-neutral-600 sm:text-right font-medium space-y-0.5">
                <div class="flex flex-wrap items-center sm:justify-end gap-y-0.5"
                     x-show="cv.personal.phone || cv.personal.email">
                    <template x-for="(item, idx) in [cv.personal.phone, cv.personal.email].filter(v => v && String(v).trim().length > 0)" :key="idx">
                        <span class="inline-flex items-center">
                            <span x-show="idx > 0" class="mx-1.5 text-neutral-300">|</span>
                            <span :class="item === cv.personal.email ? 'text-neutral-900 font-semibold' : ''" x-text="item"></span>
                        </span>
                    </template>
                </div>
                <div class="flex flex-wrap items-center sm:justify-end gap-y-0.5"
                     x-show="cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">
                    <template x-for="(item, idx) in [cv.personal.location, cv.personal.linkedin, cv.personal.github, cv.personal.website].filter(v => v && String(v).trim().length > 0)" :key="idx">
                        <span class="inline-flex items-center">
                            <span x-show="idx > 0" class="mx-1.5 text-neutral-300">|</span>
                            <span x-text="item"></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </header>

    {{-- Section: Executive Summary --}}
    <div class="cv-section-slot" data-cv-section="summary">
    <template x-if="cv.personal.summary">
        <section class="mb-4 break-inside-avoid">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('summary')">
                    RINGKASAN EKSEKUTIF
                </h2>
            </div>
            <p class="text-xs text-neutral-800 leading-normal text-justify" x-text="cv.personal.summary"></p>
        </section>
    </template>
    </div>

    {{-- Section: Work Experience --}}
    <div class="cv-section-slot" data-cv-section="experience">
    <template x-if="cv.experiences && cv.experiences.length > 0">
        <section class="mb-4">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2.5 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('experience')">
                    PENGALAMAN KERJA & PENCAPAIAN
                </h2>
            </div>

            <div class="space-y-3.5">
                <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                    <template x-if="exp.position || exp.company">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="font-bold text-neutral-900 text-xs" x-text="exp.position"></span>
                                    <span class="text-neutral-400 mx-1">—</span>
                                    <span class="font-semibold text-neutral-700 text-xs" x-text="exp.company"></span>
                                </div>
                                <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                    <div class="text-[11px] text-neutral-600 font-medium shrink-0 text-right"
                                         x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></div>
                                </template>
                            </div>

                            <div class="text-[11px] text-neutral-500 mb-1" x-show="exp.location" x-text="exp.location"></div>

                            <ul class="list-disc ml-4 space-y-1 text-xs text-neutral-800">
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
        <section class="mb-4">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('education')">
                    LATAR BELAKANG PENDIDIKAN
                </h2>
            </div>

            <div class="space-y-2">
                <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                    <template x-if="edu.institution || edu.degree">
                        <div class="break-inside-avoid flex items-baseline justify-between gap-2 text-xs">
                            <div>
                                <span class="font-bold text-neutral-900" x-text="edu.institution"></span>
                                <div class="text-neutral-700">
                                    <span x-text="edu.degree"></span>
                                    <span class="text-neutral-500" x-show="edu.gpa && edu.gpa.trim().length > 0" x-text="' (' + t('gpa') + ': ' + edu.gpa + ')'"></span>
                                </div>
                                <template x-if="edu.location">
                                    <div class="text-[11px] text-neutral-500" x-text="edu.location"></div>
                                </template>
                            </div>
                            <template x-if="edu.startDate || edu.endDate">
                                <div class="text-[11px] text-neutral-600 font-medium shrink-0 text-right"
                                     x-text="formatDateRange(edu.startDate, edu.endDate)"></div>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Skills & Technical Proficiencies --}}
    <div class="cv-section-slot" data-cv-section="skills">
    <template x-if="hasVisibleSkills">
        <section class="mb-4 break-inside-avoid">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('skills')">
                    KEAHLIAN & KOMPETENSI UTAMA
                </h2>
            </div>

            <div class="space-y-1 text-xs">
                <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                    <div class="flex items-baseline">
                        <span class="w-36 font-semibold text-neutral-700 shrink-0 text-[11px]" x-text="skillCategoryTitle(category) + ':'"></span>
                        <span class="text-neutral-900" x-text="category.items.join(', ')"></span>
                    </div>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Projects --}}
    <div class="cv-section-slot" data-cv-section="projects">
    <template x-if="cv.projects && cv.projects.length > 0">
        <section class="mb-4">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('projects')">
                    PROYEK STRATEGIS & KEPEMIMPINAN
                </h2>
            </div>

            <div class="space-y-2">
                <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                    <template x-if="proj.name">
                        <div class="break-inside-avoid text-xs">
                            <div class="flex items-baseline justify-between gap-2">
                                <div>
                                    <span class="font-bold text-neutral-900" x-text="proj.name"></span>
                                    <span class="text-[11px] text-neutral-500 font-mono" x-show="proj.link" x-text="' — ' + proj.link"></span>
                                </div>
                                <span class="text-[11px] text-neutral-500 font-medium shrink-0" x-show="proj.role" x-text="proj.role"></span>
                            </div>
                            <p class="text-neutral-800 leading-normal" x-text="proj.description"></p>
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
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('certifications')">
                    SERTIFIKASI PROFESIONAL
                </h2>
            </div>

            <div class="space-y-1.5 text-xs">
                <template x-for="(cert, cIdx) in cv.certifications" :key="cIdx">
                    <template x-if="cert.name">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <div>
                                <span class="font-semibold text-neutral-900" x-text="cert.name"></span>
                                <span class="text-neutral-600" x-show="cert.issuer" x-text="' — ' + cert.issuer"></span>
                                <span class="text-neutral-500 text-[11px]" x-show="cert.score" x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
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
        <section class="mb-4 break-inside-avoid">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('trainings')">
                    PELATIHAN & PENGEMBANGAN PROFESIONAL
                </h2>
            </div>

            <div class="space-y-2 text-xs">
                <template x-for="(train, tIdx) in cv.trainings" :key="tIdx">
                    <template x-if="train.title || train.institution">
                        <div class="break-inside-avoid flex items-baseline justify-between gap-2">
                            <div>
                                <span class="font-bold text-neutral-900" x-text="train.title"></span>
                                <div class="text-neutral-700">
                                    <span x-text="train.institution"></span>
                                    <span class="text-neutral-500" x-show="train.location" x-text="' (' + train.location + ')'"></span>
                                </div>
                                <template x-if="train.field || train.subField">
                                    <div class="text-[11px] text-neutral-500">
                                        <span x-text="train.field"></span><span x-show="train.field && train.subField"> — </span><span x-text="train.subField"></span>
                                    </div>
                                </template>
                                <template x-if="train.description">
                                    <p class="text-neutral-700 leading-normal mt-0.5" x-text="train.description"></p>
                                </template>
                            </div>
                            <template x-if="train.startDate || train.endDate">
                                <div class="text-[11px] text-neutral-600 font-medium shrink-0 text-right"
                                     x-text="formatDateRange(train.startDate, train.endDate)"></div>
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
        <section class="mb-4 break-inside-avoid">
            <div class="bg-neutral-100 px-2.5 py-1 mb-2 rounded-xs border-l-3"
                 :style="'border-color: ' + accentColor">
                <h2 class="text-[11px] font-bold uppercase tracking-wider text-neutral-900"
                    x-text="t('languages_spoken')">
                    BAHASA
                </h2>
            </div>

            <div class="space-y-1 text-xs">
                <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                    <template x-if="lang.name">
                        <div class="flex items-baseline">
                            <span class="w-36 font-semibold text-neutral-700 shrink-0 text-[11px]" x-text="lang.name + ':'"></span>
                            <span class="text-neutral-900">
                                <span x-text="lang.level"></span>
                                <template x-if="lang.info">
                                    <span class="text-neutral-500" x-text="' (' + lang.info + ')'"></span>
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
