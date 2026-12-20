{{-- Template 4: Compact One-Pager (ATS-Compliant / Freshgrad Space-Saver) --}}
<div class="cv-template-body text-slate-900 leading-snug text-xs">
    {{-- Header: Ultra Space-Efficient with Optional Photo --}}
    <header class="pb-2.5 mb-3 border-b-2" :style="'border-color: ' + accentColor">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
                <h1 class="text-xl font-bold leading-tight tracking-tight sm:text-2xl"
                    :style="'color: ' + accentColor"
                    x-text="cv.personal.fullName || 'Nama Lengkap'"></h1>

                <p class="mt-0.5 text-xs font-semibold tracking-wide text-slate-600"
                   x-text="cv.personal.jobTitle || 'Target Posisi'"></p>

                {{-- Contact Bar --}}
                <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] font-medium leading-snug text-slate-600">
                    <template x-if="cv.personal.email">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.email"></span>
                            <span class="text-slate-300" x-show="cv.personal.phone || cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.phone">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.phone"></span>
                            <span class="text-slate-300" x-show="cv.personal.location || cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.location">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.location"></span>
                            <span class="text-slate-300" x-show="cv.personal.linkedin || cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.linkedin">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.linkedin"></span>
                            <span class="text-slate-300" x-show="cv.personal.github || cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.github">
                        <span class="flex items-center gap-1">
                            <span x-text="cv.personal.github"></span>
                            <span class="text-slate-300" x-show="cv.personal.website">•</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.website">
                        <span x-text="cv.personal.website"></span>
                    </template>
                </div>
            </div>

            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <img :src="cv.personal.photo" alt="Foto Profil"
                         class="object-cover border-2 shadow-xs"
                         :style="getPhotoStyle()">
                </div>
            </template>
        </div>
    </header>

    {{-- Section: Summary (Short & Dense) --}}
    <div class="cv-section-slot" data-cv-section="summary">
    <template x-if="cv.personal.summary">
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('summary')">
                SUMMARY
            </h2>
            <p class="text-slate-800 leading-normal text-justify" x-text="cv.personal.summary"></p>
        </section>
    </template>
    </div>

    {{-- Section: Education (Higher for Freshgrads) --}}
    <div class="cv-section-slot" data-cv-section="education">
    <template x-if="cv.educations && cv.educations.length > 0">
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1.5 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('education')">
                EDUCATION
            </h2>

            <div class="space-y-1.5">
                <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                    <template x-if="edu.institution || edu.degree">
                        <div>
                            <div class="flex items-baseline justify-between font-bold text-slate-900 gap-2">
                                <span x-text="edu.institution"></span>
                                <template x-if="edu.startDate || edu.endDate">
                                    <span class="text-[11px] font-semibold text-slate-600 shrink-0 whitespace-nowrap"
                                          x-text="formatDateRange(edu.startDate, edu.endDate)"></span>
                                </template>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-x-2 text-slate-700 text-xs">
                                <span x-text="edu.degree"></span>
                                <template x-if="edu.location">
                                    <span class="text-slate-500 text-[11px]" x-text="edu.location"></span>
                                </template>
                            </div>
                            <template x-if="edu.gpa">
                                <div class="text-[11px] text-slate-600">
                                    <span><span x-text="t('gpa') + ': '">IPK: </span><strong x-text="edu.gpa"></strong></span>
                                </div>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Work Experience --}}
    <div class="cv-section-slot" data-cv-section="experience">
    <template x-if="cv.experiences && cv.experiences.length > 0">
        <section class="mb-3">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1.5 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('experience')">
                EXPERIENCE
            </h2>

            <div class="space-y-2.5">
                <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                    <template x-if="exp.position || exp.company">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="min-w-0 font-bold text-slate-900" x-text="exp.position"></span>
                                <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                    <span class="shrink-0 whitespace-nowrap text-[11px] font-semibold text-slate-600"
                                          x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></span>
                                </template>
                            </div>

                            <div class="mb-0.5 flex flex-wrap items-baseline justify-between gap-x-2 text-[11px] font-medium text-slate-600">
                                <span class="font-semibold text-slate-700" x-text="exp.company"></span>
                                <span class="text-slate-500" x-text="exp.location"></span>
                            </div>

                            <ul class="list-disc list-outside ml-3.5 space-y-0.5 text-slate-800">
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

    {{-- Section: Skills --}}
    <div class="cv-section-slot" data-cv-section="skills">
    <template x-if="hasVisibleSkills">
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('skills')">
                SKILLS
            </h2>

            <div class="space-y-0.5 text-[11px]">
                <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                    <div>
                        <strong x-text="skillCategoryTitle(category) + ': '"></strong><span x-text="category.items.join(', ')"></span>
                    </div>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Projects & Certifications Combined (Compact) --}}
    <div class="cv-section-slot" data-cv-section="projects">
    <template x-if="(cv.projects && cv.projects.length > 0) || (cv.certifications && cv.certifications.length > 0)">
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1.5 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="(cv.projects && cv.projects.length > 0) && (cv.certifications && cv.certifications.length > 0)
                    ? t('projects') + ' & ' + t('certifications')
                    : ((cv.projects && cv.projects.length > 0) ? t('projects') : t('certifications'))">
                PROJECTS & CERTIFICATIONS
            </h2>

            <div class="space-y-1.5">
                <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                    <template x-if="proj.name">
                        <div>
                            <div class="flex items-baseline justify-between gap-2 font-bold text-slate-900">
                                <div class="flex min-w-0 items-baseline gap-1.5">
                                    <span x-text="proj.name"></span>
                                    <template x-if="proj.role">
                                        <span class="text-[10px] font-medium italic text-slate-500">(<span x-text="proj.role"></span>)</span>
                                    </template>
                                </div>
                                <template x-if="proj.link">
                                    <span class="max-w-[50%] shrink-0 break-all text-right text-[10px] font-normal text-slate-500 font-mono"
                                          x-text="proj.link"></span>
                                </template>
                            </div>
                            <template x-if="proj.description">
                                <p class="text-[11px] leading-snug text-slate-800" x-text="proj.description"></p>
                            </template>
                        </div>
                    </template>
                </template>

                <template x-if="cv.certifications && cv.certifications.length > 0">
                    <div class="pt-1 text-[11px] leading-snug">
                        <strong x-text="t('certifications') + ': '">Certifications: </strong>
                        <template x-for="(cert, cIdx) in cv.certifications" :key="cert.id || cIdx">
                            <template x-if="cert.name">
                                <span>
                                    <span class="font-medium" x-text="cert.name"></span>
                                    <span x-show="cert.issuer" x-text="' (' + cert.issuer + ')'"></span>
                                    <span x-show="cert.score" x-text="' — ' + t('score') + ': ' + cert.score"></span>
                                    <span x-show="cert.issueDate || cert.year || cert.expiryDate" x-text="' [' + formatDateRange(cert.issueDate || cert.year, cert.expiryDate) + ']'"></span>
                                    <span x-show="cIdx < cv.certifications.length - 1">; </span>
                                </span>
                            </template>
                        </template>
                    </div>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Trainings & Seminars (Opsional) --}}
    <div class="cv-section-slot" data-cv-section="trainings">
    <template x-if="cv.trainings && cv.trainings.length > 0">
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1.5 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('trainings')">
                TRAINING & SEMINARS
            </h2>

            <div class="space-y-1.5 text-[11px]">
                <template x-for="(train, tIdx) in cv.trainings" :key="train.id || tIdx">
                    <template x-if="train.title || train.institution">
                        <div>
                            <div class="flex items-baseline justify-between gap-2 font-bold text-slate-900">
                                <span class="min-w-0" x-text="train.title"></span>
                                <template x-if="train.startDate || train.endDate">
                                    <span class="shrink-0 whitespace-nowrap text-[10px] font-normal text-slate-500"
                                          x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                </template>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-x-2 text-slate-600">
                                <span x-text="train.institution"></span>
                                <template x-if="train.location">
                                    <span class="text-[10px] text-slate-500" x-text="train.location"></span>
                                </template>
                            </div>
                            <template x-if="train.description">
                                <p class="leading-snug text-slate-700" x-text="train.description"></p>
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
        <section class="mb-3 break-inside-avoid">
            <h2 class="text-[11px] font-bold uppercase tracking-wider pb-0.5 mb-1 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('languages_spoken')">
                LANGUAGES
            </h2>

            <div class="space-y-0.5 text-[11px] text-slate-800">
                <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                    <template x-if="lang.name">
                        <div class="flex items-baseline justify-between gap-2">
                            <div>
                                <strong class="font-bold text-slate-900" x-text="lang.name + ': '"></strong>
                                <span x-text="lang.level"></span>
                            </div>
                            <template x-if="lang.info">
                                <span class="shrink-0 font-mono text-[10px] text-slate-500" x-text="'[' + lang.info + ']'"></span>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>
</div>
