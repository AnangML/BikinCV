import { initDonationModal } from './donation-modal.js';

const THEME_KEY = 'bikincv_theme';
const DRAFTS_KEY = 'bikincv_drafts_v1';
const LEGACY_DRAFT_KEY = 'bikincv_draft';

function initThemeToggle() {
    const toggle = document.getElementById('landing-theme-toggle');

    if (!toggle) {
        return;
    }

    const syncToggle = () => {
        toggle.setAttribute('aria-pressed', document.documentElement.classList.contains('dark') ? 'true' : 'false');
    };

    toggle.addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');

        try {
            window.localStorage.setItem(THEME_KEY, isDark ? 'dark' : 'light');
        } catch {}

        syncToggle();
    });

    syncToggle();
}

function initTemplateFilters() {
    const buttons = document.querySelectorAll('[data-template-filter]');
    const cards = document.querySelectorAll('[data-template-card]');

    if (buttons.length === 0 || cards.length === 0) {
        return;
    }

    const applyFilter = (filter) => {
        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', button.dataset.templateFilter === filter ? 'true' : 'false');
        });

        cards.forEach((card) => {
            const matches = filter === 'all'
                || card.dataset.group === filter
                || (filter === 'photo' && card.dataset.photo === '1');

            card.hidden = !matches;
        });
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => applyFilter(button.dataset.templateFilter || 'all'));
    });
}

function hasLocalDraft() {
    try {
        const rawDrafts = window.localStorage.getItem(DRAFTS_KEY);

        if (rawDrafts) {
            const parsed = JSON.parse(rawDrafts);

            if (parsed && Array.isArray(parsed.drafts) && parsed.drafts.some((draft) => draft && draft.cv)) {
                return true;
            }
        }

        const legacyRaw = window.localStorage.getItem(LEGACY_DRAFT_KEY);

        if (legacyRaw) {
            const legacy = JSON.parse(legacyRaw);

            if (legacy && legacy.cv) {
                return true;
            }
        }
    } catch {}

    return false;
}

function initDraftShortcut() {
    const shortcut = document.getElementById('landing-draft-shortcut');

    if (!shortcut || !hasLocalDraft()) {
        return;
    }

    shortcut.hidden = false;
    shortcut.classList.remove('hidden');
}

function initCvSlider() {
    const slider = document.querySelector('[data-cv-slider]');

    if (!slider) {
        return;
    }

    const slides = Array.from(slider.querySelectorAll('[data-cv-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));
    const caption = slider.querySelector('[data-slide-caption]');
    const prevButton = slider.querySelector('[data-slide-prev]');
    const nextButton = slider.querySelector('[data-slide-next]');

    if (slides.length === 0) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let currentIndex = 0;
    let paused = false;
    let timer = null;

    const showSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;

        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === currentIndex;
            slide.classList.toggle('is-active', isActive);
            slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
        });

        dots.forEach((dot, dotIndex) => {
            dot.setAttribute('aria-current', dotIndex === currentIndex ? 'true' : 'false');
        });

        if (caption) {
            caption.textContent = slides[currentIndex].dataset.slideLabel || '';
        }
    };

    const stopAuto = () => {
        if (timer !== null) {
            window.clearInterval(timer);
            timer = null;
        }
    };

    const startAuto = () => {
        if (reducedMotion || slides.length < 2) {
            return;
        }

        stopAuto();
        timer = window.setInterval(() => {
            if (!paused && !document.hidden) {
                showSlide(currentIndex + 1);
            }
        }, 4800);
    };

    const selectSlide = (index) => {
        showSlide(index);
        startAuto();
    };

    prevButton?.addEventListener('click', () => selectSlide(currentIndex - 1));
    nextButton?.addEventListener('click', () => selectSlide(currentIndex + 1));

    dots.forEach((dot) => {
        dot.addEventListener('click', () => selectSlide(Number(dot.dataset.slideIndex || '0')));
    });

    slider.addEventListener('mouseenter', () => {
        paused = true;
    });
    slider.addEventListener('mouseleave', () => {
        paused = false;
    });
    slider.addEventListener('focusin', () => {
        paused = true;
    });
    slider.addEventListener('focusout', () => {
        paused = false;
    });
    slider.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            selectSlide(currentIndex - 1);
        } else if (event.key === 'ArrowRight') {
            selectSlide(currentIndex + 1);
        }
    });

    showSlide(0);
    startAuto();
}

function initNavScrollSpy() {
    const links = Array.from(document.querySelectorAll('[data-nav-link]'));
    const sections = links
        .map((link) => document.getElementById(link.dataset.navLink || ''))
        .filter(Boolean);

    if (links.length === 0 || sections.length === 0) {
        return;
    }

    const update = () => {
        const marker = window.scrollY + Math.min(window.innerHeight * 0.32, 240);
        let activeId = '';

        sections.forEach((section) => {
            if (section.offsetTop <= marker) {
                activeId = section.id;
            }
        });

        links.forEach((link) => {
            if (activeId && link.dataset.navLink === activeId) {
                link.setAttribute('aria-current', 'location');
            } else {
                link.removeAttribute('aria-current');
            }
        });
    };

    let ticking = false;
    const requestUpdate = () => {
        if (ticking) {
            return;
        }

        ticking = true;
        window.requestAnimationFrame(() => {
            update();
            ticking = false;
        });
    };

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
    window.addEventListener('hashchange', requestUpdate);
    update();
}

initThemeToggle();
initTemplateFilters();
initDraftShortcut();
initCvSlider();
initNavScrollSpy();
initDonationModal();
