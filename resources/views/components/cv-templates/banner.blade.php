{{-- Template 16: The Signature Dark Banner (Full-Width Colored Top Banner + Clean 1-Column ATS Body) --}}
<div class="cv-template-body !p-0 text-neutral-900 leading-relaxed">
    {{-- Full-Width Solid Accent Header Banner --}}
    <header class="text-white px-9 py-7" :style="'background-color: ' + accentColor">
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5">
            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <img :src="cv.personal.photo" alt="Foto Profil"
                         class="object-cover border-2 border-white/80 shadow-md"
                         :style="getPhotoStyle()">
                </div>
            </template>

            <div class="min-w-0 flex-1">
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight text-white"
                    x-text="cv.personal.fullName || 'NAMA LENGKAP'"></h1>
                <template x-if="cv.personal.jobTitle">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/80 mt-1"
                       x-text="cv.personal.jobTitle"></p>
                </template>

                <div class="mt-3.5 pt-3 border-t border-white/20 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-white/90"
                     x-show="cv.personal.email || cv.personal.phone || cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">
                    <template x-for="(item, idx) in [cv.personal.email, cv.personal.phone, cv.personal.location, cv.personal.linkedin, cv.personal.github, cv.personal.website].filter(v => v && String(v).trim().length > 0)" :key="idx">
                        <span class="inline-flex items-center">
                            <span x-show="idx > 0" class="mr-3 text-white/35">·</span>
                            <span x-text="item"></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>
    </header>

    {{-- Clean 1-Column ATS Body --}}
    <div class="px-9 py-7">
        {{-- Ringkasan Profil --}}
        <div class="cv-section-slot" data-cv-section="summary">
            <template x-if="cv.personal.summary">
                <section class="mb-4.5 break-inside-avoid">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('summary')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <p class="text-xs text-neutral-800 leading-relaxed text-justify" x-text="cv.personal.summary"></p>
                </section>
            </template>
        </div>

        {{-- Pengalaman Kerja --}}
        <div class="cv-section-slot" data-cv-section="experience">
            <template x-if="cv.experiences && cv.experiences.length > 0">
                <section class="mb-4.5">
                    <div class="flex items-center gap-3 mb-2.5">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('experience')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-3.5">
                        <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                            <template x-if="exp.position || exp.company">
                                <div class="break-inside-avoid">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <div>
                                            <span class="font-bold text-xs text-neutral-900" x-text="exp.position || 'Jabatan'"></span>
                                            <span x-show="exp.position && exp.company" class="text-neutral-300 mx-1.5">|</span>
                                            <span class="font-semibold text-xs text-neutral-700" x-text="exp.company"></span>
                                        </div>
                                        <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                            <span class="text-[10.5px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                                  x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></span>
                                        </template>
                                    </div>
                                    <div class="text-[11px] text-neutral-500 mb-1" x-show="exp.location" x-text="exp.location"></div>
                                    <ul class="list-disc list-outside ml-4 space-y-1 text-xs text-neutral-800">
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

        {{-- Riwayat Pendidikan --}}
        <div class="cv-section-slot" data-cv-section="education">
            <template x-if="cv.educations && cv.educations.length > 0">
                <section class="mb-4.5">
                    <div class="flex items-center gap-3 mb-2.5">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('education')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-2.5">
                        <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                            <template x-if="edu.institution || edu.degree">
                                <div class="break-inside-avoid flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="font-bold text-xs text-neutral-900" x-text="edu.institution"></div>
                                        <div class="text-xs text-neutral-700">
                                            <span x-text="edu.degree"></span>
                                            <span x-show="edu.gpa" class="font-semibold text-neutral-800" x-text="' · ' + t('gpa') + ': ' + edu.gpa"></span>
                                        </div>
                                        <div class="text-[11px] text-neutral-500" x-show="edu.location" x-text="edu.location"></div>
                                    </div>
                                    <template x-if="edu.startDate || edu.endDate">
                                        <span class="text-[10.5px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(edu.startDate, edu.endDate)"></span>
                                    </template>
                                </div>
                            </template>
                        </template>
                    </div>
                </section>
            </template>
        </div>

        {{-- Keahlian --}}
        <div class="cv-section-slot" data-cv-section="skills">
            <template x-if="hasVisibleSkills">
                <section class="mb-4.5 break-inside-avoid">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('skills')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-1.5 text-xs">
                        <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                            <div>
                                <span class="font-bold text-neutral-900" x-text="skillCategoryTitle(category) + ': '"></span>
                                <span class="text-neutral-700" x-text="category.items.join(', ')"></span>
                            </div>
                        </template>
                    </div>
                </section>
            </template>
        </div>

        {{-- Proyek Portofolio --}}
        <div class="cv-section-slot" data-cv-section="projects">
            <template x-if="cv.projects && cv.projects.length > 0">
                <section class="mb-4.5">
                    <div class="flex items-center gap-3 mb-2.5">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('projects')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-2.5">
                        <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                            <template x-if="proj.name">
                                <div class="break-inside-avoid">
                                    <div class="flex items-baseline justify-between gap-2">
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

        {{-- Sertifikasi --}}
        <div class="cv-section-slot" data-cv-section="certifications">
            <template x-if="cv.certifications && cv.certifications.length > 0">
                <section class="mb-4.5 break-inside-avoid">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('certifications')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-1.5 text-xs">
                        <template x-for="(cert, certIdx) in cv.certifications" :key="cert.id || certIdx">
                            <template x-if="cert.name">
                                <div class="flex items-baseline justify-between gap-3">
                                    <div>
                                        <span class="font-bold text-neutral-900" x-text="cert.name"></span>
                                        <span x-show="cert.issuer" class="text-neutral-600" x-text="' — ' + cert.issuer"></span>
                                        <span x-show="cert.score" class="text-neutral-500" x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
                                    </div>
                                    <template x-if="cert.issueDate || cert.year || cert.expiryDate">
                                        <span class="text-[10.5px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                              x-text="formatDateRange(cert.issueDate || cert.year, cert.expiryDate)"></span>
                                    </template>
                                </div>
                            </template>
                        </template>
                    </div>
                </section>
            </template>
        </div>

        {{-- Pelatihan & Seminar --}}
        <div class="cv-section-slot" data-cv-section="trainings">
            <template x-if="cv.trainings && cv.trainings.length > 0">
                <section class="mb-4.5">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('trainings')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="(train, tIdx) in cv.trainings" :key="train.id || tIdx">
                            <template x-if="train.title || train.institution">
                                <div class="break-inside-avoid">
                                    <div class="flex items-baseline justify-between gap-2">
                                        <span class="font-bold text-xs text-neutral-900" x-text="train.title || train.institution"></span>
                                        <template x-if="train.startDate || train.endDate">
                                            <span class="text-[10.5px] font-semibold text-neutral-600 whitespace-nowrap shrink-0"
                                                  x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                        </template>
                                    </div>
                                    <div class="text-[11px] text-neutral-600" x-show="train.institution && train.title" x-text="train.institution"></div>
                                    <p x-show="train.description" class="text-xs text-neutral-800 leading-normal mt-0.5" x-text="train.description"></p>
                                </div>
                            </template>
                        </template>
                    </div>
                </section>
            </template>
        </div>

        {{-- Bahasa --}}
        <div class="cv-section-slot" data-cv-section="languages">
            <template x-if="cv.languages && cv.languages.length > 0">
                <section class="break-inside-avoid">
                    <div class="flex items-center gap-3 mb-2">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.14em] shrink-0"
                            :style="'color: ' + accentColor"
                            x-text="t('languages_spoken')"></h2>
                        <span class="h-px flex-1 bg-neutral-200"></span>
                    </div>
                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs">
                        <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                            <template x-if="lang.name">
                                <span>
                                    <strong class="font-bold text-neutral-900" x-text="lang.name"></strong><span x-show="lang.level" class="text-neutral-700" x-text="': ' + lang.level"></span><span x-show="lang.info" class="text-neutral-500 text-[11px]" x-text="' (' + lang.info + ')'"></span>
                                </span>
                            </template>
                        </template>
                    </div>
                </section>
            </template>
        </div>
    </div>
</div>
