{{-- Template 5: Academic & Ivy League (ATS-Compliant / Curriculum Vitae Standard) --}}
<div class="cv-template-body text-slate-900 leading-relaxed text-[11pt]">
    {{-- Header: Academic Masthead with Optional Photo --}}
    <header class="pb-3 mb-5 border-b" :style="'border-color: ' + accentColor">
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold uppercase leading-tight tracking-tight sm:text-3xl"
                    :style="'color: ' + accentColor"
                    x-text="cv.personal.fullName || 'Nama Lengkap'"></h1>

                <p class="mt-1 text-sm italic text-slate-700"
                   x-text="cv.personal.jobTitle || 'Academic Researcher / Candidate'"></p>

                {{-- Contact Details (Academic Pipe Style) --}}
                <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] leading-snug text-slate-700">
                    <template x-if="cv.personal.location">
                        <span class="flex items-center gap-2">
                            <span x-text="cv.personal.location"></span>
                            <span class="text-slate-300" x-show="cv.personal.phone || cv.personal.email || cv.personal.linkedin || cv.personal.github || cv.personal.website">|</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.phone">
                        <span class="flex items-center gap-2">
                            <span x-text="cv.personal.phone"></span>
                            <span class="text-slate-300" x-show="cv.personal.email || cv.personal.linkedin || cv.personal.github || cv.personal.website">|</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.email">
                        <span class="flex items-center gap-2">
                            <span x-text="cv.personal.email"></span>
                            <span class="text-slate-300" x-show="cv.personal.linkedin || cv.personal.github || cv.personal.website">|</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.linkedin">
                        <span class="flex items-center gap-2">
                            <span x-text="cv.personal.linkedin"></span>
                            <span class="text-slate-300" x-show="cv.personal.github || cv.personal.website">|</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.github">
                        <span class="flex items-center gap-2">
                            <span x-text="cv.personal.github"></span>
                            <span class="text-slate-300" x-show="cv.personal.website">|</span>
                        </span>
                    </template>
                    <template x-if="cv.personal.website">
                        <span x-text="cv.personal.website"></span>
                    </template>
                </div>
            </div>

            {{-- Foto Profil --}}
            <template x-if="cv.personal.photo">
                <div class="shrink-0">
                    <img :src="cv.personal.photo" alt="Foto Profil"
                         class="object-cover border-2 shadow-xs"
                         :style="getPhotoStyle()">
                </div>
            </template>
        </div>
    </header>

    {{-- Section 1: Education (Top Priority in Academic CV) --}}
    <div class="cv-section-slot" data-cv-section="education">
    <template x-if="cv.educations && cv.educations.length > 0">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-3 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('education')">
                EDUCATION
            </h2>

            <div class="space-y-3">
                <template x-for="(edu, eduIdx) in cv.educations" :key="edu.id || eduIdx">
                    <template x-if="edu.institution || edu.degree">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between font-serif gap-2">
                                <span class="font-bold text-slate-900" x-text="edu.institution"></span>
                                <template x-if="edu.startDate || edu.endDate">
                                    <span class="text-xs font-semibold text-slate-700 shrink-0 whitespace-nowrap"
                                          x-text="formatDateRange(edu.startDate, edu.endDate)"></span>
                                </template>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 text-xs italic text-slate-800">
                                <span x-text="edu.degree"></span>
                                <template x-if="edu.location">
                                    <span class="not-italic text-slate-600" x-text="edu.location"></span>
                                </template>
                            </div>
                            <template x-if="edu.gpa">
                                <div class="text-xs text-slate-700 mt-0.5">
                                    <span><span x-text="t('gpa') + ': '">GPA: </span><strong x-text="edu.gpa"></strong></span>
                                </div>
                            </template>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section 2: Research & Professional Summary --}}
    <div class="cv-section-slot" data-cv-section="summary">
    <template x-if="cv.personal.summary">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-2 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('summary')">
                RESEARCH PROFILE & SUMMARY
            </h2>
            <p class="text-justify text-slate-800 text-xs leading-relaxed font-serif" x-text="cv.personal.summary"></p>
        </section>
    </template>
    </div>

    {{-- Section 3: Professional & Academic Experience --}}
    <div class="cv-section-slot" data-cv-section="experience">
    <template x-if="cv.experiences && cv.experiences.length > 0">
        <section class="mb-5">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-3 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('experience')">
                RESEARCH & PROFESSIONAL EXPERIENCE
            </h2>

            <div class="space-y-4">
                <template x-for="(exp, expIdx) in cv.experiences" :key="exp.id || expIdx">
                    <template x-if="exp.position || exp.company">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between font-serif">
                                <span class="font-bold text-slate-900" x-text="exp.position"></span>
                                <template x-if="exp.startDate || exp.endDate || exp.isCurrent">
                                    <span class="text-xs font-semibold text-slate-700"
                                          x-text="formatDateRange(exp.startDate, exp.endDate, exp.isCurrent)"></span>
                                </template>
                            </div>

                            <div class="flex items-baseline justify-between text-xs italic text-slate-800 mb-1">
                                <span x-text="exp.company"></span>
                                <span x-text="exp.location"></span>
                            </div>

                            <ul class="list-disc list-outside ml-4 space-y-1 text-xs text-slate-800 font-serif">
                                <template x-for="(bullet, bIdx) in exp.bullets" :key="bIdx">
                                    <template x-if="bullet && bullet.trim().length > 0">
                                        <li class="pl-1 leading-normal text-justify" x-text="bullet"></li>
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

    {{-- Section 4: Publications / Key Projects --}}
    <div class="cv-section-slot" data-cv-section="projects">
    <template x-if="cv.projects && cv.projects.length > 0">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-3 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('projects')">
                PUBLICATIONS & SCHOLARLY PROJECTS
            </h2>

            <div class="space-y-3">
                <template x-for="(proj, projIdx) in cv.projects" :key="proj.id || projIdx">
                    <template x-if="proj.name">
                        <div class="break-inside-avoid text-xs font-serif">
                            <div class="flex items-baseline justify-between">
                                <span class="font-bold text-slate-900" x-text="proj.name"></span>
                                <template x-if="proj.link">
                                    <span class="text-slate-600 font-mono text-[11px]" x-text="proj.link"></span>
                                </template>
                            </div>
                            <template x-if="proj.role">
                                <div class="italic text-slate-700 mb-0.5" x-text="proj.role"></div>
                            </template>
                            <p class="text-slate-800 leading-normal" x-text="proj.description"></p>
                        </div>
                    </template>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section 5: Certifications & Honors --}}
    <div class="cv-section-slot" data-cv-section="certifications">
    <template x-if="cv.certifications && cv.certifications.length > 0">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-2 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('certifications')">
                HONORS, AWARDS & CERTIFICATIONS
            </h2>

            <ul class="list-disc list-outside ml-4 space-y-1 text-xs text-slate-800 font-serif">
                <template x-for="(cert, certIdx) in cv.certifications" :key="cert.id || certIdx">
                    <template x-if="cert.name">
                        <li class="pl-1 leading-normal">
                            <strong x-text="cert.name"></strong>
                            <template x-if="cert.issuer">
                                <span>, <span x-text="cert.issuer"></span></span>
                            </template>
                            <template x-if="cert.score">
                                <span x-text="' (' + t('score') + ': ' + cert.score + ')'"></span>
                            </template>
                            <template x-if="cert.issueDate || cert.year || cert.expiryDate">
                                <span class="text-slate-600"
                                      x-text="' [' + formatDateRange(cert.issueDate || cert.year, cert.expiryDate) + ']'"></span>
                            </template>
                        </li>
                    </template>
                </template>
            </ul>
        </section>
    </template>
    </div>

    {{-- Section 6: Skills & Competencies --}}
    <div class="cv-section-slot" data-cv-section="skills">
    <template x-if="hasVisibleSkills">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-2 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('skills')">
                SKILLS & COMPETENCIES
            </h2>

            <div class="text-xs text-slate-800 space-y-1 font-serif">
                <template x-for="(category, catIdx) in visibleSkillCategories" :key="category.id || catIdx">
                    <div>
                        <strong x-text="skillCategoryTitle(category) + ': '"></strong>
                        <span x-text="category.items.join(', ')"></span>
                    </div>
                </template>
            </div>
        </section>
    </template>
    </div>

    {{-- Section: Trainings & Seminars --}}
    <div class="cv-section-slot" data-cv-section="trainings">
    <template x-if="cv.trainings && cv.trainings.length > 0">
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-2 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('trainings')">
                TRAINING & SEMINARS
            </h2>

            <div class="space-y-2.5 font-serif">
                <template x-for="(train, tIdx) in cv.trainings" :key="train.id || tIdx">
                    <template x-if="train.title || train.institution">
                        <div class="break-inside-avoid">
                            <div class="flex items-baseline justify-between gap-2">
                                <span class="font-bold text-slate-900" x-text="train.title"></span>
                                <template x-if="train.startDate || train.endDate">
                                    <span class="text-xs font-semibold text-slate-700 shrink-0 whitespace-nowrap"
                                          x-text="formatDateRange(train.startDate, train.endDate)"></span>
                                </template>
                            </div>
                            <div class="flex flex-wrap items-baseline justify-between gap-x-3 text-xs italic text-slate-800">
                                <span x-text="train.institution"></span>
                                <template x-if="train.location">
                                    <span class="not-italic text-slate-600" x-text="train.location"></span>
                                </template>
                            </div>
                            <template x-if="train.field || train.subField">
                                <div class="text-[11px] text-slate-600 not-italic mt-0.5">
                                    <span x-text="train.field"></span><span x-show="train.field && train.subField"> / </span><span x-text="train.subField"></span>
                                </div>
                            </template>
                            <template x-if="train.description">
                                <p class="text-xs text-slate-800 leading-normal mt-1" x-text="train.description"></p>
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
        <section class="mb-5 break-inside-avoid">
            <h2 class="text-xs font-serif font-bold uppercase tracking-wider pb-1 mb-2 border-b"
                :style="'border-color: ' + accentColor + '; color: ' + accentColor"
                x-text="t('languages_spoken')">
                LANGUAGES
            </h2>

            <ul class="list-disc list-outside ml-4 space-y-1 text-xs text-neutral-800 font-serif">
                <template x-for="(lang, lIdx) in cv.languages" :key="lang.id || lIdx">
                    <template x-if="lang.name">
                        <li class="pl-1">
                            <span class="font-bold text-neutral-900" x-text="lang.name"></span>
                            <template x-if="lang.level">
                                <span>: <span class="italic text-neutral-700" x-text="lang.level"></span></span>
                            </template>
                            <template x-if="lang.info">
                                <span class="text-neutral-600" x-text="' (' + lang.info + ')'"></span>
                            </template>
                        </li>
                    </template>
                </template>
            </ul>
        </section>
    </template>
    </div>
</div>
