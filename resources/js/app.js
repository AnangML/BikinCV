import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import { createCvRefineState, cvRefineMethods } from './cv-refine.js';
import { createCvDraftsState, cvDraftsMethods } from './cv-drafts.js';
import { createCvKeywordState, cvKeywordMethods } from './cv-keywords.js';
import { initDonationModal } from './donation-modal.js';

Alpine.plugin(collapse);

// Contoh CV bawaan saat pengguna pertama kali membuka editor
const DEFAULT_CV_DATA = {
    personal: {
        fullName: 'Budi Pratama',
        jobTitle: 'Senior Full Stack Software Engineer',
        email: 'budi.pratama@example.com',
        phone: '+62 812-3456-7890',
        location: 'Jakarta, Indonesia',
        linkedin: 'linkedin.com/in/budipratama',
        github: 'github.com/budipratama',
        website: 'budipratama.dev',
        photo: '',
        photoShape: 'rounded',
        photoSize: 96,
        summary: 'Software Engineer dengan pengalaman 5+ tahun membangun aplikasi web berskala besar dan API berkinerja tinggi. Berpengalaman memimpin tim engineering, mengoptimalkan database relasional, dan menerapkan arsitektur mikroservis berbasis cloud.'
    },
    experiences: [
        {
            id: 'exp_1',
            company: 'PT Solusi Teknologi Nusantara',
            position: 'Lead Full Stack Engineer',
            location: 'Jakarta',
            startDate: 'Jan 2022',
            endDate: 'Present',
            isCurrent: true,
            bullets: [
                'Merancang dan membangun ulang arsitektur sistem pembayaran microservice yang memproses 500.000+ transaksi harian dengan uptime 99.98%.',
                'Mengoptimalkan throughput database MySQL dan query latency sebesar 42% melalui strategi indeks komposit dan caching Redis multi-layer.',
                'Memimpin tim lintas disiplin beranggotakan 6 software engineer dalam implementasi metodologi Agile dan automated CI/CD pipeline.'
            ]
        },
        {
            id: 'exp_2',
            company: 'Inovasi Digital Studio',
            position: 'Software Engineer',
            location: 'Bandung',
            startDate: 'Agu 2019',
            endDate: 'Des 2021',
            isCurrent: false,
            bullets: [
                'Mengembangkan 12+ fitur core web e-commerce berbasis Laravel dan Tailwind CSS dengan fokus pada performa Core Web Vitals.',
                'Mengintegrasikan payment gateway pihak ketiga (Midtrans, Xendit) dengan enkripsi webhook signature yang aman.',
                'Menurunkan bundle size JavaScript aplikasi sebesar 35% melalui code splitting dan dynamic imports.'
            ]
        }
    ],
    educations: [
        {
            id: 'edu_1',
            institution: 'Universitas Indonesia',
            degree: 'Sarjana Komputer (S1 Teknik Informatika)',
            location: 'Depok, Jawa Barat',
            startDate: '2015',
            endDate: '2019',
            gpa: '3.82 / 4.00'
        }
    ],
    skills: {
        categories: [
            {
                id: 'core',
                title: '',
                items: ['PHP 8.3', 'JavaScript (ES6+)', 'TypeScript', 'SQL', 'HTML5/CSS3', 'Backend Development']
            },
            {
                id: 'tools',
                title: '',
                items: ['Laravel', 'Vue.js', 'Alpine.js', 'Tailwind CSS', 'Node.js', 'MySQL', 'PostgreSQL', 'Redis', 'Git', 'Docker', 'AWS (EC2, S3)', 'Postman', 'Linux / Nginx']
            },
            {
                id: 'methods',
                title: '',
                items: ['Agile / Scrum', 'CI/CD', 'RESTful API Design']
            }
        ]
    },
    certifications: [
        {
            id: 'cert_1',
            name: 'AWS Certified Solutions Architect – Associate',
            issuer: 'Amazon Web Services',
            score: '890 / 1000',
            issueDate: 'Jan 2024',
            expiryDate: 'Jan 2027',
            year: '2024'
        },
        {
            id: 'cert_2',
            name: 'Laravel Certified Developer',
            issuer: 'Laravel LLC',
            score: '',
            issueDate: 'Agu 2023',
            expiryDate: 'Seumur Hidup',
            year: '2023'
        }
    ],
    projects: [
        {
            id: 'proj_1',
            name: 'OpenResume - ATS Resume Engine',
            role: 'Creator & Maintainer',
            link: 'github.com/budipratama/open-resume',
            description: 'Platform open-source untuk validasi format dokumen resume terhadap standar parsing ATS dengan 1.200+ bintang GitHub.'
        }
    ],
    trainings: [
        {
            id: 'train_1',
            institution: 'Kementerian Komunikasi dan Digital (Digital Talent Scholarship)',
            title: 'Full Stack Web Developer Professional',
            field: 'Teknologi Informasi dan Komunikasi',
            subField: 'Web Development',
            location: 'Jakarta Selatan',
            startDate: 'Jul 2023',
            endDate: 'Okt 2023',
            description: 'Pelatihan intensif 300+ jam mencakup perancangan RESTful API, arsitektur database relasional, dan deployment aplikasi cloud.'
        }
    ],
    languages: [
        {
            id: 'lang_1',
            name: 'Bahasa Indonesia',
            level: 'Penutur Asli (Native)',
            info: ''
        },
        {
            id: 'lang_2',
            name: 'Bahasa Inggris',
            level: 'Tingkat Kerja Profesional',
            info: 'TOEFL ITP: 600'
        },
        {
            id: 'lang_3',
            name: 'Bahasa Jepang',
            level: 'Tingkat Percakapan (Conversational)',
            info: 'JLPT N3'
        }
    ]
};

// Contoh CV bawaan Bahasa Inggris standar ATS (saat user langsung memilih mode English tanpa AI)
const DEFAULT_CV_DATA_EN = {
    personal: {
        fullName: 'Budi Pratama',
        jobTitle: 'Senior Full Stack Software Engineer',
        email: 'budi.pratama@example.com',
        phone: '+62 812-3456-7890',
        location: 'Jakarta, Indonesia',
        linkedin: 'linkedin.com/in/budipratama',
        github: 'github.com/budipratama',
        website: 'budipratama.dev',
        photo: '',
        photoShape: 'rounded',
        photoSize: 96,
        summary: 'Software Engineer with 5+ years of experience building scalable web applications and high-performance APIs. Experienced in leading cross-functional engineering teams, optimizing relational databases, and architecting cloud-native microservices.'
    },
    experiences: [
        {
            id: 'exp_1',
            company: 'PT Solusi Teknologi Nusantara',
            position: 'Lead Full Stack Engineer',
            location: 'Jakarta',
            startDate: 'Jan 2022',
            endDate: 'Present',
            isCurrent: true,
            bullets: [
                'Architected and rebuilt a microservices payment system processing 500,000+ daily transactions with 99.98% uptime.',
                'Reduced MySQL query latency by 42% through composite indexing strategies and multi-layer Redis caching.',
                'Led a cross-functional team of 6 software engineers in Agile delivery and automated CI/CD pipeline adoption.'
            ]
        },
        {
            id: 'exp_2',
            company: 'Inovasi Digital Studio',
            position: 'Software Engineer',
            location: 'Bandung',
            startDate: 'Aug 2019',
            endDate: 'Dec 2021',
            isCurrent: false,
            bullets: [
                'Developed 12+ core e-commerce features using Laravel and Tailwind CSS with strong Core Web Vitals performance.',
                'Integrated third-party payment gateways (Midtrans, Xendit) with secure webhook signature verification.',
                'Reduced client-side JavaScript bundle size by 35% via code splitting and dynamic imports.'
            ]
        }
    ],
    educations: [
        {
            id: 'edu_1',
            institution: 'Universitas Indonesia',
            degree: 'Bachelor of Computer Science (Informatics Engineering)',
            location: 'Depok, West Java',
            startDate: '2015',
            endDate: '2019',
            gpa: '3.82 / 4.00'
        }
    ],
    skills: {
        categories: [
            {
                id: 'core',
                title: '',
                items: ['PHP 8.3', 'JavaScript (ES6+)', 'TypeScript', 'SQL', 'HTML5/CSS3', 'Backend Development']
            },
            {
                id: 'tools',
                title: '',
                items: ['Laravel', 'Vue.js', 'Alpine.js', 'Tailwind CSS', 'Node.js', 'MySQL', 'PostgreSQL', 'Redis', 'Git', 'Docker', 'AWS (EC2, S3)', 'Postman', 'Linux / Nginx']
            },
            {
                id: 'methods',
                title: '',
                items: ['Agile / Scrum', 'CI/CD', 'RESTful API Design']
            }
        ]
    },
    certifications: [
        {
            id: 'cert_1',
            name: 'AWS Certified Solutions Architect – Associate',
            issuer: 'Amazon Web Services',
            score: '890 / 1000',
            issueDate: 'Jan 2024',
            expiryDate: 'Jan 2027',
            year: '2024'
        },
        {
            id: 'cert_2',
            name: 'Laravel Certified Developer',
            issuer: 'Laravel LLC',
            score: '',
            issueDate: 'Aug 2023',
            expiryDate: 'Lifetime',
            year: '2023'
        }
    ],
    projects: [
        {
            id: 'proj_1',
            name: 'OpenResume - ATS Resume Engine',
            role: 'Creator & Maintainer',
            link: 'github.com/budipratama/open-resume',
            description: 'Open-source platform for validating resume layouts against ATS parsing standards with 1,200+ GitHub stars.'
        }
    ],
    trainings: [
        {
            id: 'train_1',
            institution: 'Ministry of Communication and Digital Affairs (Digital Talent Scholarship)',
            title: 'Full Stack Web Developer Professional',
            field: 'Information & Communication Technology',
            subField: 'Web Development',
            location: 'South Jakarta',
            startDate: 'Jul 2023',
            endDate: 'Oct 2023',
            description: 'Intensive 300+ hour bootcamp covering RESTful API architecture, relational database design, and cloud deployment.'
        }
    ],
    languages: [
        {
            id: 'lang_1',
            name: 'Indonesian',
            level: 'Native',
            info: ''
        },
        {
            id: 'lang_2',
            name: 'English',
            level: 'Professional Working Proficiency',
            info: 'TOEFL ITP: 600'
        },
        {
            id: 'lang_3',
            name: 'Japanese',
            level: 'Conversational Proficiency',
            info: 'JLPT N3'
        }
    ]
};

// Kamus istilah multibahasa (ID/EN) untuk 12 template CV
const SKILL_CATEGORY_DEFAULT_KEYS = {
    core: 'skill_core',
    tools: 'skill_tools',
    methods: 'skill_methods',
};

const I18N = {
    id: {
        summary: 'RINGKASAN PROFIL',
        summary_desc: 'PROFIL PROFESIONAL',
        summary_editorial: 'Statement',
        experience: 'PENGALAMAN KERJA',
        experience_desc: 'RIWAYAT KARIR',
        experience_editorial: 'Experience',
        education: 'RIWAYAT PENDIDIKAN',
        education_editorial: 'Education',
        skills: 'KEAHLIAN & KETERAMPILAN',
        skills_alt: 'KEAHLIAN & KETERAMPILAN',
        skills_competency: 'KOMPETENSI',
        skills_editorial: 'Skills',
        projects: 'PROYEK UTAMA',
        projects_editorial: 'Portfolio',
        certifications: 'SERTIFIKASI & LISENSI',
        certifications_editorial: 'Credentials',
        trainings: 'PELATIHAN & SEMINAR',
        trainings_editorial: 'Development',
        languages_spoken: 'BAHASA',
        languages_spoken_alt: 'BAHASA YANG DIKUASAI',
        languages_spoken_editorial: 'Languages',
        present: 'Sekarang',
        gpa: 'IPK',
        score: 'Nilai / Skor',
        field: 'Kejuruan',
        contact: 'KONTAK',
        email: 'Email',
        tel: 'Telp',
        location: 'Domisili',
        web: 'Web',
        skill_core: 'Keahlian Inti',
        skill_tools: 'Perangkat & Software',
        skill_methods: 'Metode & Proses',
        skill_category_untitled: 'Kategori Keahlian',
        page_sep_end: 'Akhir Lembar',
        page_sep_start: 'Awal Lembar',
        page_sep_label: 'Pemisah Halaman A4',
        page_label: 'Halaman',
    },
    en: {
        summary: 'PROFESSIONAL SUMMARY',
        summary_desc: 'PROFILE OVERVIEW',
        summary_editorial: 'Statement',
        experience: 'WORK EXPERIENCE',
        experience_desc: 'CAREER HISTORY',
        experience_editorial: 'Experience',
        education: 'EDUCATION',
        education_editorial: 'Education',
        skills: 'SKILLS & EXPERTISE',
        skills_alt: 'SKILLS & EXPERTISE',
        skills_competency: 'CORE COMPETENCIES',
        skills_editorial: 'Skills',
        projects: 'KEY PROJECTS',
        projects_editorial: 'Portfolio',
        certifications: 'CERTIFICATIONS & LICENSES',
        certifications_editorial: 'Credentials',
        trainings: 'TRAINING & CERTIFICATES',
        trainings_editorial: 'Development',
        languages_spoken: 'LANGUAGES',
        languages_spoken_alt: 'LANGUAGES',
        languages_spoken_editorial: 'Languages',
        present: 'Present',
        gpa: 'GPA',
        score: 'Score',
        field: 'Vocational Field',
        contact: 'CONTACT',
        email: 'Email',
        tel: 'Phone',
        location: 'Location',
        web: 'Website',
        skill_core: 'Core Skills',
        skill_tools: 'Tools & Software',
        skill_methods: 'Methods & Processes',
        skill_category_untitled: 'Skill Category',
        page_sep_end: 'End of Page',
        page_sep_start: 'Start of Page',
        page_sep_label: 'A4 Page Boundary',
        page_label: 'Page',
    }
};

// Aturan pemoles kata kerja aksi (Action Verbs Polisher)
const ACTION_VERB_REPLACEMENTS = [
    { pattern: /^(responsible for (doing|making|managing|developing|leading)|bertanggung jawab atas|bertanggung jawab dalam)\s+/i, replace: 'Spearheaded ' },
    { pattern: /^(responsible for|bertanggung jawab untuk)\s+/i, replace: 'Orchestrated ' },
    { pattern: /^(helped to|helping to|assisted in|assisting in|membantu)\s+/i, replace: 'Collaborated to ' },
    { pattern: /^(worked on|working on|mengerjakan)\s+/i, replace: 'Engineered ' },
    { pattern: /^(making|make|membuat)\s+/i, replace: 'Engineered ' },
    { pattern: /^(managing|manage|mengelola)\s+/i, replace: 'Orchestrated ' },
    { pattern: /^(leading|lead|memimpin)\s+/i, replace: 'Spearheaded ' },
    { pattern: /^(creating|create|menciptakan)\s+/i, replace: 'Pioneered ' },
    { pattern: /^(improving|improve|meningkatkan)\s+/i, replace: 'Optimized ' },
    { pattern: /^(reducing|reduce|menurunkan|mengurangi)\s+/i, replace: 'Reduced ' },
    { pattern: /^(building|build|membangun)\s+/i, replace: 'Architected ' },
    { pattern: /^(handling|handle|menangani)\s+/i, replace: 'Resolved ' },
    { pattern: /^(doing|menjalankan|melakukan)\s+/i, replace: 'Executed ' },
    { pattern: /^(designing|design|merancang)\s+/i, replace: 'Architected ' },
    { pattern: /^(maintaining|maintain|merawat|memelihara)\s+/i, replace: 'Maintained ' },
    { pattern: /^(supervising|supervise|mengawasi)\s+/i, replace: 'Directed ' },
];

function enhanceActionVerb(sentence) {
    if (!sentence || typeof sentence !== 'string') return sentence;
    let polished = sentence.trim();
    for (const rule of ACTION_VERB_REPLACEMENTS) {
        if (rule.pattern.test(polished)) {
            polished = polished.replace(rule.pattern, rule.replace);
            break;
        }
    }
    return polished.charAt(0).toUpperCase() + polished.slice(1);
}

// Konversi nama bulan dan masa berlaku tanggal dari Bahasa Indonesia ke Bahasa Inggris standar
function translateIndonesianDate(dateStr) {
    if (!dateStr || typeof dateStr !== 'string') return dateStr;
    let text = dateStr.trim();
    if (!text) return text;

    // Istilah khusus durasi / masa berlaku
    const specials = [
        { regex: /\bseumur\s*hidup\b/gi, replacement: 'Lifetime' },
        { regex: /\b(sekarang|saat\s*ini)\b/gi, replacement: 'Present' },
        { regex: /\btanpa\s*kedaluwarsa\b/gi, replacement: 'No Expiration' },
        { regex: /\btanpa\s*batas\s*waktu\b/gi, replacement: 'Permanent' },
    ];
    for (const { regex, replacement } of specials) {
        text = text.replace(regex, replacement);
    }

    // Nama bulan (lengkap dan singkatan umum)
    const monthReplacements = [
        { regex: /\b(agu|agt|agustus)\b/gi, en: 'Aug' },
        { regex: /\b(okt|oktober)\b/gi, en: 'Oct' },
        { regex: /\b(des|desember)\b/gi, en: 'Dec' },
        { regex: /\b(mei)\b/gi, en: 'May' },
        { regex: /\b(maret|mar)\b/gi, en: 'Mar' },
        { regex: /\b(januari|jan)\b/gi, en: 'Jan' },
        { regex: /\b(februari|feb)\b/gi, en: 'Feb' },
        { regex: /\b(april|apr)\b/gi, en: 'Apr' },
        { regex: /\b(juni|jun)\b/gi, en: 'Jun' },
        { regex: /\b(juli|jul)\b/gi, en: 'Jul' },
        { regex: /\b(september|sep)\b/gi, en: 'Sep' },
        { regex: /\b(nopember|nop|november|nov)\b/gi, en: 'Nov' },
    ];
    for (const { regex, en } of monthReplacements) {
        text = text.replace(regex, en);
    }

    return text;
}

// Client-side translation helper (Google Translate single endpoint with MyMemory fallback)
async function translateText(text, from = 'id', to = 'en') {
    if (!text || !text.trim()) return text;
    const cleanText = text.trim();
    try {
        const url = `https://translate.googleapis.com/translate_a/single?client=gtx&sl=${from}&tl=${to}&dt=t&q=${encodeURIComponent(cleanText)}`;
        const res = await fetch(url);
        if (res.ok) {
            const data = await res.json();
            if (Array.isArray(data) && Array.isArray(data[0])) {
                const translated = data[0].map(item => item[0]).join('');
                if (translated && translated.trim().length > 0) return translated;
            }
        }
    } catch (e) {
        // Fallback to MyMemory if Google Translate fails
    }

    try {
        const url = `https://api.mymemory.translated.net/get?q=${encodeURIComponent(cleanText)}&langpair=${from}|${to}`;
        const res = await fetch(url);
        if (res.ok) {
            const data = await res.json();
            if (data.responseData?.translatedText) {
                return data.responseData.translatedText;
            }
        }
    } catch (e) {
        console.warn('Translation failed, keeping original text', e);
    }
    return cleanText;
}

// Daftar template yang mendukung tampilan pas foto profil
const PHOTO_SUPPORTED_TEMPLATES = [
    'classic', 'modern', 'tech', 'compact',
    'academic', 'nordic', 'finance', 'corporate',
    'harvard', 'formal', 'bold', 'banner', 'editorial'
];

const SIDEBAR_SECTION_KEYS = [
    'personal',
    'summary',
    'experience',
    'education',
    'skills',
    'projects',
    'certifications',
    'trainings',
    'languages',
];

const TEMPLATE_LABELS = {
    classic: 'The Classic Executive',
    modern: 'Modern Minimalist',
    tech: 'Tech & Engineering',
    compact: 'Compact One-Pager',
    academic: 'Academic & Ivy League',
    nordic: 'The Nordic Clean',
    finance: 'Finance & Wall Street',
    corporate: 'Corporate Enterprise',
    harvard: "The Harvard / Jake's ATS",
    formal: 'The Formal BUMN & Corporate',
    bold: 'The Bold Header (Foto & Banner)',
    banner: 'The Signature Dark Banner',
    editorial: 'The Editorial / Modern Creative',
};

const FONT_LABELS = {
    inter: 'Inter',
    roboto: 'Roboto',
    jakarta: 'Plus Jakarta',
    arial: 'Arial',
    merriweather: 'Merriweather',
    georgia: 'Georgia',
    garamond: 'Garamond',
};

const FONT_SIZE_LABELS = {
    'doc-size-sm': '10pt',
    'doc-size-base': '11pt',
    'doc-size-lg': '12pt',
};

const ACCENT_COLOR_LABELS = {
    '#111827': 'Hitam',
    '#1e3a8a': 'Navy',
    '#334155': 'Charcoal',
    '#14532d': 'Forest',
};

const DENSITY_LABELS = {
    'density-compact': 'Padat',
    'density-normal': 'Normal',
    'density-relaxed': 'Lega',
};

const DEFAULT_SECTION_ORDER = [
    'summary',
    'experience',
    'education',
    'skills',
    'projects',
    'certifications',
    'trainings',
    'languages',
];

const SECTION_ORDER_LABELS = {
    summary: 'Ringkasan Profil',
    experience: 'Pengalaman Kerja',
    education: 'Riwayat Pendidikan',
    skills: 'Keahlian & Teknologi',
    projects: 'Proyek Portofolio',
    certifications: 'Sertifikasi & Lisensi',
    trainings: 'Pelatihan & Seminar',
    languages: 'Bahasa yang Dikuasai',
};

const SIDEBAR_SECTION_LABELS = {
    personal: 'Informasi Pribadi',
    summary: 'Ringkasan Profil',
    experience: 'Pengalaman Kerja',
    education: 'Riwayat Pendidikan',
    skills: 'Keahlian & Teknologi',
    projects: 'Proyek Portofolio',
    certifications: 'Sertifikasi & Lisensi',
    trainings: 'Pelatihan & Seminar',
    languages: 'Bahasa yang Dikuasai',
};

const TEMPLATE_ORDER = [
    'classic', 'modern', 'tech', 'compact',
    'academic', 'nordic', 'finance', 'corporate',
    'harvard', 'formal', 'bold', 'banner', 'editorial',
];

const SECTION_ORDER_PRESETS = {
    standard: ['summary', 'experience', 'education', 'skills', 'projects', 'certifications', 'trainings', 'languages'],
    freshgrad: ['summary', 'education', 'projects', 'skills', 'experience', 'certifications', 'trainings', 'languages'],
    tech: ['summary', 'skills', 'projects', 'experience', 'education', 'certifications', 'trainings', 'languages'],
};

// Component Alpine: cvEditor (100% Privacy-First, Client-Side Only)
window.cvEditor = function () {
    return {
        ...createCvRefineState(window.__BIKINCV_AI_ENABLED__ === true),
        ...createCvDraftsState(),
        ...createCvKeywordState(),

        // State Dokumen
        cv: JSON.parse(JSON.stringify(DEFAULT_CV_DATA)),
        cvTitle: 'Resume Saya',
        docLanguage: 'id', // 'id' atau 'en'
        selectedTemplate: 'classic',
        selectedFont: 'inter',
        docFontSize: 'doc-size-base',
        docDensity: 'density-normal',
        accentColor: '#111827',
        sectionOrder: null,

        // Translation & Backup State
        isTranslating: false,
        translationProgressText: '',
        hasIndonesianBackup: false,
        originalIndonesianBackup: null,

        // UI Navigation State
        isDarkMode: document.documentElement.classList.contains('dark'),
        sidebarMode: 'content', // 'content' (Isi CV) atau 'design' (Desain & Gaya)
        activeSection: 'personal',
        mobileTab: 'form', // 'form' atau 'preview'
        zoomLevel: 100,
        hasManualZoom: false,
        isPinching: false,
        _suppressPreviewClickUntil: 0,
        isFocusPreview: false,
        stylePanelTab: 'template',
        templateFilter: 'all',
        sidebarWidth: (() => {
            const n = Number(localStorage.getItem('bikincv_sidebar_width'));
            return Number.isFinite(n) && n >= 340 && n <= 560 ? n : null;
        })(),
        isResizingSidebar: false,
        sidebarToolTab: 'refine',
        showSidebarTools: false,
        collapsedCards: {},
        _previewSpotlightTimer: null,
        _previewHoverMuteTimer: null,
        isAutosaved: false,
        saveStatusText: 'Draft tersimpan di browser',
        lastSavedTime: '',
        showActionVerbsModal: false,
        showAtsAuditModal: false,
        showPrintGuideModal: false,
        showPrivacyModal: false,
        showSampleBanner: false,
        dontShowPrintGuide: localStorage.getItem('bikincv_hide_print_tips') === 'true',
        isPageOverflowing: false,
        totalPages: 1,
        isMultiPageDismissed: false,
        toasts: [],
        toastCounter: 0,
        confirmDialog: {
            open: false,
            title: '',
            message: '',
            confirmText: 'Lanjutkan',
            cancelText: 'Batal',
            tone: 'default',
            action: null,
        },

        // Helper Pemetaan Font Family
        getFontFamily(fontKey) {
            const fonts = {
                inter: "'Inter', sans-serif",
                roboto: "'Roboto', sans-serif",
                jakarta: "'Plus Jakarta Sans', sans-serif",
                arial: "Arial, Helvetica, sans-serif",
                merriweather: "'Merriweather', Georgia, serif",
                georgia: "Georgia, Cambria, 'Times New Roman', serif",
                garamond: "'EB Garamond', Garamond, 'Times New Roman', serif"
            };
            return fonts[fontKey] || "'Inter', sans-serif";
        },

        // Cek apakah template aktif mendukung fitur pas foto profil
        get supportsPhoto() {
            return PHOTO_SUPPORTED_TEMPLATES.includes(this.selectedTemplate);
        },

        get selectedTemplateLabel() {
            return TEMPLATE_LABELS[this.selectedTemplate] || this.selectedTemplate;
        },

        templateLabel(templateId) {
            const safeId = this.sanitizeTemplateId(templateId);
            return TEMPLATE_LABELS[safeId] || safeId || 'The Classic Executive';
        },

        sanitizeTemplateId(templateId) {
            const id = String(templateId || '').trim();
            if (TEMPLATE_ORDER.includes(id)) {
                return id;
            }
            if (id === 'swiss') {
                return 'editorial';
            }
            if (id === 'dual' || id === 'sidebar' || id === 'rightrail') {
                return 'modern';
            }
            return 'classic';
        },

        get sortedDrafts() {
            return this.getSortedDrafts();
        },

        get selectedFontLabel() {
            return FONT_LABELS[this.selectedFont] || this.selectedFont;
        },

        get selectedFontSizeLabel() {
            return FONT_SIZE_LABELS[this.docFontSize] || '11pt';
        },

        get selectedAccentLabel() {
            return ACCENT_COLOR_LABELS[this.accentColor] || 'Kustom';
        },

        get selectedDensityLabel() {
            return DENSITY_LABELS[this.docDensity] || 'Normal';
        },

        get effectiveSectionOrder() {
            if (Array.isArray(this.sectionOrder) && this.sectionOrder.length > 0) {
                const valid = this.sectionOrder.filter(key => DEFAULT_SECTION_ORDER.includes(key));
                const missing = DEFAULT_SECTION_ORDER.filter(key => !valid.includes(key));
                return [...valid, ...missing];
            }
            return [...DEFAULT_SECTION_ORDER];
        },

        get isCustomSectionOrder() {
            return Array.isArray(this.sectionOrder) && this.sectionOrder.length > 0;
        },

        sectionLabel(key) {
            return SECTION_ORDER_LABELS[key] || key;
        },

        sidebarSectionLabel(key) {
            return SIDEBAR_SECTION_LABELS[key] || key;
        },

        getPreviousSection(key) {
            const idx = SIDEBAR_SECTION_KEYS.indexOf(key);
            return idx > 0 ? SIDEBAR_SECTION_KEYS[idx - 1] : null;
        },

        getNextSection(key) {
            const idx = SIDEBAR_SECTION_KEYS.indexOf(key);
            return idx >= 0 && idx < SIDEBAR_SECTION_KEYS.length - 1
                ? SIDEBAR_SECTION_KEYS[idx + 1]
                : null;
        },

        openSection(sectionKey) {
            if (!SIDEBAR_SECTION_KEYS.includes(sectionKey)) return;
            this.isFocusPreview = false;
            this.sidebarMode = 'content';
            this.mobileTab = 'form';
            this.activeSection = sectionKey;
            this.$nextTick(() => {
                const target = document.querySelector(`[data-sidebar-section="${sectionKey}"]`);
                if (target && typeof target.scrollIntoView === 'function') {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        },

        toggleDarkMode() {
            this.isDarkMode = !this.isDarkMode;
            document.documentElement.classList.toggle('dark', this.isDarkMode);
            try {
                localStorage.setItem('bikincv_theme', this.isDarkMode ? 'dark' : 'light');
            } catch {
                // ignore storage quota errors for theme preference
            }
            const themeMeta = document.querySelector('meta[name="theme-color"]');
            if (themeMeta) {
                themeMeta.setAttribute('content', this.isDarkMode ? '#0f0f12' : '#171717');
            }
        },

        toggleFocusPreview() {
            if (window.innerWidth < 1024) {
                this.mobileTab = this.mobileTab === 'preview' ? 'form' : 'preview';
                return;
            }
            this.isFocusPreview = !this.isFocusPreview;
            this.$nextTick(() => {
                if (!this.hasManualZoom) {
                    this.fitZoomToPreview(false);
                }
            });
        },

        cycleTemplate(direction) {
            const currentIdx = TEMPLATE_ORDER.indexOf(this.selectedTemplate);
            const baseIdx = currentIdx >= 0 ? currentIdx : 0;
            const nextIdx = (baseIdx + direction + TEMPLATE_ORDER.length) % TEMPLATE_ORDER.length;
            this.selectedTemplate = TEMPLATE_ORDER[nextIdx];
        },

        stampPreviewEditLabels() {
            const sheet = document.getElementById('cv-sheet');
            if (!sheet) return;

            sheet.querySelectorAll('.cv-section-slot[data-cv-section]').forEach(slot => {
                const key = slot.dataset.cvSection;
                const label = SIDEBAR_SECTION_LABELS[key];
                if (label) {
                    slot.setAttribute('data-edit-label', `Edit: ${label}`);
                }
            });

            sheet.querySelectorAll('header').forEach(header => {
                header.setAttribute('data-edit-label', 'Edit: Informasi Pribadi');
            });
        },

        handlePreviewClick(event) {
            if (Date.now() < (this._suppressPreviewClickUntil || 0)) return;
            const selection = window.getSelection ? window.getSelection().toString().trim() : '';
            if (selection.length > 0) return;

            const sheet = document.getElementById('cv-sheet');
            if (!sheet || !event?.target) return;

            const slot = event.target.closest('.cv-section-slot[data-cv-section]');
            if (slot && sheet.contains(slot)) {
                this.mutePreviewHoverAfterClick(slot);
                this.openSection(slot.dataset.cvSection);
                return;
            }

            const header = event.target.closest('header');
            if (header && sheet.contains(header)) {
                this.mutePreviewHoverAfterClick(header);
                this.openSection('personal');
            }
        },

        mutePreviewHoverAfterClick(element, delayMs = 2200) {
            if (!element) return;

            window.clearTimeout(this._previewHoverMuteTimer);
            this._previewHoverMuteTimer = window.setTimeout(() => {
                if (typeof element.matches === 'function' && element.matches(':hover')) {
                    element.setAttribute('data-hover-muted', 'true');
                    element.addEventListener('mouseleave', () => {
                        element.removeAttribute('data-hover-muted');
                    }, { once: true });
                }
            }, delayMs);
        },

        startSidebarResize() {
            if (window.innerWidth < 1024) return;

            this.isResizingSidebar = true;
            document.body.style.userSelect = 'none';
            document.body.style.cursor = 'col-resize';

            const onMouseMove = (e) => {
                const nextWidth = Math.min(560, Math.max(340, Math.round(e.clientX)));
                this.sidebarWidth = nextWidth;
            };

            const onMouseUp = () => {
                window.removeEventListener('mousemove', onMouseMove);
                this.isResizingSidebar = false;
                document.body.style.userSelect = '';
                document.body.style.cursor = '';

                if (this.sidebarWidth !== null) {
                    try {
                        localStorage.setItem('bikincv_sidebar_width', String(this.sidebarWidth));
                    } catch {
                        // ignore storage quota errors for UI preference
                    }
                }
            };

            window.addEventListener('mousemove', onMouseMove);
            window.addEventListener('mouseup', onMouseUp, { once: true });
        },

        resetSidebarWidth() {
            this.sidebarWidth = null;
            try {
                localStorage.removeItem('bikincv_sidebar_width');
            } catch {
                // ignore storage errors
            }
        },

        cardCollapseKey(section, item, idx) {
            return `${section}:${item?.id || idx}`;
        },

        isCardCollapsed(section, item, idx) {
            return Boolean(this.collapsedCards[this.cardCollapseKey(section, item, idx)]);
        },

        toggleCardCollapse(section, item, idx) {
            const key = this.cardCollapseKey(section, item, idx);
            this.collapsedCards = {
                ...this.collapsedCards,
                [key]: !this.collapsedCards[key],
            };
        },

        cardSubtitle(parts) {
            if (!Array.isArray(parts)) return '';

            return parts
                .map(part => String(part ?? '').trim())
                .filter(Boolean)
                .join(' · ');
        },

        syncPreviewActiveSpotlight(autoFadeMs = 2200) {
            const sheet = document.getElementById('cv-sheet');
            if (!sheet) return;

            window.clearTimeout(this._previewSpotlightTimer);

            sheet.querySelectorAll('[data-active-section]').forEach(el => {
                el.removeAttribute('data-active-section');
            });

            if (!this.activeSection) return;

            const activeContainer = sheet.querySelector(`[data-template-id="${this.selectedTemplate}"]`);
            if (!activeContainer) return;

            if (this.activeSection === 'personal') {
                const header = activeContainer.querySelector('header');
                if (header) {
                    header.setAttribute('data-active-section', 'true');
                }
            } else {
                activeContainer
                    .querySelectorAll(`.cv-section-slot[data-cv-section="${this.activeSection}"]`)
                    .forEach(slot => slot.setAttribute('data-active-section', 'true'));
            }

            if (autoFadeMs > 0) {
                this._previewSpotlightTimer = window.setTimeout(() => {
                    const currentSheet = document.getElementById('cv-sheet');
                    if (!currentSheet) return;
                    currentSheet.querySelectorAll('[data-active-section]').forEach(el => {
                        el.removeAttribute('data-active-section');
                    });
                }, autoFadeMs);
            }
        },

        get summaryLengthMeta() {
            const len = this.cv?.personal?.summary ? this.cv.personal.summary.trim().length : 0;
            if (len === 0) {
                return {
                    len: 0,
                    pct: 0,
                    label: 'Target ideal ATS: 80–400 karakter',
                    barClass: 'bg-neutral-200',
                    textClass: 'text-neutral-400',
                };
            }
            if (len < 80) {
                return {
                    len,
                    pct: Math.max(8, Math.round((len / 400) * 100)),
                    label: 'Terlalu singkat (min. 80 karakter)',
                    barClass: 'bg-amber-400',
                    textClass: 'text-amber-600',
                };
            }
            if (len <= 400) {
                return {
                    len,
                    pct: Math.min(100, Math.round((len / 400) * 100)),
                    label: 'Panjang ideal ATS',
                    barClass: 'bg-emerald-500',
                    textClass: 'text-emerald-600',
                };
            }
            return {
                len,
                pct: 100,
                label: 'Agak panjang, pertimbangkan meringkas',
                barClass: 'bg-rose-400',
                textClass: 'text-rose-600',
            };
        },

        applySectionOrder() {
            const sheet = document.getElementById('cv-sheet');
            if (!sheet) return;

            const containers = new Set();
            sheet.querySelectorAll('.cv-section-slot[data-cv-section]').forEach(slot => {
                if (slot.parentElement) {
                    containers.add(slot.parentElement);
                }
            });

            containers.forEach(container => {
                const slots = Array.from(container.children).filter(
                    el => el.classList && el.classList.contains('cv-section-slot') && el.dataset.cvSection,
                );
                if (slots.length <= 1) return;

                slots.forEach((slot, idx) => {
                    if (typeof slot.dataset.defaultOrder === 'undefined') {
                        slot.dataset.defaultOrder = String(idx);
                    }
                });

                const sorted = [...slots].sort((a, b) => {
                    if (Array.isArray(this.sectionOrder) && this.sectionOrder.length > 0) {
                        const ia = this.sectionOrder.indexOf(a.dataset.cvSection);
                        const ib = this.sectionOrder.indexOf(b.dataset.cvSection);
                        return (ia === -1 ? 999 : ia) - (ib === -1 ? 999 : ib);
                    }
                    return Number(a.dataset.defaultOrder) - Number(b.dataset.defaultOrder);
                });

                sorted.forEach(slot => container.appendChild(slot));
            });

            this.stampPreviewEditLabels();
            this.checkPageOverflow();
        },

        moveCvSection(index, direction) {
            const order = [...this.effectiveSectionOrder];
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= order.length) return;
            const [item] = order.splice(index, 1);
            order.splice(targetIndex, 0, item);
            this.sectionOrder = order;
            this.$nextTick(() => this.applySectionOrder());
            this.saveToStorage();
        },

        applySectionPreset(presetKey) {
            if (presetKey === 'template') {
                this.sectionOrder = null;
                this.$nextTick(() => this.applySectionOrder());
                this.saveToStorage();
                this.showToast('Urutan seksi dikembalikan ke bawaan template.', 'info', 'Urutan direset');
                return;
            }

            const preset = SECTION_ORDER_PRESETS[presetKey];
            if (!preset) return;
            this.sectionOrder = [...preset];
            this.$nextTick(() => this.applySectionOrder());
            this.saveToStorage();
            const labels = {
                standard: 'Standar Profesional',
                freshgrad: 'Fresh Graduate',
                tech: 'Tech / Developer',
            };
            this.showToast(`Urutan seksi diubah ke preset ${labels[presetKey] || presetKey}.`, 'success', 'Urutan diperbarui');
        },

        resetSectionOrder() {
            this.applySectionPreset('template');
        },

        openConfirm({ title, message, confirmText = 'Lanjutkan', cancelText = 'Batal', tone = 'default', onConfirm = null }) {
            this.confirmDialog = {
                open: true,
                title,
                message,
                confirmText,
                cancelText,
                tone,
                action: onConfirm,
            };
        },

        cancelConfirm() {
            this.confirmDialog.open = false;
            this.confirmDialog.action = null;
        },

        acceptConfirm() {
            const action = this.confirmDialog.action;
            this.confirmDialog.open = false;
            this.confirmDialog.action = null;
            if (typeof action === 'function') {
                action.call(this);
            }
        },

        showToast(message, tone = 'success', title = '', action = null) {
            const defaultTitles = {
                success: 'Berhasil',
                error: 'Terjadi kesalahan',
                warning: 'Perhatian',
                info: 'Informasi',
            };

            if (this.toasts.length >= 4) {
                this.toasts.shift();
            }

            const duration = action ? 12000 : 4200;
            const id = ++this.toastCounter;
            this.toasts.push({
                id,
                message,
                tone,
                title: title || defaultTitles[tone] || defaultTitles.info,
                action,
                duration,
            });

            setTimeout(() => this.dismissToast(id), duration);
        },

        runToastAction(toast) {
            const action = toast?.action;
            this.dismissToast(toast?.id);
            if (action && typeof action.handler === 'function') {
                action.handler.call(this);
            }
        },

        dismissToast(id) {
            this.toasts = this.toasts.filter(toast => toast.id !== id);
        },

        // Salin kata kerja aktif ke clipboard dengan fallback textarea
        copyActionVerb(verb) {
            const text = String(verb ?? '').trim();
            if (!text) return;

            const notifySuccess = () => {
                this.showToast(`Kata kerja "${text}" disalin ke clipboard.`, 'success', 'Disalin');
            };
            const notifyFailure = () => {
                this.showToast(`Gagal menyalin "${text}". Silakan salin manual.`, 'warning', 'Gagal menyalin');
            };

            const fallbackCopy = () => {
                try {
                    const textarea = document.createElement('textarea');
                    textarea.value = text;
                    textarea.setAttribute('readonly', '');
                    textarea.style.position = 'fixed';
                    textarea.style.opacity = '0';
                    document.body.appendChild(textarea);
                    textarea.select();
                    const ok = document.execCommand('copy');
                    document.body.removeChild(textarea);
                    if (ok) {
                        notifySuccess();
                    } else {
                        notifyFailure();
                    }
                } catch (e) {
                    notifyFailure();
                }
            };

            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                navigator.clipboard.writeText(text).then(notifySuccess).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }
        },

        // Kontrol zoom pratinjau A4 & auto-fit untuk layar sempit
        zoomOut() {
            this.hasManualZoom = true;
            this.zoomLevel = Math.max(35, this.zoomLevel - 10);
        },

        zoomIn() {
            this.hasManualZoom = true;
            this.zoomLevel = Math.min(200, this.zoomLevel + 10);
        },

        resetZoom() {
            this.hasManualZoom = true;
            this.zoomLevel = 100;
        },

        fitZoomToPreview(force = false) {
            if (!force && (this.hasManualZoom || window.innerWidth >= 1024)) {
                return;
            }

            const canvas = document.querySelector('.preview-canvas');
            const availableWidth = canvas && canvas.clientWidth > 0
                ? canvas.clientWidth - 32
                : window.innerWidth - 32;
            const sheetWidthPx = 794; // 210mm pada 96 DPI
            const ratio = Math.min(1, Math.max(0.35, availableWidth / sheetWidthPx));
            const rounded = Math.round((ratio * 100) / 5) * 5;
            this.zoomLevel = Math.min(100, Math.max(35, rounded));

            if (force) {
                this.hasManualZoom = false;
            }
        },

        // Gestur cubit 2 jari (pinch-to-zoom) GPU-accelerated 60/120fps pada kanvas pratinjau mobile
        initPreviewPinchZoom() {
            const canvas = document.querySelector('.preview-canvas');
            const viewport = canvas?.querySelector('.zoom-viewport');
            const scaler = document.getElementById('cv-sheet-scaler');
            if (!canvas || !viewport || !scaler || canvas.dataset.pinchZoomBound === '1') {
                return;
            }
            canvas.dataset.pinchZoomBound = '1';

            let active = false;
            let startDist = 0;
            let startScale = 1;
            let currentScale = 1;
            let contentX = 0;
            let contentY = 0;
            let lastMidClientX = 0;
            let lastMidClientY = 0;
            let rafId = null;

            const getTouchMetrics = (touches) => {
                const dx = touches[1].clientX - touches[0].clientX;
                const dy = touches[1].clientY - touches[0].clientY;

                return {
                    dist: Math.hypot(dx, dy),
                    midClientX: (touches[0].clientX + touches[1].clientX) / 2,
                    midClientY: (touches[0].clientY + touches[1].clientY) / 2,
                };
            };

            const beginPinch = (touches) => {
                const { dist, midClientX, midClientY } = getTouchMetrics(touches);
                if (dist <= 0) return;

                const sheetRect = scaler.getBoundingClientRect();
                startDist = dist;
                startScale = this.zoomLevel / 100;
                currentScale = startScale;
                contentX = (midClientX - sheetRect.left) / startScale;
                contentY = (midClientY - sheetRect.top) / startScale;
                lastMidClientX = midClientX;
                lastMidClientY = midClientY;
                active = true;
                this.isPinching = true;
                this.hasManualZoom = true;
            };

            const applyFrame = () => {
                rafId = null;
                if (!active) return;

                const totalHeightMm = this.totalPages * 297;
                scaler.style.transform = `scale(${currentScale})`;
                viewport.style.minWidth = `max(100%, calc(210mm * ${currentScale} + 32px))`;
                viewport.style.height = `calc(${totalHeightMm}mm * ${currentScale} + 40px)`;
                viewport.style.minHeight = `calc(${totalHeightMm}mm * ${currentScale} + 40px)`;

                const rect = scaler.getBoundingClientRect();
                const driftX = (rect.left + contentX * currentScale) - lastMidClientX;
                const driftY = (rect.top + contentY * currentScale) - lastMidClientY;

                if (Math.abs(driftX) > 0.25) {
                    canvas.scrollLeft = Math.max(0, canvas.scrollLeft + driftX);
                }
                if (Math.abs(driftY) > 0.25) {
                    canvas.scrollTop = Math.max(0, canvas.scrollTop + driftY);
                }

                if (this.$refs?.zoomBadge) {
                    this.$refs.zoomBadge.textContent = `${Math.round(currentScale * 100)}%`;
                }
            };

            canvas.addEventListener('touchstart', (e) => {
                if (e.touches.length === 2) {
                    if (e.cancelable) e.preventDefault();
                    beginPinch(e.touches);
                }
            }, { passive: false });

            canvas.addEventListener('touchmove', (e) => {
                if (e.touches.length !== 2) return;
                if (e.cancelable) e.preventDefault();

                if (!active) {
                    beginPinch(e.touches);
                    return;
                }

                const { dist, midClientX, midClientY } = getTouchMetrics(e.touches);
                if (startDist <= 0) return;

                currentScale = Math.min(2.0, Math.max(0.35, startScale * (dist / startDist)));
                lastMidClientX = midClientX;
                lastMidClientY = midClientY;

                if (rafId === null) {
                    rafId = window.requestAnimationFrame(applyFrame);
                }
            }, { passive: false });

            const endPinch = (e) => {
                if (!active || e.touches.length >= 2) return;

                if (rafId !== null) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }

                active = false;
                startDist = 0;
                this.zoomLevel = Math.round(currentScale * 100);
                this.isPinching = false;
                this._suppressPreviewClickUntil = Date.now() + 300;
            };

            canvas.addEventListener('touchend', endPinch, { passive: true });
            canvas.addEventListener('touchcancel', endPinch, { passive: true });
        },

        // Batasi ukuran foto antara 48–160 px agar tetap rapi di A4
        clampPhotoSize(v) {
            const n = Number(v);
            return Number.isFinite(n) ? Math.min(160, Math.max(48, n)) : 96;
        },

        // Default ukuran foto per template (compact lebih kecil untuk hemat ruang)
        getEffectivePhotoSize() {
            if (!this.cv.personal.photoSize) {
                return this.selectedTemplate === 'compact' ? 72 : 96;
            }
            return this.clampPhotoSize(this.cv.personal.photoSize);
        },

        // Radius sudut sesuai bentuk foto yang dipilih
        getPhotoRadius() {
            return {
                circle: '50%',
                rounded: '12px',
                square: '0px'
            }[this.cv.personal.photoShape] ?? '12px';
        },

        // Style inline untuk ukuran, radius, dan border accent
        getPhotoStyle() {
            const d = this.getEffectivePhotoSize();
            return `width:${d}px;height:${d}px;border-radius:${this.getPhotoRadius()};border-color:${this.accentColor};`;
        },

        // Normalisasi kategori keahlian unlimited dari schema baru maupun data lama
        normalizeSkills(skills) {
            const toStringArray = (value) => Array.isArray(value)
                ? value.map(item => String(item ?? '').trim()).filter(Boolean)
                : [];
            const source = Array.isArray(skills)
                ? { categories: skills }
                : (skills && typeof skills === 'object' ? skills : {});

            if (Array.isArray(source.categories)) {
                const usedIds = new Set();
                const baseId = Date.now().toString(36);
                let generated = 0;

                const categories = source.categories
                    .filter(category => category && typeof category === 'object')
                    .map(category => {
                        let id = typeof category.id === 'string' ? category.id.trim() : '';
                        if (!id || usedIds.has(id)) {
                            do {
                                id = `skill_${baseId}_${generated++}`;
                            } while (usedIds.has(id));
                        }
                        usedIds.add(id);

                        return {
                            id,
                            title: typeof category.title === 'string' ? category.title.trim() : '',
                            items: [...new Set(toStringArray(category.items))],
                        };
                    });

                return { categories };
            }

            const core = [...toStringArray(source.core), ...toStringArray(source.languages)];
            const tools = [
                ...toStringArray(source.tools),
                ...toStringArray(source.frameworks),
                ...toStringArray(source.databases),
            ];
            const methods = toStringArray(source.methods);

            return {
                categories: [
                    { id: 'core', title: '', items: [...new Set(core)] },
                    { id: 'tools', title: '', items: [...new Set(tools)] },
                    { id: 'methods', title: '', items: [...new Set(methods)] },
                ],
            };
        },

        // Judul kategori memakai teks custom atau fallback label ID/EN
        skillCategoryTitle(category) {
            const title = typeof category?.title === 'string' ? category.title.trim() : '';
            if (title) return title;
            const defaultKey = SKILL_CATEGORY_DEFAULT_KEYS[category?.id];
            return this.t(defaultKey || 'skill_category_untitled');
        },

        get visibleSkillCategories() {
            const categories = this.cv?.skills?.categories;
            if (!Array.isArray(categories)) return [];
            return categories.filter(category => Array.isArray(category.items) && category.items.length > 0);
        },

        get hasVisibleSkills() {
            return this.visibleSkillCategories.length > 0;
        },

        get totalSkillCount() {
            const categories = this.cv?.skills?.categories;
            if (!Array.isArray(categories)) return 0;
            return categories.reduce((total, category) => total + (Array.isArray(category.items) ? category.items.length : 0), 0);
        },

        // Progres pengisian 9 bagian sidebar (UI saja, tidak memengaruhi skor ATS)
        isSidebarSectionFilled(sectionKey) {
            const hasText = value => typeof value === 'string' && value.trim().length > 0;
            const cv = this.cv || {};
            const personal = cv.personal || {};

            switch (sectionKey) {
                case 'personal':
                    return ['fullName', 'jobTitle', 'email', 'phone', 'location', 'linkedin', 'github', 'website']
                        .some(key => hasText(personal[key]));
                case 'summary':
                    return hasText(personal.summary);
                case 'experience':
                    return (cv.experiences || []).some(exp => exp && (
                        hasText(exp.position)
                        || hasText(exp.company)
                        || (Array.isArray(exp.bullets) && exp.bullets.some(bullet => hasText(bullet)))
                    ));
                case 'education':
                    return (cv.educations || []).some(edu => edu && (hasText(edu.institution) || hasText(edu.degree)));
                case 'skills':
                    return this.totalSkillCount > 0;
                case 'projects':
                    return (cv.projects || []).some(proj => proj && (hasText(proj.name) || hasText(proj.description)));
                case 'certifications':
                    return (cv.certifications || []).some(cert => cert && hasText(cert.name));
                case 'trainings':
                    return (cv.trainings || []).some(train => train && (hasText(train.title) || hasText(train.institution)));
                case 'languages':
                    return (cv.languages || []).some(lang => lang && hasText(lang.name));
                default:
                    return false;
            }
        },

        get sidebarTotalCount() {
            return SIDEBAR_SECTION_KEYS.length;
        },

        get sidebarFilledCount() {
            return SIDEBAR_SECTION_KEYS.filter(key => this.isSidebarSectionFilled(key)).length;
        },

        get sidebarProgressPercent() {
            if (this.sidebarTotalCount === 0) return 0;
            return Math.round((this.sidebarFilledCount / this.sidebarTotalCount) * 100);
        },

        // Normalisasi seluruh state CV agar aman untuk data lama, import, restore, dan translate
        normalizeCvState(cv) {
            const data = cv && typeof cv === 'object' ? cv : {};

            if (!data.personal || typeof data.personal !== 'object') {
                data.personal = {};
            }
            if (typeof data.personal.photo === 'undefined') {
                data.personal.photo = '';
            }
            if (typeof data.personal.photoShape === 'undefined') {
                data.personal.photoShape = 'rounded';
            }
            if (typeof data.personal.photoSize === 'undefined') {
                data.personal.photoSize = 96;
            }

            if (!Array.isArray(data.experiences)) data.experiences = [];
            if (!Array.isArray(data.educations)) data.educations = [];
            if (!Array.isArray(data.projects)) data.projects = [];
            if (!Array.isArray(data.certifications)) data.certifications = [];
            if (!Array.isArray(data.trainings)) data.trainings = [];
            if (!Array.isArray(data.languages)) data.languages = [];

            data.skills = this.normalizeSkills(data.skills);

            return data;
        },

        // Helper terjemahan label template dinamis (ID / EN)
        t(key) {
            const lang = this.docLanguage || 'id';
            return I18N[lang]?.[key] || I18N['id']?.[key] || key;
        },

        // Format rentang tanggal standar konsisten: "Aug 2019 - Dec 2021"
        formatDateRange(startDate, endDate, isCurrent = false) {
            const start = startDate ? String(startDate).trim() : '';
            const end = isCurrent ? this.t('present') : (endDate ? String(endDate).trim() : '');
            if (start && end) {
                return `${start} - ${end}`;
            }
            return start || end || '';
        },

        // Inisialisasi
        init() {
            const seeded = window.__BIKINCV_SEED__;
            const searchParams = new URLSearchParams(window.location.search);
            const seedSlug = searchParams.get('seed');
            const rawTemplateParam = window.__BIKINCV_INITIAL_TEMPLATE__ || searchParams.get('template');
            const templateParam = rawTemplateParam && TEMPLATE_ORDER.includes(rawTemplateParam) ? rawTemplateParam : null;
            const rawLangParam = window.__BIKINCV_INITIAL_LANG__ || searchParams.get('lang');
            const langParam = rawLangParam === 'en' || rawLangParam === 'id' ? rawLangParam : null;
            const hadStoredDraft = this.hasStoredDraft();
            const store = this.loadDraftsStore();
            this.drafts = store.drafts;
            this.activeDraftId = store.activeId;

            if (seeded && seeded.cv) {
                const targetIndex = seedSlug
                    ? this.drafts.findIndex(d => d.seedSlug === seedSlug)
                    : -1;
                const seededDraft = this.buildDraftRecordFromState(
                    targetIndex >= 0 ? this.drafts[targetIndex].id : null,
                    {
                        title: seeded.title || 'Resume Saya',
                        seedSlug: seedSlug || null,
                        docLanguage: seeded.docLanguage || 'id',
                        selectedTemplate: seeded.selectedTemplate || 'classic',
                        selectedFont: seeded.selectedFont || 'inter',
                        docFontSize: seeded.docFontSize || 'doc-size-base',
                        docDensity: seeded.docDensity || 'density-normal',
                        accentColor: seeded.accentColor || '#111827',
                        sectionOrder: Array.isArray(seeded.sectionOrder) ? seeded.sectionOrder : null,
                        cv: seeded.cv,
                    },
                );

                if (targetIndex >= 0) {
                    this.drafts[targetIndex] = seededDraft;
                } else {
                    this.drafts.unshift(seededDraft);
                }

                this.applyDraftRecord(seededDraft);

                if (window.history?.replaceState && window.location.search.includes('seed=')) {
                    window.history.replaceState({}, '', window.location.pathname);
                }
            } else {
                const activeDraft = this.drafts.find(d => d.id === this.activeDraftId) || this.drafts[0];
                this.applyDraftRecord(activeDraft, Boolean(templateParam || langParam));
                this.loadLegacyBackup();

                if (templateParam) {
                    this.selectedTemplate = templateParam;
                    this.sidebarMode = 'design';
                    this.stylePanelTab = 'template';
                }

                if (langParam) {
                    const wasUntouchedSample = this.isUntouchedSample(this.docLanguage);
                    this.docLanguage = langParam;

                    if (wasUntouchedSample) {
                        const sample = langParam === 'en' ? DEFAULT_CV_DATA_EN : DEFAULT_CV_DATA;
                        this.cv = this.normalizeCvState(JSON.parse(JSON.stringify(sample)));
                    }
                }

                if (templateParam || langParam) {
                    const restoreApplyFlag = () => {
                        this._isApplyingDraft = false;
                    };
                    if (typeof this.$nextTick === 'function') {
                        this.$nextTick(restoreApplyFlag);
                    } else {
                        restoreApplyFlag();
                    }
                }
            }

            this.cv = this.normalizeCvState(this.cv);
            if (!templateParam && !langParam) {
                this.syncActiveDraftRecord(false);
                this.persistDraftsStore();
            } else if (hadStoredDraft) {
                this.persistDraftsStore();
            }

            try {
                this.showSampleBanner = localStorage.getItem('bikincv_sample_banner_dismissed') !== '1'
                    && this.isShowingDefaultSample();
            } catch {
                this.showSampleBanner = this.isShowingDefaultSample();
            }

            // Watch perubahan untuk autosave otomatis & cek overflow halaman
            this.$watch('cv', () => {
                if (this.showSampleBanner && !this.isShowingDefaultSample()) {
                    this.dismissSampleBanner();
                }
                this.saveToStorage();
                this.checkPageOverflow();
            }, { deep: true });

            this.$watch('cvTitle', () => this.saveToStorage());
            this.$watch('selectedTemplate', () => {
                this.saveToStorage();
                this.$nextTick(() => {
                    this.applySectionOrder();
                    this.syncPreviewActiveSpotlight();
                });
                this.checkPageOverflow();
                setTimeout(() => {
                    this.applySectionOrder();
                    this.checkPageOverflow();
                }, 120);
            });
            this.$watch('activeSection', () => {
                this.$nextTick(() => this.syncPreviewActiveSpotlight());
            });
            this.$watch('selectedFont', () => { this.saveToStorage(); this.checkPageOverflow(); });
            this.$watch('docFontSize', () => { this.saveToStorage(); this.checkPageOverflow(); });
            this.$watch('docDensity', () => { this.saveToStorage(); this.checkPageOverflow(); });
            this.$watch('accentColor', () => this.saveToStorage());
            this.$watch('docLanguage', () => { this.saveToStorage(); this.checkPageOverflow(); });
            this.$watch('sectionOrder', () => {
                this.saveToStorage();
                this.$nextTick(() => this.applySectionOrder());
            }, { deep: true });
            this.$watch('mobileTab', (tab) => {
                if (tab === 'preview' && !this.hasManualZoom) {
                    this.$nextTick(() => this.fitZoomToPreview(false));
                }
            });
            // Catatan: zoomLevel murni mengatur skala tampilan kanvas visual di layar,
            // sehingga sengaja tidak memicu checkPageOverflow() agar lembar CV dan jumlah halaman tidak berubah.

            if (window.innerWidth < 1024) {
                this.fitZoomToPreview(false);
            }

            let resizeTimer = null;
            window.addEventListener('resize', () => {
                window.clearTimeout(resizeTimer);
                resizeTimer = window.setTimeout(() => {
                    if (!this.hasManualZoom) {
                        this.fitZoomToPreview(false);
                    }
                }, 150);
            });

            // Initial section order & overflow check
            this.$nextTick(() => {
                this.stampPreviewEditLabels();
                this.applySectionOrder();
                this.initPreviewPinchZoom();
            });
            setTimeout(() => this.checkPageOverflow(), 500);

            // Global keyboard shortcuts (Ctrl+P, Ctrl+S, Ctrl+\)
            window.addEventListener('keydown', (event) => {
                const mod = event.ctrlKey || event.metaKey;
                if (!mod) return;

                const key = String(event.key || '').toLowerCase();
                if (key === 'p') {
                    event.preventDefault();
                    this.triggerDownloadPdf();
                    return;
                }
                if (key === 's') {
                    event.preventDefault();
                    this.saveToStorage();
                    this.showToast('Draft sudah tersimpan otomatis di browser.', 'success', 'Tersimpan');
                    return;
                }
                if (event.key === '\\') {
                    event.preventDefault();
                    this.toggleFocusPreview();
                }
            });

            if (this.cvAiEnabled) {
                this.refreshRefineQuota();
            }
        },

        // Autosave ke LocalStorage (Multi-Draft + Mirror Legacy Key)
        saveToStorage() {
            if (this._isApplyingDraft) {
                return;
            }
            this.syncActiveDraftRecord();
            const saved = this.persistDraftsStore();
            if (saved) {
                this.isAutosaved = true;
                const now = new Date();
                this.lastSavedTime = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                this.saveStatusText = `Tersimpan di browser ${this.lastSavedTime}`;
            }
        },

        loadLegacyBackup() {
            // Pulihkan cadangan Bahasa Indonesia jika tersimpan di LocalStorage
            const storedBackup = localStorage.getItem('bikincv_id_backup');
            if (storedBackup) {
                try {
                    this.originalIndonesianBackup = JSON.parse(storedBackup);
                    this.hasIndonesianBackup = true;
                } catch (e) {
                    console.warn('Gagal memuat backup Bahasa Indonesia', e);
                }
            }
        },

        // Muat dari LocalStorage (Legacy helper)
        loadFromStorage() {
            const store = this.loadDraftsStore();
            this.drafts = store.drafts;
            this.activeDraftId = store.activeId;
            const active = this.drafts.find(d => d.id === this.activeDraftId) || this.drafts[0];
            if (active) {
                this.applyDraftRecord(active);
            }
            this.loadLegacyBackup();
        },

        // Ekspor Backup JSON
        exportJson() {
            const dataStr = 'data:text/json;charset=utf-8,' + encodeURIComponent(JSON.stringify({
                app: 'BikinCV',
                version: '1.0',
                exportedAt: new Date().toISOString(),
                cv: this.cv,
                docLanguage: this.docLanguage || 'id',
                selectedTemplate: this.selectedTemplate,
                selectedFont: this.selectedFont,
                docFontSize: this.docFontSize,
                docDensity: this.docDensity || 'density-normal',
                accentColor: this.accentColor,
                sectionOrder: this.sectionOrder
            }, null, 2));

            const dlAnchorElem = document.createElement('a');
            const safeName = (this.cv.personal.fullName || 'resume').toLowerCase().replace(/[^a-z0-9]/g, '-');
            dlAnchorElem.setAttribute('href', dataStr);
            dlAnchorElem.setAttribute('download', `cv-${safeName}.json`);
            dlAnchorElem.click();
        },

        // Import Restore JSON
        importJson(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                try {
                    const parsed = JSON.parse(e.target.result);
                    if (parsed.cv) {
                        this.cv = this.normalizeCvState(parsed.cv);
                        if (parsed.docLanguage) this.docLanguage = parsed.docLanguage;
                        if (parsed.selectedTemplate) this.selectedTemplate = parsed.selectedTemplate;
                        if (parsed.selectedFont) this.selectedFont = parsed.selectedFont;
                        if (parsed.docFontSize) this.docFontSize = parsed.docFontSize;
                        if (parsed.docDensity) this.docDensity = parsed.docDensity;
                        if (parsed.accentColor) this.accentColor = parsed.accentColor;
                        if (Array.isArray(parsed.sectionOrder)) {
                            this.sectionOrder = [...parsed.sectionOrder];
                        } else if (parsed.sectionOrder === null) {
                            this.sectionOrder = null;
                        }
                        this.saveToStorage();
                        this.$nextTick(() => this.applySectionOrder());
                        this.showToast('Data CV berhasil diimpor dari file JSON.', 'success', 'Impor berhasil');
                    } else {
                        this.showToast('Format file JSON tidak sesuai dengan standar BikinCV.', 'error', 'Format tidak valid');
                    }
                } catch (err) {
                    this.showToast('Gagal membaca file JSON. Pastikan file valid.', 'error', 'Impor gagal');
                }
                event.target.value = '';
            };
            reader.readAsText(file);
        },

        // Auto-Translate Seluruh Isi CV ke Bahasa Inggris (Google Gemini AI)
        translateAllToEnglish() {
            if (this.isTranslating) return;

            this.openConfirm({
                title: 'Terjemahkan ke Bahasa Inggris?',
                message: 'Seluruh isi CV akan diterjemahkan ke Bahasa Inggris standar ATS menggunakan Google Gemini AI. Salinan Bahasa Indonesia akan disimpan sebagai cadangan agar bisa dikembalikan kapan saja.',
                confirmText: 'Terjemahkan',
                onConfirm: () => {
                    this.performTranslateAllToEnglish();
                },
            });
        },

        async performTranslateAllToEnglish() {
            this.isTranslating = true;
            this.translationProgressText = 'Menghubungkan ke Google Gemini AI...';

            // Simpan snapshot cadangan bahasa Indonesia asli ke memori & LocalStorage
            this.originalIndonesianBackup = JSON.parse(JSON.stringify(this.cv));
            this.hasIndonesianBackup = true;
            try {
                localStorage.setItem('bikincv_id_backup', JSON.stringify(this.cv));
            } catch (e) {
                console.warn('Gagal menyimpan backup ke localStorage', e);
            }

            try {
                // Tahap 1: Coba translasi cerdas melalui Google Gemini AI Backend Proxy
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const aiResponse = await fetch('/cv/translate-ai', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ cv: this.cv })
                });

                if (aiResponse.ok) {
                    const result = await aiResponse.json();
                    if (result.success && result.cv) {
                        this.translationProgressText = 'Berhasil diterjemahkan oleh Google Gemini AI! Memoles tanggal & Action Verbs...';

                        // Terapkan hasil terjemahan AI
                        this.cv = this.normalizeCvState(result.cv);

                        // Ekstra sanitasi tanggal & Action Verbs pada seluruh seksi
                        if (Array.isArray(this.cv.experiences)) {
                            this.cv.experiences.forEach(exp => {
                                if (exp.startDate) exp.startDate = translateIndonesianDate(exp.startDate);
                                if (exp.endDate) exp.endDate = translateIndonesianDate(exp.endDate);
                                if (Array.isArray(exp.bullets)) {
                                    exp.bullets = exp.bullets.map(b => enhanceActionVerb(b));
                                }
                            });
                        }
                        if (Array.isArray(this.cv.educations)) {
                            this.cv.educations.forEach(edu => {
                                if (edu.startDate) edu.startDate = translateIndonesianDate(edu.startDate);
                                if (edu.endDate) edu.endDate = translateIndonesianDate(edu.endDate);
                            });
                        }
                        if (Array.isArray(this.cv.certifications)) {
                            this.cv.certifications.forEach(cert => {
                                if (cert.issueDate) cert.issueDate = translateIndonesianDate(cert.issueDate);
                                if (cert.expiryDate) cert.expiryDate = translateIndonesianDate(cert.expiryDate);
                            });
                        }
                        if (Array.isArray(this.cv.trainings)) {
                            this.cv.trainings.forEach(tr => {
                                if (tr.startDate) tr.startDate = translateIndonesianDate(tr.startDate);
                                if (tr.endDate) tr.endDate = translateIndonesianDate(tr.endDate);
                                if (tr.description) tr.description = enhanceActionVerb(tr.description);
                            });
                        }
                        if (Array.isArray(this.cv.projects)) {
                            this.cv.projects.forEach(proj => {
                                if (proj.description) proj.description = enhanceActionVerb(proj.description);
                            });
                        }

                        this.docLanguage = 'en';
                        this.saveToStorage();
                        this.checkPageOverflow();
                        setTimeout(() => this.checkPageOverflow(), 150);
                        this.showToast('Seluruh isi CV berhasil diterjemahkan ke Bahasa Inggris.', 'success', 'Terjemahan selesai');
                        return;
                    }
                }

                // Tahap 2: Fallback ke client-side translation jika server/Gemini sedang limit
                this.translationProgressText = 'Menggunakan fallback translator & penerjemah tanggal...';
                if (this.cv.personal.jobTitle) {
                    this.cv.personal.jobTitle = await translateText(this.cv.personal.jobTitle);
                }
                if (this.cv.personal.summary) {
                    this.cv.personal.summary = await translateText(this.cv.personal.summary);
                }
                if (this.cv.personal.location) {
                    this.cv.personal.location = await translateText(this.cv.personal.location);
                }

                if (Array.isArray(this.cv.experiences)) {
                    for (let i = 0; i < this.cv.experiences.length; i++) {
                        const exp = this.cv.experiences[i];
                        this.translationProgressText = `Menerjemahkan pengalaman kerja ${i + 1} dari ${this.cv.experiences.length}...`;
                        if (exp.position) {
                            exp.position = await translateText(exp.position);
                        }
                        if (exp.location) {
                            exp.location = await translateText(exp.location);
                        }
                        if (exp.startDate) {
                            exp.startDate = translateIndonesianDate(exp.startDate);
                        }
                        if (exp.endDate) {
                            exp.endDate = translateIndonesianDate(exp.endDate);
                        }
                        if (Array.isArray(exp.bullets)) {
                            for (let b = 0; b < exp.bullets.length; b++) {
                                if (exp.bullets[b] && exp.bullets[b].trim()) {
                                    const translated = await translateText(exp.bullets[b]);
                                    exp.bullets[b] = enhanceActionVerb(translated);
                                }
                            }
                        }
                    }
                }

                if (Array.isArray(this.cv.educations)) {
                    for (let i = 0; i < this.cv.educations.length; i++) {
                        const edu = this.cv.educations[i];
                        if (edu.degree) {
                            edu.degree = await translateText(edu.degree);
                        }
                        if (edu.location) {
                            edu.location = await translateText(edu.location);
                        }
                        if (edu.startDate) {
                            edu.startDate = translateIndonesianDate(edu.startDate);
                        }
                        if (edu.endDate) {
                            edu.endDate = translateIndonesianDate(edu.endDate);
                        }
                    }
                }

                if (Array.isArray(this.cv.certifications)) {
                    for (let i = 0; i < this.cv.certifications.length; i++) {
                        const cert = this.cv.certifications[i];
                        if (cert.name) cert.name = await translateText(cert.name);
                        if (cert.issuer) cert.issuer = await translateText(cert.issuer);
                        if (cert.issueDate) cert.issueDate = translateIndonesianDate(cert.issueDate);
                        if (cert.expiryDate) cert.expiryDate = translateIndonesianDate(cert.expiryDate);
                    }
                }

                if (Array.isArray(this.cv.projects)) {
                    for (let i = 0; i < this.cv.projects.length; i++) {
                        const proj = this.cv.projects[i];
                        if (proj.role) proj.role = await translateText(proj.role);
                        if (proj.description) proj.description = enhanceActionVerb(await translateText(proj.description));
                    }
                }

                if (Array.isArray(this.cv.trainings)) {
                    for (let i = 0; i < this.cv.trainings.length; i++) {
                        const tr = this.cv.trainings[i];
                        if (tr.title) tr.title = await translateText(tr.title);
                        if (tr.field) tr.field = await translateText(tr.field);
                        if (tr.subField) tr.subField = await translateText(tr.subField);
                        if (tr.location) tr.location = await translateText(tr.location);
                        if (tr.startDate) tr.startDate = translateIndonesianDate(tr.startDate);
                        if (tr.endDate) tr.endDate = translateIndonesianDate(tr.endDate);
                        if (tr.description) tr.description = enhanceActionVerb(await translateText(tr.description));
                    }
                }

                if (Array.isArray(this.cv.languages)) {
                    for (let i = 0; i < this.cv.languages.length; i++) {
                        const lang = this.cv.languages[i];
                        if (lang.name) lang.name = await translateText(lang.name);
                        if (lang.level) lang.level = await translateText(lang.level);
                        if (lang.info) lang.info = await translateText(lang.info);
                    }
                }

                if (Array.isArray(this.cv.skills?.categories)) {
                    for (let i = 0; i < this.cv.skills.categories.length; i++) {
                        const category = this.cv.skills.categories[i];
                        if (category?.title && category.title.trim()) {
                            category.title = await translateText(category.title);
                        }
                    }
                }

                this.docLanguage = 'en';
                this.saveToStorage();
                this.checkPageOverflow();
                setTimeout(() => this.checkPageOverflow(), 150);
                this.showToast('Seluruh isi CV berhasil diterjemahkan ke Bahasa Inggris.', 'success', 'Terjemahan selesai');
            } catch (err) {
                console.error('Error saat proses translasi:', err);
                this.showToast('Terjadi kendala saat menerjemahkan beberapa teks. Silakan periksa kembali formulir.', 'error', 'Terjemahan gagal');
            } finally {
                this.isTranslating = false;
                this.translationProgressText = '';
            }
        },

        // Kembalikan ke Versi Bahasa Indonesia Asli (Undo / Back)
        restoreOriginalIndonesian() {
            if (!this.originalIndonesianBackup) {
                try {
                    const storedBackup = localStorage.getItem('bikincv_id_backup');
                    if (storedBackup) {
                        this.originalIndonesianBackup = JSON.parse(storedBackup);
                        this.hasIndonesianBackup = true;
                    }
                } catch (e) {
                    console.warn('Gagal membaca cadangan dari localStorage', e);
                }
            }

            if (this.originalIndonesianBackup) {
                this.openConfirm({
                    title: 'Kembalikan versi Bahasa Indonesia?',
                    message: 'Terjemahan Bahasa Inggris akan dibatalkan dan seluruh isi CV dikembalikan ke salinan Bahasa Indonesia.',
                    confirmText: 'Kembalikan',
                    onConfirm: () => {
                        this.cv = this.normalizeCvState(JSON.parse(JSON.stringify(this.originalIndonesianBackup)));
                        this.docLanguage = 'id';
                        this.hasIndonesianBackup = false;
                        this.originalIndonesianBackup = null;
                        try {
                            localStorage.removeItem('bikincv_id_backup');
                        } catch (e) {}
                        this.saveToStorage();
                        this.checkPageOverflow();
                        setTimeout(() => this.checkPageOverflow(), 150);
                        this.showToast('Seluruh isi CV dikembalikan ke Bahasa Indonesia.', 'success', 'Bahasa dipulihkan');
                    },
                });
            } else {
                this.openConfirm({
                    title: 'Ubah bahasa dokumen?',
                    message: 'Cadangan teks Bahasa Indonesia tidak ditemukan. Apakah ingin mengubah bahasa template ke Bahasa Indonesia?',
                    confirmText: 'Ubah ke Indonesia',
                    onConfirm: () => {
                        this.docLanguage = 'id';
                        this.saveToStorage();
                        this.checkPageOverflow();
                        setTimeout(() => this.checkPageOverflow(), 150);
                        this.showToast('Bahasa template diubah ke Bahasa Indonesia.', 'info', 'Bahasa diperbarui');
                    },
                });
            }
        },

        // Upload & Kompresi Foto Profil (Client-Side Canvas)
        handlePhotoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                this.showToast('Silakan pilih file gambar (JPG, PNG, atau WebP).', 'warning', 'Format tidak didukung');
                return;
            }

            if (file.size > 3 * 1024 * 1024) {
                this.showToast('Ukuran file terlalu besar. Maksimal 3MB.', 'warning', 'File terlalu besar');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    const maxDim = 400; // Ukuran tajam untuk A4 print
                    let width = img.width;
                    let height = img.height;

                    if (width > height) {
                        if (width > maxDim) {
                            height = Math.round((height * maxDim) / width);
                            width = maxDim;
                        }
                    } else {
                        if (height > maxDim) {
                            width = Math.round((width * maxDim) / height);
                            height = maxDim;
                        }
                    }

                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, width, height);

                    const compressedDataUrl = canvas.toDataURL('image/jpeg', 0.88);
                    this.cv.personal.photo = compressedDataUrl;
                    this.saveToStorage();
                    this.checkPageOverflow();
                    setTimeout(() => this.checkPageOverflow(), 100);
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
            event.target.value = '';
        },

        // Hapus Foto Profil
        removePhoto() {
            this.cv.personal.photo = '';
            this.saveToStorage();
            this.checkPageOverflow();
        },

        // Bersihkan seluruh form
        resetForm() {
            this.openConfirm({
                title: 'Kosongkan formulir?',
                message: 'Semua data CV yang sedang diketik akan dihapus dan tidak dapat dikembalikan.',
                confirmText: 'Kosongkan',
                cancelText: 'Batal',
                tone: 'danger',
                onConfirm: () => {
                    this.cv = {
                        personal: {
                            fullName: '', jobTitle: '', email: '', phone: '', location: '',
                            linkedin: '', github: '', website: '', summary: '',
                            photo: '', photoShape: 'rounded', photoSize: 96
                        },
                        experiences: [],
                        educations: [],
                        skills: this.normalizeSkills(null),
                        certifications: [],
                        projects: [],
                        trainings: [],
                        languages: []
                    };
                    this.dismissSampleBanner();
                    this.saveToStorage();
                    this.checkPageOverflow();
                    this.showToast('Formulir CV dikosongkan.', 'info', 'Formulir direset');
                },
            });
        },

        isShowingDefaultSample() {
            return this.cv?.personal?.fullName === DEFAULT_CV_DATA.personal.fullName
                && this.cv?.personal?.email === DEFAULT_CV_DATA.personal.email;
        },

        isUntouchedSample(lang = null) {
            const target = (lang || this.docLanguage) === 'en' ? DEFAULT_CV_DATA_EN : DEFAULT_CV_DATA;

            return this.cv?.personal?.fullName === target.personal.fullName
                && this.cv?.personal?.email === target.personal.email
                && this.cv?.personal?.summary === target.personal.summary;
        },

        setDocumentLanguage(lang) {
            const nextLang = lang === 'en' ? 'en' : 'id';
            if (this.docLanguage === nextLang) {
                return;
            }

            const wasUntouchedSample = this.isUntouchedSample(this.docLanguage);
            this.docLanguage = nextLang;

            if (wasUntouchedSample) {
                const sample = nextLang === 'en' ? DEFAULT_CV_DATA_EN : DEFAULT_CV_DATA;
                this.cv = this.normalizeCvState(JSON.parse(JSON.stringify(sample)));
            }

            this.saveToStorage();
            this.checkPageOverflow();
            setTimeout(() => this.checkPageOverflow(), 120);

            if (nextLang === 'en') {
                this.showToast(
                    wasUntouchedSample
                        ? 'Template & contoh CV diubah ke English (ATS). Langsung edit atau klik Mulai Kosong.'
                        : 'Judul & label semua template diubah ke English (ATS). Kamu bisa langsung mengetik dalam Bahasa Inggris.',
                    'success',
                    'Mode English (ATS)'
                );
            } else {
                this.showToast(
                    'Judul & label semua template diubah ke Bahasa Indonesia.',
                    'info',
                    'Mode Bahasa Indonesia'
                );
            }
        },

        dismissSampleBanner() {
            this.showSampleBanner = false;
            try {
                localStorage.setItem('bikincv_sample_banner_dismissed', '1');
            } catch {
                // ignore storage quota errors
            }
        },

        // Laporan Audit ATS Mendalam
        get atsAudit() {
            const p = this.cv.personal;
            const actionVerbsList = [
                'merancang', 'membangun', 'mengembangkan', 'memimpin', 'meningkatkan', 'mengurangi',
                'mengoptimalkan', 'mengintegrasikan', 'mengotomatisasi', 'menganalisis', 'menyusun',
                'mengelola', 'mengoordinasikan', 'mengarahkan', 'mendelegasikan', 'membimbing',
                'berkolaborasi', 'menerapkan', 'mengimplementasikan', 'memelihara', 'menyelesaikan',
                'mempercepat', 'memaksimalkan', 'mencapai', 'menguji', 'memodernisasi', 'menghemat',
                'mendukung', 'menginisiasi', 'meluncurkan', 'mengaudit',
                'spearheaded', 'developed', 'engineered', 'led', 'optimized', 'reduced', 'increased',
                'managed', 'designed', 'built', 'architected', 'implemented', 'automated', 'integrated',
                'coordinated', 'directed', 'delegated', 'mentored', 'collaborated', 'analyzed',
                'delivered', 'launched', 'streamlined', 'improved', 'maintained', 'resolved',
                'accelerated', 'tested', 'migrated', 'created', 'achieved', 'maximized', 'established'
            ];

            // 1. Kategori Kontak (Max: 25)
            const contactItems = [
                {
                    title: 'Nama Lengkap Profesional',
                    passed: !!(p.fullName && p.fullName.trim().length >= 3),
                    tip: 'Cantumkan nama lengkap tanpa nama panggilan singkatan',
                    section: 'personal',
                    points: 5
                },
                {
                    title: 'Target Posisi / Jabatan Pekerjaan',
                    passed: !!(p.jobTitle && p.jobTitle.trim().length >= 3),
                    tip: 'Cantumkan posisi spesifik agar ATS mencocokkan relevansi loker',
                    section: 'personal',
                    points: 5
                },
                {
                    title: 'Alamat Email Aktif & Valid',
                    passed: !!(p.email && p.email.includes('@') && p.email.includes('.')),
                    tip: 'Gunakan email profesional berformat namamu@gmail.com',
                    section: 'personal',
                    points: 5
                },
                {
                    title: 'Nomor WhatsApp / Telepon',
                    passed: !!(p.phone && p.phone.trim().length >= 7),
                    tip: 'Pastikan nomor mudah dihubungi oleh HRD',
                    section: 'personal',
                    points: 5
                },
                {
                    title: 'Domisili / Kota Tempat Tinggal',
                    passed: !!(p.location && p.location.trim().length >= 3),
                    tip: 'Sertakan kota dan negara (contoh: Jakarta, Indonesia)',
                    section: 'personal',
                    points: 5
                }
            ];

            // 2. Kategori Ringkasan Profil (Max: 15)
            const summaryLen = p.summary ? p.summary.trim().length : 0;
            const summaryItems = [
                {
                    title: 'Ringkasan Profil Memikat (80 - 400 karakter)',
                    passed: summaryLen >= 80,
                    tip: summaryLen === 0 ? 'Tulis 2-3 kalimat pengantar keahlianmu' : (summaryLen < 80 ? 'Ringkasan masih terlalu singkat (minimal 80 karakter)' : 'Panjang ringkasan sudah sangat ideal'),
                    section: 'summary',
                    points: 15
                }
            ];

            // 3. Kategori Pengalaman Kerja & Portofolio (Max: 30)
            const hasExp = Array.isArray(this.cv.experiences) && this.cv.experiences.length > 0;
            const hasProjects = Array.isArray(this.cv.projects)
                && this.cv.projects.some(pr => pr && ((pr.name && pr.name.trim()) || (pr.description && pr.description.trim())));
            let hasBullets = false;
            let hasActionVerbs = false;
            let hasMetrics = false;

            const metricRegex = /\d+|%|rp|usd|juta|ribu/i;
            const scanTextForImpact = (text) => {
                if (!text || !text.trim()) return;
                const cleanedFirstWord = text.trim().replace(/^[^\p{L}]+/u, '').split(/\s+/)[0]?.toLowerCase() || '';
                if (cleanedFirstWord && actionVerbsList.some(v => cleanedFirstWord === v || cleanedFirstWord.startsWith(v))) {
                    hasActionVerbs = true;
                }
                if (metricRegex.test(text)) {
                    hasMetrics = true;
                }
            };

            if (hasExp) {
                this.cv.experiences.forEach(exp => {
                    if (Array.isArray(exp.bullets) && exp.bullets.length > 0) {
                        exp.bullets.forEach(b => {
                            if (b && b.trim().length > 0) {
                                hasBullets = true;
                                scanTextForImpact(b);
                            }
                        });
                    }
                });
            }

            if (hasProjects) {
                this.cv.projects.forEach(pr => {
                    if (pr?.description) {
                        scanTextForImpact(pr.description);
                    }
                });
            }

            const expItems = [
                {
                    title: 'Minimal 1 Pengalaman Kerja atau Proyek Relevan',
                    passed: hasExp || hasProjects,
                    tip: !hasExp && hasProjects
                        ? 'Proyek portofolio terdeteksi. Tambahkan magang/pengalaman kerja jika ada untuk dampak lebih kuat.'
                        : 'Tambahkan minimal 1 pengalaman kerja, magang, atau proyek portofolio relevan.',
                    section: 'experience',
                    points: 10
                },
                {
                    title: 'Poin Pencapaian Terstruktur (Bullet Points)',
                    passed: hasBullets,
                    tip: !hasExp && hasProjects
                        ? 'Jika sudah memiliki magang/organisasi, tambahkan poin pencapaian di Pengalaman Kerja.'
                        : 'Tulis tanggung jawab dalam poin-poin terpisah, bukan paragraf panjang',
                    section: 'experience',
                    points: 8
                },
                {
                    title: 'Penggunaan Kata Kerja Kuat (Action Verbs)',
                    passed: hasActionVerbs,
                    tip: 'Awali poin dengan kata kerja aksi aktif (misal: Merancang, Memimpin, Mengoptimalkan, Menganalisis)',
                    section: 'experience',
                    points: 7
                },
                {
                    title: 'Menyertakan Angka / Hasil Terukur (Formula XYZ)',
                    passed: hasMetrics,
                    tip: 'Sertakan metrik nyata (contoh: "Meningkatkan 30%", "Memproses 500rb data")',
                    section: 'experience',
                    points: 5
                }
            ];

            // 4. Kategori Pendidikan (Max: 15)
            const hasEdu = this.cv.educations && this.cv.educations.length > 0;
            const hasDegree = hasEdu && !!this.cv.educations[0].degree;
            const eduItems = [
                {
                    title: 'Riwayat Pendidikan Formal',
                    passed: hasEdu,
                    tip: 'Cantumkan universitas atau sekolah terakhir',
                    section: 'education',
                    points: 10
                },
                {
                    title: 'Gelar / Jurusan & Tahun Lulus Jelas',
                    passed: hasDegree,
                    tip: 'Sebutkan jurusan spesifik dan tahun kelulusan',
                    section: 'education',
                    points: 5
                }
            ];

            // 5. Kategori Keahlian (Max: 15)
            const totalSkills = this.totalSkillCount;
            const skillItems = [
                {
                    title: 'Minimal 6 Keahlian Terdaftar',
                    passed: totalSkills >= 6,
                    tip: `Saat ini ada ${totalSkills} keahlian terdaftar. Tambahkan minimal 6 keahlian / kata kunci relevan`,
                    section: 'skills',
                    points: 15
                }
            ];

            // Hitung total skor dari seluruh checklist
            const calculateCategory = (items) => {
                let earned = 0;
                let max = 0;
                items.forEach(it => {
                    max += it.points;
                    if (it.passed) earned += it.points;
                });
                return { items, earned, max, pct: Math.round((earned / max) * 100) };
            };

            const catContact = calculateCategory(contactItems);
            const catSummary = calculateCategory(summaryItems);
            const catExp = calculateCategory(expItems);
            const catEdu = calculateCategory(eduItems);
            const catSkill = calculateCategory(skillItems);

            const totalScore = Math.min(100, catContact.earned + catSummary.earned + catExp.earned + catEdu.earned + catSkill.earned);

            return {
                totalScore,
                categories: [
                    { name: 'Data Diri & Kontak', ...catContact },
                    { name: 'Ringkasan Profil', ...catSummary },
                    { name: 'Pengalaman Kerja & Aksi', ...catExp },
                    { name: 'Pendidikan', ...catEdu },
                    { name: 'Keahlian (Skills)', ...catSkill }
                ]
            };
        },

        // Helper label skor ATS
        get atsScore() {
            return this.atsAudit.totalScore;
        },

        get atsBadge() {
            const score = this.atsScore;
            if (score >= 85) return { label: 'Sangat Siap ATS', color: 'emerald', bg: 'bg-emerald-500', text: 'text-emerald-700' };
            if (score >= 60) return { label: 'Cukup Baik', color: 'amber', bg: 'bg-amber-500', text: 'text-amber-700' };
            return { label: 'Perlu Dilengkapi', color: 'rose', bg: 'bg-rose-500', text: 'text-rose-700' };
        },

        // Jump langsung ke form section dari modal audit
        jumpToSection(sectionName) {
            this.activeSection = sectionName;
            this.showAtsAuditModal = false;
            this.mobileTab = 'form';
        },

        // Pengurutan (Reorder) Pengalaman Kerja
        moveExperience(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.experiences.length) return;
            const item = this.cv.experiences.splice(index, 1)[0];
            this.cv.experiences.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addExperience() {
            if (!Array.isArray(this.cv.experiences)) this.cv.experiences = [];
            this.cv.experiences.push({
                id: 'exp_' + Date.now(),
                company: '',
                position: '',
                location: '',
                startDate: '',
                endDate: '',
                isCurrent: false,
                bullets: ['']
            });
            this.activeSection = 'experience';
            this.checkPageOverflow();
        },
        // Helper pemulihan item yang baru dihapus via toast Undo
        showUndoRemoveToast(label, restoreCallback) {
            this.showToast(
                `${label} telah dihapus.`,
                'info',
                'Item dihapus',
                {
                    label: 'Urungkan',
                    handler: () => {
                        restoreCallback();
                        this.saveToStorage();
                        this.checkPageOverflow();
                        this.showToast('Data berhasil dikembalikan.', 'success', 'Dikembalikan');
                    },
                },
            );
        },

        removeExperience(index) {
            if (!Array.isArray(this.cv.experiences) || index < 0 || index >= this.cv.experiences.length) return;
            const [removed] = this.cv.experiences.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Pengalaman kerja', () => {
                if (!Array.isArray(this.cv.experiences)) this.cv.experiences = [];
                this.cv.experiences.splice(Math.min(index, this.cv.experiences.length), 0, snapshot);
            });
        },
        addBullet(expIndex) {
            this.cv.experiences[expIndex].bullets.push('');
            this.checkPageOverflow();
        },
        removeBullet(expIndex, bulletIndex) {
            const exp = this.cv.experiences?.[expIndex];
            if (!exp || !Array.isArray(exp.bullets) || bulletIndex < 0 || bulletIndex >= exp.bullets.length) return;
            const [removed] = exp.bullets.splice(bulletIndex, 1);
            const snapshot = String(removed ?? '');
            this.checkPageOverflow();
            if (snapshot.trim() !== '') {
                this.showUndoRemoveToast('Poin pencapaian', () => {
                    const targetExp = this.cv.experiences?.[expIndex];
                    if (targetExp && Array.isArray(targetExp.bullets)) {
                        targetExp.bullets.splice(Math.min(bulletIndex, targetExp.bullets.length), 0, snapshot);
                    }
                });
            }
        },

        // Pengurutan (Reorder) Pendidikan
        moveEducation(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.educations.length) return;
            const item = this.cv.educations.splice(index, 1)[0];
            this.cv.educations.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addEducation() {
            if (!Array.isArray(this.cv.educations)) this.cv.educations = [];
            this.cv.educations.push({
                id: 'edu_' + Date.now(),
                institution: '',
                degree: '',
                location: '',
                startDate: '',
                endDate: '',
                gpa: ''
            });
            this.activeSection = 'education';
            this.checkPageOverflow();
        },
        removeEducation(index) {
            if (!Array.isArray(this.cv.educations) || index < 0 || index >= this.cv.educations.length) return;
            const [removed] = this.cv.educations.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Riwayat pendidikan', () => {
                if (!Array.isArray(this.cv.educations)) this.cv.educations = [];
                this.cv.educations.splice(Math.min(index, this.cv.educations.length), 0, snapshot);
            });
        },

        // Skills
        findSkillCategory(categoryId) {
            if (!this.cv.skills || !Array.isArray(this.cv.skills.categories)) {
                this.cv.skills = this.normalizeSkills(this.cv.skills);
            }
            return this.cv.skills.categories.find(category => category.id === categoryId) || null;
        },
        addSkillTag(categoryId, event) {
            const category = this.findSkillCategory(categoryId);
            const input = event?.target;
            if (!category) {
                if (input) input.value = '';
                return;
            }

            const values = String(input?.value || '')
                .split(',')
                .map(value => value.trim())
                .filter(Boolean);

            if (values.length === 0) return;

            let changed = false;
            values.forEach(value => {
                if (!category.items.includes(value)) {
                    category.items.push(value);
                    changed = true;
                }
            });

            if (input) input.value = '';
            if (changed) this.checkPageOverflow();
        },
        removeSkillTag(categoryId, index) {
            const category = this.findSkillCategory(categoryId);
            if (!category || index < 0 || index >= category.items.length) return;
            category.items.splice(index, 1);
            this.checkPageOverflow();
        },
        addSkillCategory() {
            if (!this.cv.skills || !Array.isArray(this.cv.skills.categories)) {
                this.cv.skills = this.normalizeSkills(this.cv.skills);
            }

            let id;
            do {
                id = `skill_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 7)}`;
            } while (this.cv.skills.categories.some(category => category.id === id));

            this.cv.skills.categories.push({ id, title: '', items: [] });
            this.activeSection = 'skills';
            this.checkPageOverflow();
        },
        removeSkillCategory(categoryId) {
            if (!this.cv.skills || !Array.isArray(this.cv.skills.categories)) {
                this.cv.skills = this.normalizeSkills(this.cv.skills);
            }
            const index = this.cv.skills.categories.findIndex(category => category.id === categoryId);
            if (index === -1) return;
            const [removed] = this.cv.skills.categories.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Kategori keahlian', () => {
                if (!this.cv.skills || !Array.isArray(this.cv.skills.categories)) {
                    this.cv.skills = this.normalizeSkills(this.cv.skills);
                }
                this.cv.skills.categories.splice(Math.min(index, this.cv.skills.categories.length), 0, snapshot);
            });
        },
        moveSkillCategory(index, direction) {
            const categories = this.cv?.skills?.categories;
            if (!Array.isArray(categories)) return;
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= categories.length) return;
            const [category] = categories.splice(index, 1);
            categories.splice(targetIndex, 0, category);
            this.checkPageOverflow();
        },

        // Pengurutan (Reorder) Proyek
        moveProject(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.projects.length) return;
            const item = this.cv.projects.splice(index, 1)[0];
            this.cv.projects.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addProject() {
            if (!Array.isArray(this.cv.projects)) this.cv.projects = [];
            this.cv.projects.push({
                id: 'proj_' + Date.now(),
                name: '',
                role: '',
                link: '',
                description: ''
            });
            this.activeSection = 'projects';
            this.checkPageOverflow();
        },
        removeProject(index) {
            if (!Array.isArray(this.cv.projects) || index < 0 || index >= this.cv.projects.length) return;
            const [removed] = this.cv.projects.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Proyek', () => {
                if (!Array.isArray(this.cv.projects)) this.cv.projects = [];
                this.cv.projects.splice(Math.min(index, this.cv.projects.length), 0, snapshot);
            });
        },

        // Sertifikasi
        moveCertification(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.certifications.length) return;
            const item = this.cv.certifications.splice(index, 1)[0];
            this.cv.certifications.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addCertification() {
            if (!Array.isArray(this.cv.certifications)) this.cv.certifications = [];
            this.cv.certifications.push({
                id: 'cert_' + Date.now(),
                name: '',
                issuer: '',
                score: '',
                issueDate: '',
                expiryDate: '',
                year: ''
            });
            this.activeSection = 'certifications';
            this.checkPageOverflow();
        },
        removeCertification(index) {
            if (!Array.isArray(this.cv.certifications) || index < 0 || index >= this.cv.certifications.length) return;
            const [removed] = this.cv.certifications.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Sertifikasi', () => {
                if (!Array.isArray(this.cv.certifications)) this.cv.certifications = [];
                this.cv.certifications.splice(Math.min(index, this.cv.certifications.length), 0, snapshot);
            });
        },

        // Pelatihan / Seminar
        moveTraining(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.trainings.length) return;
            const item = this.cv.trainings.splice(index, 1)[0];
            this.cv.trainings.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addTraining() {
            if (!Array.isArray(this.cv.trainings)) this.cv.trainings = [];
            this.cv.trainings.push({
                id: 'train_' + Date.now(),
                institution: '',
                title: '',
                field: '',
                subField: '',
                location: '',
                startDate: '',
                endDate: '',
                description: ''
            });
            this.activeSection = 'trainings';
            this.checkPageOverflow();
        },
        removeTraining(index) {
            if (!Array.isArray(this.cv.trainings) || index < 0 || index >= this.cv.trainings.length) return;
            const [removed] = this.cv.trainings.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Pelatihan', () => {
                if (!Array.isArray(this.cv.trainings)) this.cv.trainings = [];
                this.cv.trainings.splice(Math.min(index, this.cv.trainings.length), 0, snapshot);
            });
        },

        // Bahasa yang Dikuasai
        moveLanguage(index, direction) {
            const targetIndex = index + direction;
            if (targetIndex < 0 || targetIndex >= this.cv.languages.length) return;
            const item = this.cv.languages.splice(index, 1)[0];
            this.cv.languages.splice(targetIndex, 0, item);
            this.checkPageOverflow();
        },
        addLanguage() {
            if (!Array.isArray(this.cv.languages)) this.cv.languages = [];
            this.cv.languages.push({
                id: 'lang_' + Date.now(),
                name: '',
                level: '',
                info: ''
            });
            this.activeSection = 'languages';
            this.checkPageOverflow();
        },
        removeLanguage(index) {
            if (!Array.isArray(this.cv.languages) || index < 0 || index >= this.cv.languages.length) return;
            const [removed] = this.cv.languages.splice(index, 1);
            const snapshot = JSON.parse(JSON.stringify(removed));
            this.checkPageOverflow();
            this.showUndoRemoveToast('Bahasa', () => {
                if (!Array.isArray(this.cv.languages)) this.cv.languages = [];
                this.cv.languages.splice(Math.min(index, this.cv.languages.length), 0, snapshot);
            });
        },
        // Deteksi dan atur pemotongan halaman fisik A4 (297mm = 1122.5px pada 96 DPI)
        // Pengukuran dilakukan selalu pada skala asli 1:1 independen dari zoom tampilan layar
        checkPageOverflow() {
            this.$nextTick(() => {
                const sheet = document.getElementById('cv-sheet');
                if (!sheet) return;

                // Nonaktifkan sementara transform pada scaler saat mengukur agar dimensi selalu 100% presisi 1:1 A4
                const scaler = document.getElementById('cv-sheet-scaler');
                const prevTransform = scaler ? scaler.style.transform : '';
                const prevTransition = scaler ? scaler.style.transition : '';
                if (scaler) {
                    scaler.style.transition = 'none';
                    scaler.style.transform = 'none';
                }

                // 1. Bersihkan shim pemisah halaman lama sebelum kalkulasi
                const oldShims = sheet.querySelectorAll('.cv-page-break-shim');
                oldShims.forEach(el => el.remove());

                const a4HeightPx = 1122.52; // Tinggi 1 lembar A4 pada 96 DPI
                const sheetRect = sheet.getBoundingClientRect();

                // Cari template wrapper yang aktif sesuai template yang dipilih
                const activeWrapper = sheet.querySelector(`[data-template-id="${this.selectedTemplate}"]`)
                    || sheet.querySelector(`[x-show*="${this.selectedTemplate}"]`);
                const templateBody = activeWrapper
                    ? (activeWrapper.classList.contains('cv-template-body') ? activeWrapper : activeWrapper.querySelector('.cv-template-body'))
                    : (Array.from(sheet.querySelectorAll('.cv-template-body')).find(el => el.offsetParent !== null) || sheet.querySelector('.cv-template-body'));

                if (!templateBody) {
                    if (scaler) {
                        scaler.style.transform = prevTransform;
                        scaler.style.transition = prevTransition;
                    }
                    return;
                }

                // Ukur tinggi konten sebenarnya dari template body secara unscaled 1:1
                const rawHeight = templateBody.getBoundingClientRect().height;
                if (rawHeight <= 10) {
                    if (scaler) {
                        scaler.style.transform = prevTransform;
                        scaler.style.transition = prevTransition;
                    }
                    // Jika elemen belum ter-render sempurna oleh Alpine, jadwalkan pengecekan ulang
                    setTimeout(() => this.checkPageOverflow(), 60);
                    return;
                }
                const contentHeight = rawHeight;
                let calculatedPages = Math.max(1, Math.ceil((contentHeight - 15) / a4HeightPx));

                // 2. Jika dokumen lebih dari 1 halaman, periksa elemen yang memotong garis batas
                if (calculatedPages > 1) {
                    // Kumpulkan blok konten: prioritaskan item detail (.break-inside-avoid, article), lalu section jika berupa heading yatim
                    const itemCandidates = Array.from(templateBody.querySelectorAll('.break-inside-avoid, article'));
                    const sectionCandidates = Array.from(templateBody.querySelectorAll('section'));

                    for (let p = 1; p < 8; p++) {
                        const boundaryY = p * a4HeightPx;
                        const dangerTop = boundaryY - 65; // Batas margin bawah lembar p (area bahaya sebelum pembatas)
                        const safeBottom = boundaryY + 45; // Batas margin atas lembar p+1 (setelah pembatas)

                        let targetCandidate = null;

                        // Cek item terlebih dahulu
                        for (const el of itemCandidates) {
                            const elRect = el.getBoundingClientRect();
                            const elTop = elRect.top - sheetRect.top;
                            const elBottom = elRect.bottom - sheetRect.top;

                            if (elBottom < dangerTop) continue;

                            if ((elTop < boundaryY && elBottom > dangerTop && elTop > (p - 1) * a4HeightPx + 80) ||
                                (elTop >= dangerTop && elTop < safeBottom)) {
                                targetCandidate = el;
                                break;
                            }
                        }

                        // Jika tidak ada item yang memotong, cek apakah ada header section yang terpotong di tepi bawah
                        if (!targetCandidate) {
                            for (const sec of sectionCandidates) {
                                const secRect = sec.getBoundingClientRect();
                                const secTop = secRect.top - sheetRect.top;
                                const secBottom = secRect.bottom - sheetRect.top;

                                if (secBottom < dangerTop) continue;

                                if (secTop >= dangerTop - 35 && secTop < safeBottom && secTop > (p - 1) * a4HeightPx + 80) {
                                    targetCandidate = sec;
                                    break;
                                }
                            }
                        }

                        if (targetCandidate) {
                            const candTop = targetCandidate.getBoundingClientRect().top - sheetRect.top;
                            const gapNeeded = safeBottom - candTop;
                            if (gapNeeded > 0 && gapNeeded < a4HeightPx) {
                                const shim = document.createElement('div');
                                shim.className = 'cv-page-break-shim no-print w-full block pointer-events-none';
                                shim.style.display = 'block';
                                shim.style.width = '100%';
                                shim.style.height = `${Math.ceil(gapNeeded)}px`;
                                shim.style.minHeight = `${Math.ceil(gapNeeded)}px`;
                                shim.style.clear = 'both';
                                targetCandidate.parentNode.insertBefore(shim, targetCandidate);
                            }
                        } else {
                            const contentBottom = templateBody.getBoundingClientRect().bottom - sheetRect.top;
                            if (contentBottom <= boundaryY) {
                                break;
                            }
                        }
                    }

                    // Hitung ulang total pages setelah penyesuaian shim pada skala asli
                    const updatedHeight = templateBody.getBoundingClientRect().height;
                    calculatedPages = Math.max(1, Math.ceil((updatedHeight - 15) / a4HeightPx));
                }

                // Pulihkan kembali transform scaler tampilan layar secara instan
                if (scaler) {
                    scaler.style.transform = prevTransform;
                    scaler.style.transition = prevTransition;
                }

                this.totalPages = calculatedPages;
                this.isPageOverflowing = calculatedPages > 1;
            });
        },

        // Toggle preferensi sembunyikan tips unduh PDF
        toggleDontShowPrintGuide() {
            this.dontShowPrintGuide = !this.dontShowPrintGuide;
            localStorage.setItem('bikincv_hide_print_tips', this.dontShowPrintGuide ? 'true' : 'false');
        },

        // Trigger unduh PDF dengan modal panduan cerdas jika belum diceklis jangan tampilkan
        triggerDownloadPdf() {
            if (this.dontShowPrintGuide) {
                this.printCv();
            } else {
                this.showPrintGuideModal = true;
            }
        },

        // Print CV langsung menggunakan browser print dialog
        printCv() {
            const previousTitle = document.title;
            const previousTab = this.mobileTab;
            const safeName = this.cv.personal.fullName ? this.cv.personal.fullName.trim() : 'Resume';
            document.title = `${safeName} - ATS Resume`;

            // Pastikan tab preview aktif sebelum print (untuk antisipasi mobile screen)
            this.mobileTab = 'preview';

            // Beri sedikit jeda render sebelum membuka print dialog browser
            setTimeout(() => {
                window.print();
                setTimeout(() => {
                    document.title = previousTitle;
                    this.mobileTab = previousTab;
                }, 500);
            }, 60);
        },

        ...cvRefineMethods,
        ...cvDraftsMethods,
        ...cvKeywordMethods
    };
};

function initBikincvIntro() {
    const intro = document.getElementById('bikincv-intro');

    if (!intro) {
        return;
    }

    let removed = false;
    const removeIntro = () => {
        if (removed) {
            return;
        }
        removed = true;
        intro.remove();
    };

    const dismissIntro = () => {
        if (removed) {
            return;
        }
        intro.classList.add('bikincv-intro-leaving');
        window.setTimeout(removeIntro, 180);
    };

    if (document.documentElement.classList.contains('bikincv-intro-skip')
        || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        removeIntro();

        return;
    }

    intro.addEventListener('click', dismissIntro, { once: true });

    intro.addEventListener('animationend', (event) => {
        if (event.target === intro && event.animationName === 'bikincv-intro-out') {
            removeIntro();
        }
    });

    window.setTimeout(removeIntro, 2200);
}

initBikincvIntro();
initDonationModal();

window.Alpine = Alpine;
Alpine.start();
