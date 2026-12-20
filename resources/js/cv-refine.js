const KIND_LABELS = {
    typo: 'Typo',
    format: 'Format',
    bullet: 'Bullet',
    sentence: 'Kalimat',
    paragraph: 'Paragraf',
};

export function createCvRefineState(aiEnabled = false) {
    return {
        cvAiEnabled: Boolean(aiEnabled),
        refine: {
            open: false,
            loading: false,
            mode: 'local',
            scopeLabel: '',
            targets: [],
            baseTexts: {},
            labels: {},
            responseTargets: [],
            decisions: {},
            error: '',
            statusMessage: '',
            quota: null,
        },
        refineQuotaLoading: false,
        lastRefineUndo: null,
    };
}

export function diffWords(original, proposed) {
    const source = String(original ?? '');
    const target = String(proposed ?? '');

    if (source === target) {
        return [{ type: 'same', text: source }];
    }

    const sourceTokens = tokenizeForDiff(source);
    const targetTokens = tokenizeForDiff(target);

    if (sourceTokens.length * targetTokens.length > 250000) {
        return [
            { type: 'del', text: source },
            { type: 'ins', text: target },
        ];
    }

    const rows = sourceTokens.length + 1;
    const cols = targetTokens.length + 1;
    const lcs = Array.from({ length: rows }, () => new Array(cols).fill(0));

    for (let i = sourceTokens.length - 1; i >= 0; i--) {
        for (let j = targetTokens.length - 1; j >= 0; j--) {
            lcs[i][j] = sourceTokens[i] === targetTokens[j]
                ? lcs[i + 1][j + 1] + 1
                : Math.max(lcs[i + 1][j], lcs[i][j + 1]);
        }
    }

    const diff = [];
    let i = 0;
    let j = 0;

    while (i < sourceTokens.length && j < targetTokens.length) {
        if (sourceTokens[i] === targetTokens[j]) {
            appendDiff(diff, 'same', sourceTokens[i]);
            i++;
            j++;
        } else if (lcs[i + 1][j] >= lcs[i][j + 1]) {
            appendDiff(diff, 'del', sourceTokens[i]);
            i++;
        } else {
            appendDiff(diff, 'ins', targetTokens[j]);
            j++;
        }
    }

    while (i < sourceTokens.length) {
        appendDiff(diff, 'del', sourceTokens[i++]);
    }
    while (j < targetTokens.length) {
        appendDiff(diff, 'ins', targetTokens[j++]);
    }

    return diff;
}

function tokenizeForDiff(text) {
    if (text === '') {
        return [];
    }

    return text.match(/\s+|[\p{L}\p{N}]+|[^\s\p{L}\p{N}]/gu) ?? [text];
}

function appendDiff(diff, type, text) {
    if (text === '') {
        return;
    }

    const last = diff[diff.length - 1];
    if (last && last.type === type) {
        last.text += text;
        return;
    }

    diff.push({ type, text });
}

function csrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

async function postJson(url, payload) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
        },
        body: JSON.stringify(payload),
    });

    let data = null;
    try {
        data = await response.json();
    } catch (error) {
        data = null;
    }

    return { response, data };
}

function firstValidationError(data) {
    if (!data || typeof data.errors !== 'object' || data.errors === null) {
        return '';
    }

    for (const messages of Object.values(data.errors)) {
        if (Array.isArray(messages) && typeof messages[0] === 'string') {
            return messages[0];
        }
    }

    return '';
}

function extractErrorMessage(data, status) {
    const validation = firstValidationError(data);
    if (validation) {
        return validation;
    }

    if (data && typeof data.message === 'string' && data.message.trim() !== '') {
        return data.message;
    }

    if (status === 419) {
        return 'Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.';
    }
    if (status === 429) {
        return 'Terlalu banyak permintaan. Coba lagi sebentar lagi.';
    }
    if (status === 503) {
        return 'Layanan sedang sibuk atau belum tersedia. Coba lagi nanti.';
    }

    return 'Gagal memproses permintaan koreksi. Coba lagi.';
}

function sanitizeTargets(rawTargets, baseTexts) {
    if (!Array.isArray(rawTargets)) {
        return [];
    }

    return rawTargets
        .filter(target => target && typeof target.key === 'string' && Object.prototype.hasOwnProperty.call(baseTexts, target.key))
        .map(target => {
            const segments = Array.isArray(target.segments)
                ? target.segments
                    .map(segment => {
                        if (!segment || typeof segment !== 'object') {
                            return null;
                        }

                        if (segment.type === 'fixed') {
                            return { type: 'fixed', text: String(segment.text ?? '') };
                        }

                        if (segment.type !== 'suggestion'
                            || typeof segment.id !== 'string'
                            || typeof segment.original !== 'string'
                            || typeof segment.proposed !== 'string'
                        ) {
                            return null;
                        }

                        return {
                            type: 'suggestion',
                            id: segment.id,
                            kind: String(segment.kind || 'sentence'),
                            source: String(segment.source || 'ai'),
                            original: segment.original,
                            proposed: segment.proposed,
                            diff: diffWords(segment.original, segment.proposed),
                        };
                    })
                    .filter(Boolean)
                : [];

            return { key: target.key, segments };
        });
}

export const cvRefineMethods = {
    resolveRefineTargets(scope, payload = {}) {
        const targets = [];
        const add = (key, label, text) => {
            if (typeof text === 'string' && text.trim() !== '') {
                targets.push({ key, label, text });
            }
        };

        if (scope === 'all') {
            add('personal.summary', 'Ringkasan Profil', this.cv?.personal?.summary);
            (this.cv?.experiences || []).forEach((exp, expIdx) => {
                (exp?.bullets || []).forEach((bullet, bIdx) => {
                    add(
                        `experiences.${expIdx}.bullets.${bIdx}`,
                        `Pengalaman #${expIdx + 1} · Poin #${bIdx + 1}`,
                        bullet,
                    );
                });
            });
            (this.cv?.projects || []).forEach((project, projIdx) => {
                add(`projects.${projIdx}.description`, `Proyek #${projIdx + 1}`, project?.description);
            });
            (this.cv?.trainings || []).forEach((training, trainIdx) => {
                add(`trainings.${trainIdx}.description`, `Pelatihan #${trainIdx + 1}`, training?.description);
            });
            return targets;
        }

        if (scope === 'summary') {
            add('personal.summary', 'Ringkasan Profil', this.cv?.personal?.summary);
            return targets;
        }

        if (scope === 'experience.bullet') {
            const expIdx = Number(payload.expIdx);
            const bIdx = Number(payload.bIdx);
            const text = this.cv?.experiences?.[expIdx]?.bullets?.[bIdx];
            add(`experiences.${expIdx}.bullets.${bIdx}`, `Pengalaman #${expIdx + 1} · Poin #${bIdx + 1}`, text);
            return targets;
        }

        if (scope === 'experience.section') {
            (this.cv?.experiences || []).forEach((exp, expIdx) => {
                (exp?.bullets || []).forEach((bullet, bIdx) => {
                    add(
                        `experiences.${expIdx}.bullets.${bIdx}`,
                        `Pengalaman #${expIdx + 1} · Poin #${bIdx + 1}`,
                        bullet,
                    );
                });
            });
            return targets;
        }

        if (scope === 'project.description') {
            const projIdx = Number(payload.projIdx);
            const text = this.cv?.projects?.[projIdx]?.description;
            add(`projects.${projIdx}.description`, `Proyek #${projIdx + 1}`, text);
            return targets;
        }

        if (scope === 'projects.section') {
            (this.cv?.projects || []).forEach((project, projIdx) => {
                add(`projects.${projIdx}.description`, `Proyek #${projIdx + 1}`, project?.description);
            });
            return targets;
        }

        if (scope === 'training.description') {
            const trainIdx = Number(payload.trainIdx);
            const text = this.cv?.trainings?.[trainIdx]?.description;
            add(`trainings.${trainIdx}.description`, `Pelatihan #${trainIdx + 1}`, text);
            return targets;
        }

        if (scope === 'trainings.section') {
            (this.cv?.trainings || []).forEach((training, trainIdx) => {
                add(`trainings.${trainIdx}.description`, `Pelatihan #${trainIdx + 1}`, training?.description);
            });
            return targets;
        }

        return targets;
    },

    getCvRefineTargetValue(key) {
        if (key === 'personal.summary') {
            return this.cv?.personal?.summary ?? '';
        }

        let match = key.match(/^experiences\.(\d+)\.bullets\.(\d+)$/);
        if (match) {
            return this.cv?.experiences?.[Number(match[1])]?.bullets?.[Number(match[2])] ?? '';
        }

        match = key.match(/^projects\.(\d+)\.description$/);
        if (match) {
            return this.cv?.projects?.[Number(match[1])]?.description ?? '';
        }

        match = key.match(/^trainings\.(\d+)\.description$/);
        if (match) {
            return this.cv?.trainings?.[Number(match[1])]?.description ?? '';
        }

        return '';
    },

    setCvRefineTargetValue(key, value) {
        if (key === 'personal.summary') {
            if (!this.cv.personal || typeof this.cv.personal !== 'object') {
                this.cv.personal = {};
            }
            this.cv.personal.summary = value;
            return;
        }

        let match = key.match(/^experiences\.(\d+)\.bullets\.(\d+)$/);
        if (match) {
            const expIdx = Number(match[1]);
            const bIdx = Number(match[2]);
            if (this.cv.experiences?.[expIdx]?.bullets && Array.isArray(this.cv.experiences[expIdx].bullets)) {
                this.cv.experiences[expIdx].bullets[bIdx] = value;
            }
            return;
        }

        match = key.match(/^projects\.(\d+)\.description$/);
        if (match) {
            const projIdx = Number(match[1]);
            if (this.cv.projects?.[projIdx]) {
                this.cv.projects[projIdx].description = value;
            }
            return;
        }

        match = key.match(/^trainings\.(\d+)\.description$/);
        if (match) {
            const trainIdx = Number(match[1]);
            if (this.cv.trainings?.[trainIdx]) {
                this.cv.trainings[trainIdx].description = value;
            }
        }
    },

    openLocalRefine(scope, payload = {}) {
        return this.submitRefine(scope, payload, 'local');
    },

    openAiRefine(scope, payload = {}) {
        return this.submitRefine(scope, payload, 'ai');
    },

    async submitRefine(scope, payload = {}, mode = 'local') {
        if (this.refine.loading) {
            return;
        }

        if (mode === 'ai' && !this.cvAiEnabled) {
            this.showToast('Fitur koreksi AI belum dikonfigurasi di server ini.', 'warning', 'AI belum tersedia');
            return;
        }

        const targets = this.resolveRefineTargets(scope, payload);
        if (targets.length === 0) {
            this.showToast('Isi teks terlebih dahulu sebelum meminta koreksi.', 'warning', 'Tidak ada teks');
            return;
        }

        const labels = {};
        const baseTexts = {};
        targets.forEach(target => {
            labels[target.key] = target.label;
            baseTexts[target.key] = target.text;
        });

        this.refine = {
            ...this.refine,
            open: true,
            loading: true,
            mode,
            scopeLabel: scope === 'all'
                ? (mode === 'ai' ? 'Poles Seluruh CV (AI)' : 'Rapikan Typo Seluruh CV')
                : (mode === 'ai' ? 'Poles AI' : 'Rapikan Typo Lokal'),
            targets: targets.map(({ key, label }) => ({ key, label })),
            baseTexts,
            labels,
            responseTargets: [],
            decisions: {},
            error: '',
            statusMessage: '',
        };

        const body = {
            targets: targets.map(({ key, text }) => ({ key, text })),
        };
        if (mode === 'ai') {
            body.language = this.docLanguage === 'en' ? 'en' : 'id';
        }

        try {
            const { response, data } = await postJson(
                mode === 'ai' ? '/cv/refine-ai' : '/cv/normalize-text',
                body,
            );

            if (!response.ok || !data || data.success !== true) {
                this.refine.error = extractErrorMessage(data, response.status);
                if (data && data.quota) {
                    this.refine.quota = data.quota;
                }
                this.refine.loading = false;
                return;
            }

            this.refine.responseTargets = sanitizeTargets(data.targets, baseTexts);
            if (data.quota) {
                this.refine.quota = data.quota;
            }
            this.refine.loading = false;
            this.refine.error = '';
            if (this.refineTotalSuggestions() === 0) {
                this.refine.statusMessage = mode === 'ai'
                    ? 'Tidak ada perubahan yang disarankan AI untuk teks ini.'
                    : 'Teks sudah rapi. Tidak ada perubahan yang disarankan.';
            }
        } catch (error) {
            this.refine.loading = false;
            this.refine.error = 'Tidak dapat terhubung ke server. Periksa koneksi lalu coba lagi.';
        }
    },

    closeRefineModal() {
        if (this.refine.loading) {
            return;
        }
        this.refine.open = false;
    },

    refineTotalSuggestions() {
        return this.refine.responseTargets.reduce(
            (total, target) => total + target.segments.filter(segment => segment.type === 'suggestion').length,
            0,
        );
    },

    refineAcceptedCount() {
        let count = 0;
        this.refine.responseTargets.forEach(target => {
            target.segments.forEach(segment => {
                if (segment.type === 'suggestion' && this.refine.decisions[segment.id] === 'accepted') {
                    count++;
                }
            });
        });
        return count;
    },

    refinePendingCount() {
        let count = 0;
        this.refine.responseTargets.forEach(target => {
            target.segments.forEach(segment => {
                if (segment.type === 'suggestion' && !this.refine.decisions[segment.id]) {
                    count++;
                }
            });
        });
        return count;
    },

    refineRejectedCount() {
        let count = 0;
        this.refine.responseTargets.forEach(target => {
            target.segments.forEach(segment => {
                if (segment.type === 'suggestion' && this.refine.decisions[segment.id] === 'rejected') {
                    count++;
                }
            });
        });
        return count;
    },

    refineDecisionFor(id) {
        return this.refine.decisions[id] || 'pending';
    },

    setRefineDecision(id, decision) {
        this.refine.decisions = {
            ...this.refine.decisions,
            [id]: decision,
        };
        this.refine.error = '';
    },

    acceptAllRefineSuggestions() {
        const decisions = {};
        this.refine.responseTargets.forEach(target => {
            target.segments.forEach(segment => {
                if (segment.type === 'suggestion') {
                    decisions[segment.id] = 'accepted';
                }
            });
        });
        this.refine.decisions = decisions;
        this.refine.error = '';
    },

    rejectAllRefineSuggestions() {
        const decisions = {};
        this.refine.responseTargets.forEach(target => {
            target.segments.forEach(segment => {
                if (segment.type === 'suggestion') {
                    decisions[segment.id] = 'rejected';
                }
            });
        });
        this.refine.decisions = decisions;
        this.refine.error = '';
    },

    refineKindLabel(segment) {
        const kindLabel = KIND_LABELS[segment.kind] || 'Saran';
        if (segment.source === 'hunspell') {
            return `Hunspell · ${kindLabel}`;
        }
        if (segment.source === 'local' && this.refine.mode === 'ai') {
            return `Lokal · ${kindLabel}`;
        }
        return kindLabel;
    },

    refineTargetLabel(key) {
        return this.refine.labels[key] || key;
    },

    refineTargetHasSuggestions(target) {
        return Array.isArray(target?.segments)
            && target.segments.some(segment => segment.type === 'suggestion');
    },

    applyRefineChanges() {
        if (this.refine.loading) {
            return;
        }

        if (this.refineAcceptedCount() === 0) {
            this.refine.error = 'Setujui setidaknya satu saran sebelum menerapkan perubahan.';
            return;
        }

        const changes = [];
        let stale = false;

        for (const target of this.refine.responseTargets) {
            let hasAccepted = false;
            let recomposed = '';

            for (const segment of target.segments) {
                if (segment.type === 'fixed') {
                    recomposed += segment.text;
                    continue;
                }

                if (this.refine.decisions[segment.id] === 'accepted') {
                    hasAccepted = true;
                    recomposed += segment.proposed;
                } else {
                    recomposed += segment.original;
                }
            }

            if (!hasAccepted) {
                continue;
            }

            const base = this.refine.baseTexts[target.key] ?? '';
            if (this.getCvRefineTargetValue(target.key) !== base) {
                stale = true;
                break;
            }

            if (recomposed !== base) {
                changes.push({
                    key: target.key,
                    label: this.refine.labels[target.key] || target.key,
                    before: base,
                    after: recomposed,
                });
            }
        }

        if (stale) {
            this.refine.error = 'Teks sudah berubah saat review terbuka. Tutup modal lalu minta koreksi ulang agar hasil tidak menimpa editan terbaru.';
            return;
        }

        if (changes.length === 0) {
            this.refine.error = 'Tidak ada perubahan yang bisa diterapkan.';
            return;
        }

        changes.forEach(change => this.setCvRefineTargetValue(change.key, change.after));

        this.lastRefineUndo = {
            changes: changes.map(change => ({ ...change })),
            createdAt: Date.now(),
        };

        this.saveToStorage();
        this.checkPageOverflow();
        setTimeout(() => this.checkPageOverflow(), 120);
        this.refine.open = false;
        this.refine.error = '';
        this.showToast(
            `${changes.length} perubahan diterapkan ke CV.`,
            'success',
            'Koreksi diterapkan',
            { label: 'Urungkan', handler: () => this.undoLastRefine() },
        );
    },

    undoLastRefine() {
        if (!this.lastRefineUndo) {
            return;
        }

        const undo = this.lastRefineUndo;
        const stale = undo.changes.some(change => this.getCvRefineTargetValue(change.key) !== change.after);

        if (stale) {
            this.lastRefineUndo = null;
            this.showToast('Teks sudah diubah lagi setelah koreksi, jadi undo dibatalkan.', 'warning', 'Undo dibatalkan');
            return;
        }

        [...undo.changes].reverse().forEach(change => {
            this.setCvRefineTargetValue(change.key, change.before);
        });

        this.lastRefineUndo = null;
        this.saveToStorage();
        this.checkPageOverflow();
        setTimeout(() => this.checkPageOverflow(), 120);
        this.showToast('Perubahan koreksi dikembalikan ke teks sebelumnya.', 'info', 'Undo berhasil');
    },

    hasRefinableCvText() {
        return this.resolveRefineTargets('all').length > 0;
    },

    refineQuotaSummaryText() {
        if (!this.cvAiEnabled) {
            return 'AI belum dikonfigurasi · Rapikan lokal tetap aktif';
        }
        if (this.refine.quota) {
            if (!this.refine.quota.available) {
                return `Kuota harian habis · Reset ${this.refine.quota.reset_label}`;
            }
            const remainingChars = Number(this.refine.quota.remaining?.chars ?? 0).toLocaleString('id-ID');
            return `Sisa ${this.refine.quota.remaining?.requests ?? 0}/${this.refine.quota.limits?.requests ?? 0} sesi · ${remainingChars} kar`;
        }
        if (this.refineQuotaLoading) {
            return 'Memeriksa kuota AI...';
        }
        return 'Satu klik untuk cek seluruh bagian teks CV';
    },

    async refreshRefineQuota() {
        if (!this.cvAiEnabled || this.refineQuotaLoading) {
            return;
        }

        this.refineQuotaLoading = true;
        try {
            const response = await fetch('/cv/refine-ai/quota', {
                headers: { 'Accept': 'application/json' },
            });
            if (response.ok) {
                const data = await response.json();
                if (data?.success && data.enabled && data.quota) {
                    this.refine.quota = data.quota;
                }
            }
        } catch (error) {
            // Quota hint is optional; the authoritative check stays on the server.
        } finally {
            this.refineQuotaLoading = false;
        }
    },
};
