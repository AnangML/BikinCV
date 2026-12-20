export function createCvKeywordState() {
    return {
        atsModalTab: 'audit',
        jobDescriptionText: '',
        keywordMatchResult: null,
    };
}

const CURATED_PHRASES = [
    'rest api', 'restful api', 'graphql', 'tailwind css', 'spring boot', 'react native',
    'next.js', 'node.js', 'vue.js', 'nuxt.js', 'angular', 'asp.net', 'dot net', '.net',
    'sql server', 'google cloud', 'cloud computing', 'power bi', 'data analysis',
    'data analyst', 'data engineering', 'data science', 'machine learning', 'deep learning',
    'artificial intelligence', 'unit testing', 'automated testing', 'integration testing',
    'problem solving', 'project management', 'product management', 'agile', 'scrum',
    'kanban', 'ci/cd', 'devops', 'version control', 'computer networking', 'network security',
    'active directory', 'technical support', 'helpdesk', 'it support', 'system administration',
    'database management', 'web development', 'backend development', 'frontend development',
    'full stack', 'fullstack', 'microservices', 'design patterns', 'clean architecture',
    'object oriented', 'oop', 'docker', 'kubernetes', 'terraform', 'jenkins', 'github actions',
    'gitlab ci', 'aws', 'gcp', 'azure', 'linux', 'nginx', 'apache', 'redis', 'elasticsearch',
    'rabbitmq', 'kafka', 'mysql', 'postgresql', 'mongodb', 'sqlite', 'oracle', 'firebase',
    'supabase', 'laravel', 'symfony', 'codeigniter', 'django', 'flask', 'fastapi', 'express.js',
    'nestjs', 'flutter', 'kotlin', 'swift', 'golang', 'python', 'javascript', 'typescript',
    'php', 'java', 'c++', 'c#', 'html', 'html5', 'css', 'css3', 'bootstrap', 'sass', 'vite',
    'webpack', 'postman', 'swagger', 'openapi', 'figma', 'jira', 'trello', 'notion', 'git',
    'github', 'gitlab', 'bitbucket', 'mikrotik', 'cisco', 'ccna', 'vlan', 'tcp/ip', 'dns',
    'dhcp', 'vpn', 'firewall', 'troubleshoot', 'troubleshooting', 'monitoring', 'cybersecurity',
    'oauth', 'jwt', 'rbac', 'seo', 'ui/ux', 'wcag', 'excel', 'tableau', 'looker', 'communication',
    'teamwork', 'team work', 'leadership', 'collaboration', 'analytical',
];

const SHORT_TECH_TOKENS = new Set([
    'go', 'ai', 'ml', 'ui', 'ux', 'qa', 'ci', 'cd', 'ip', 'os', 'it', 'db', 'bi', 'js', 'ts', 'pr', 'ad', 'vm', 'c', 'r',
]);

const STOPWORDS = new Set([
    // Indonesia
    'yang', 'dan', 'atau', 'dengan', 'untuk', 'dalam', 'pada', 'dari', 'akan', 'dapat', 'bisa',
    'kami', 'kita', 'anda', 'kamu', 'saya', 'mereka', 'adalah', 'merupakan', 'yaitu', 'yakni',
    'serta', 'juga', 'secara', 'lebih', 'kurang', 'sangat', 'harus', 'wajib', 'sebagai', 'oleh',
    'terhadap', 'antara', 'tanpa', 'hingga', 'sampai', 'setelah', 'sebelum', 'selama', 'saat',
    'ketika', 'agar', 'karena', 'sehingga', 'namun', 'tetapi', 'tapi', 'jika', 'bila', 'kalau',
    'bahwa', 'telah', 'sudah', 'belum', 'sedang', 'akan', 'hanya', 'semua', 'setiap', 'beberapa',
    'banyak', 'sedikit', 'lain', 'lainnya', 'seperti', 'misalnya', 'contoh', 'termasuk', 'terkait',
    'melalui', 'menjadi', 'memiliki', 'punya', 'mampu', 'membuat', 'melakukan', 'mengerjakan',
    'membantu', 'mendukung', 'kerja', 'bekerja', 'posisi', 'lowongan', 'pekerjaan', 'perusahaan',
    'minimal', 'maksimal', 'tahun', 'bulan', 'hari', 'pengalaman', 'lulusan', 'pendidikan',
    'persyaratan', 'kualifikasi', 'tanggung', 'jawab', 'deskripsi', 'tugas', 'benefit', 'gaji',
    'lokasi', 'jakarta', 'bandung', 'surabaya', 'tangerang', 'bekasi', 'depok', 'bogor', 'yogyakarta',
    'indonesia', 'remote', 'hybrid', 'onsite', 'full', 'time', 'part', 'intern', 'internship', 'magang',
    'nilai', 'tambah', 'diutamakan', 'lebih', 'disukai', 'baik', 'kuat', 'tinggi', 'cepat', 'kreatif',
    'aktif', 'teliti', 'jujur', 'bertanggung', 'biasa', 'terbiasa', 'memahami', 'menguasai', 'mahir',
    'dasar', 'tingkat', 'bidang', 'teknologi', 'informasi', 'sistem', 'aplikasi', 'pengembangan',
    // English
    'the', 'and', 'for', 'with', 'you', 'your', 'our', 'are', 'will', 'have', 'has', 'had',
    'from', 'that', 'this', 'these', 'those', 'into', 'over', 'about', 'after', 'before',
    'work', 'working', 'team', 'teams', 'role', 'position', 'job', 'company', 'business',
    'experience', 'years', 'year', 'minimum', 'preferred', 'required', 'requirement', 'requirements',
    'responsibility', 'responsibilities', 'qualification', 'qualifications', 'skill', 'skills',
    'ability', 'strong', 'good', 'great', 'excellent', 'plus', 'bonus', 'knowledge', 'understanding',
    'familiar', 'familiarity', 'proficient', 'proficiency', 'hands', 'using', 'used', 'build',
    'building', 'develop', 'developing', 'maintain', 'maintaining', 'support', 'supporting',
    'ensure', 'including', 'related', 'relevant', 'degree', 'bachelor', 'master', 'graduate',
    'computer', 'science', 'engineering', 'engineer', 'developer', 'intern', 'junior', 'senior',
    'etc', 'other', 'such', 'well', 'both', 'all', 'any', 'can', 'may', 'must', 'should', 'able',
    'not', 'but', 'who', 'what', 'when', 'where', 'how', 'why', 'its', 'their', 'they', 'we',
    'new', 'best', 'practices', 'practice', 'tools', 'tool', 'modern', 'high', 'quality', 'level',
]);

function escapeRegex(value) {
    return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function buildBoundaryRegex(term) {
    const escaped = escapeRegex(term);
    return new RegExp(`(?<![a-z0-9#+./])${escaped}(?![a-z0-9#+./])`, 'i');
}

function buildCvCorpus(cv) {
    const parts = [];
    const push = (val) => {
        if (typeof val === 'string' && val.trim() !== '') {
            parts.push(val);
        }
    };

    const p = cv?.personal || {};
    push(p.jobTitle);
    push(p.summary);

    (cv?.experiences || []).forEach(exp => {
        push(exp?.position);
        push(exp?.company);
        (exp?.bullets || []).forEach(push);
    });

    (cv?.educations || []).forEach(edu => {
        push(edu?.degree);
        push(edu?.institution);
    });

    (cv?.skills?.categories || []).forEach(cat => {
        push(cat?.title);
        (cat?.items || []).forEach(push);
    });

    (cv?.projects || []).forEach(proj => {
        push(proj?.name);
        push(proj?.role);
        push(proj?.description);
    });

    (cv?.certifications || []).forEach(cert => {
        push(cert?.name);
        push(cert?.issuer);
    });

    (cv?.trainings || []).forEach(tr => {
        push(tr?.title);
        push(tr?.field);
        push(tr?.subField);
        push(tr?.description);
    });

    (cv?.languages || []).forEach(lang => {
        push(lang?.name);
        push(lang?.level);
        push(lang?.info);
    });

    return parts.join('\n').toLowerCase();
}

export function analyzeJobKeywords(jobDescription, cv) {
    const rawJd = String(jobDescription ?? '').trim();
    if (!rawJd) {
        return { total: 0, matchPercent: 0, matched: [], missing: [] };
    }

    const normalizedJd = rawJd.toLowerCase();
    const corpus = buildCvCorpus(cv);
    const selected = [];
    const seen = new Set();

    // 1. Prioritaskan frase & kata kunci teknis terkurasi
    for (const phrase of CURATED_PHRASES) {
        if (seen.has(phrase)) {
            continue;
        }
        const regex = buildBoundaryRegex(phrase);
        if (regex.test(normalizedJd)) {
            seen.add(phrase);
            selected.push({ term: phrase, weight: 100 });
        }
    }

    // 2. Ekstrak token frekuensi tinggi yang bukan stopword
    const tokenMatches = normalizedJd.match(/[a-z0-9][a-z0-9#+./-]{1,}/g) || [];
    const counts = new Map();
    for (const rawToken of tokenMatches) {
        const token = rawToken.replace(/^[./-]+|[./-]+$/g, '');
        if (!token || /^\d+$/.test(token)) {
            continue;
        }
        if (STOPWORDS.has(token) || seen.has(token)) {
            continue;
        }
        if (token.length < 3 && !SHORT_TECH_TOKENS.has(token)) {
            continue;
        }
        // Skip token yang sudah menjadi bagian dari frase multi-kata terkurasi yang terpilih
        if (selected.some(item => item.term.includes(' ') && item.term.split(' ').includes(token))) {
            continue;
        }
        counts.set(token, (counts.get(token) || 0) + 1);
    }

    const rankedTokens = Array.from(counts.entries())
        .sort((a, b) => (b[1] - a[1]) || (b[0].length - a[0].length))
        .slice(0, 25);

    for (const [token, count] of rankedTokens) {
        if (selected.length >= 25) {
            break;
        }
        if (!seen.has(token)) {
            seen.add(token);
            selected.push({ term: token, weight: count });
        }
    }

    const keywords = selected.slice(0, 25).map(item => item.term);
    const matched = [];
    const missing = [];

    for (const term of keywords) {
        if (buildBoundaryRegex(term).test(corpus)) {
            matched.push(term);
        } else {
            missing.push(term);
        }
    }

    const total = keywords.length;
    const matchPercent = total > 0 ? Math.round((matched.length / total) * 100) : 0;

    return { total, matchPercent, matched, missing };
}

export const cvKeywordMethods = {
    runKeywordMatch() {
        const jd = String(this.jobDescriptionText ?? '').trim();
        if (!jd) {
            this.showToast('Tempel deskripsi lowongan kerja terlebih dahulu.', 'warning', 'Teks lowongan kosong');
            return;
        }

        this.keywordMatchResult = analyzeJobKeywords(jd, this.cv);
    },

    clearKeywordMatch() {
        this.jobDescriptionText = '';
        this.keywordMatchResult = null;
    },

    addMissingKeywordToSkills(keyword) {
        const clean = String(keyword ?? '').trim();
        if (!clean) {
            return;
        }

        if (!this.cv.skills || !Array.isArray(this.cv.skills.categories)) {
            this.cv.skills = this.normalizeSkills(this.cv.skills);
        }

        if (this.cv.skills.categories.length === 0) {
            this.cv.skills.categories.push({
                id: `skill_${Date.now().toString(36)}`,
                title: '',
                items: [],
            });
        }

        const firstCategory = this.cv.skills.categories[0];
        const exists = this.cv.skills.categories.some(cat =>
            Array.isArray(cat.items) && cat.items.some(item => String(item).toLowerCase() === clean.toLowerCase()),
        );

        if (exists) {
            this.showToast(`"${clean}" sudah ada di daftar keahlian.`, 'info', 'Sudah terdaftar');
            return;
        }

        const formatted = clean.length <= 4
            ? clean.toUpperCase()
            : clean.replace(/\b[a-z]/g, char => char.toUpperCase());

        firstCategory.items.push(formatted);
        this.saveToStorage();
        this.checkPageOverflow();

        if (this.jobDescriptionText.trim()) {
            this.keywordMatchResult = analyzeJobKeywords(this.jobDescriptionText, this.cv);
        }

        this.showToast(`"${formatted}" ditambahkan ke kategori keahlian pertama.`, 'success', 'Keahlian ditambahkan');
    },
};
