export const DRAFTS_STORAGE_KEY = 'bikincv_drafts_v1';
export const LEGACY_DRAFT_KEY = 'bikincv_draft';
export const MAX_DRAFTS = 15;

export function createCvDraftsState() {
    return {
        drafts: [],
        activeDraftId: null,
        showDraftsModal: false,
    };
}

function generateDraftId() {
    return `draft_${Date.now().toString(36)}_${Math.random().toString(36).slice(2, 7)}`;
}

function cloneJson(value) {
    try {
        return JSON.parse(JSON.stringify(value));
    } catch {
        return value;
    }
}

export const cvDraftsMethods = {
    buildDraftRecordFromState(id = null, override = {}) {
        const now = new Date().toISOString();

        return {
            id: id || generateDraftId(),
            title: String(override.title ?? this.cvTitle ?? 'Resume Saya').trim() || 'Resume Saya',
            updatedAt: override.updatedAt || now,
            seedSlug: override.seedSlug ?? null,
            docLanguage: override.docLanguage || this.docLanguage || 'id',
            selectedTemplate: override.selectedTemplate || this.selectedTemplate || 'classic',
            selectedFont: override.selectedFont || this.selectedFont || 'inter',
            docFontSize: override.docFontSize || this.docFontSize || 'doc-size-base',
            docDensity: override.docDensity || this.docDensity || 'density-normal',
            accentColor: override.accentColor || this.accentColor || '#111827',
            sectionOrder: Array.isArray(override.sectionOrder)
                ? [...override.sectionOrder]
                : (override.sectionOrder === null ? null : (Array.isArray(this.sectionOrder) ? [...this.sectionOrder] : null)),
            cv: this.normalizeCvState(cloneJson(override.cv ?? this.cv)),
        };
    },

    loadDraftsStore() {
        try {
            const raw = localStorage.getItem(DRAFTS_STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && Array.isArray(parsed.drafts) && parsed.drafts.length > 0) {
                    const drafts = parsed.drafts
                        .filter(item => item && typeof item === 'object' && item.cv)
                        .map(item => ({
                            id: typeof item.id === 'string' && item.id.trim() !== '' ? item.id : generateDraftId(),
                            title: String(item.title || 'Resume Saya').trim() || 'Resume Saya',
                            updatedAt: item.updatedAt || new Date().toISOString(),
                            seedSlug: item.seedSlug || null,
                            docLanguage: item.docLanguage || 'id',
                            selectedTemplate: item.selectedTemplate || 'classic',
                            selectedFont: item.selectedFont || 'inter',
                            docFontSize: item.docFontSize || 'doc-size-base',
                            docDensity: item.docDensity || 'density-normal',
                            accentColor: item.accentColor || '#111827',
                            sectionOrder: Array.isArray(item.sectionOrder) ? [...item.sectionOrder] : null,
                            cv: this.normalizeCvState(item.cv),
                        }));

                    if (drafts.length > 0) {
                        const activeId = drafts.some(d => d.id === parsed.activeId)
                            ? parsed.activeId
                            : drafts[0].id;

                        return { activeId, drafts };
                    }
                }
            }
        } catch (e) {
            console.warn('Gagal memuat daftar draft dari localStorage', e);
        }

        // Migrasi otomatis dari key legacy bikincv_draft
        try {
            const legacyRaw = localStorage.getItem(LEGACY_DRAFT_KEY);
            if (legacyRaw) {
                const legacy = JSON.parse(legacyRaw);
                if (legacy && legacy.cv) {
                    const migrated = this.buildDraftRecordFromState(null, {
                        title: legacy.title || 'Resume Saya',
                        docLanguage: legacy.docLanguage || 'id',
                        selectedTemplate: legacy.selectedTemplate || 'classic',
                        selectedFont: legacy.selectedFont || 'inter',
                        docFontSize: legacy.docFontSize || 'doc-size-base',
                        docDensity: legacy.docDensity || 'density-normal',
                        accentColor: legacy.accentColor || '#111827',
                        sectionOrder: Array.isArray(legacy.sectionOrder) ? legacy.sectionOrder : null,
                        cv: legacy.cv,
                    });

                    return { activeId: migrated.id, drafts: [migrated] };
                }
            }
        } catch (e) {
            console.warn('Gagal migrasi draft legacy', e);
        }

        const initial = this.buildDraftRecordFromState();
        return { activeId: initial.id, drafts: [initial] };
    },

    syncActiveDraftRecord() {
        if (!Array.isArray(this.drafts)) {
            this.drafts = [];
        }

        const record = this.buildDraftRecordFromState(this.activeDraftId);
        const index = this.drafts.findIndex(d => d.id === record.id);

        if (index >= 0) {
            record.seedSlug = this.drafts[index].seedSlug || null;
            this.drafts[index] = record;
        } else {
            this.drafts.unshift(record);
        }

        this.activeDraftId = record.id;
    },

    persistDraftsStore() {
        const active = this.drafts.find(d => d.id === this.activeDraftId) || this.drafts[0];
        if (!active) {
            return true;
        }

        try {
            localStorage.setItem(DRAFTS_STORAGE_KEY, JSON.stringify({
                activeId: active.id,
                drafts: this.drafts,
            }));

            // Mirror active draft ke key legacy untuk kompatibilitas mundur
            localStorage.setItem(LEGACY_DRAFT_KEY, JSON.stringify({
                cv: active.cv,
                title: active.title,
                docLanguage: active.docLanguage,
                selectedTemplate: active.selectedTemplate,
                selectedFont: active.selectedFont,
                docFontSize: active.docFontSize,
                docDensity: active.docDensity,
                accentColor: active.accentColor,
                sectionOrder: active.sectionOrder,
                photoShape: active.cv?.personal?.photoShape ?? 'rounded',
                photoSize: active.cv?.personal?.photoSize ?? 96,
            }));

            return true;
        } catch (e) {
            console.warn('Gagal menyimpan draft ke localStorage', e);
            if (e && (e.name === 'QuotaExceededError' || e.code === 22)) {
                this.showToast(
                    'Penyimpanan browser penuh. Hapus draft lama atau kecilkan ukuran foto profil.',
                    'warning',
                    'Penyimpanan penuh',
                );
            }
            return false;
        }
    },

    applyDraftRecord(draft) {
        if (!draft) {
            return;
        }

        this.activeDraftId = draft.id;
        this.cv = this.normalizeCvState(cloneJson(draft.cv));
        this.cvTitle = draft.title || 'Resume Saya';
        this.docLanguage = draft.docLanguage || 'id';
        this.selectedTemplate = draft.selectedTemplate || 'classic';
        this.selectedFont = draft.selectedFont || 'inter';
        this.docFontSize = draft.docFontSize || 'doc-size-base';
        this.docDensity = draft.docDensity || 'density-normal';
        this.accentColor = draft.accentColor || '#111827';
        this.sectionOrder = Array.isArray(draft.sectionOrder) ? [...draft.sectionOrder] : null;
        this.keywordMatchResult = null;

        this.$nextTick(() => {
            this.applySectionOrder();
            this.checkPageOverflow();
        });
    },

    get sortedDrafts() {
        if (!Array.isArray(this.drafts)) {
            return [];
        }

        return [...this.drafts].sort((a, b) => {
            const ta = Date.parse(a.updatedAt || '') || 0;
            const tb = Date.parse(b.updatedAt || '') || 0;
            return tb - ta;
        });
    },

    switchDraft(draftId) {
        if (draftId === this.activeDraftId) {
            this.showDraftsModal = false;
            return;
        }

        const target = this.drafts.find(d => d.id === draftId);
        if (!target) {
            return;
        }

        this.syncActiveDraftRecord();
        this.applyDraftRecord(target);
        this.persistDraftsStore();
        this.showDraftsModal = false;
        this.showToast(`Draft "${target.title}" dibuka.`, 'info', 'Draft aktif berubah');
    },

    createNewDraft() {
        if (this.drafts.length >= MAX_DRAFTS) {
            this.showToast(`Maksimal ${MAX_DRAFTS} draft tersimpan di browser. Hapus draft lama terlebih dahulu.`, 'warning', 'Batas draft tercapai');
            return;
        }

        this.syncActiveDraftRecord();
        const emptyCv = {
            personal: {
                fullName: '',
                jobTitle: '',
                email: '',
                phone: '',
                location: '',
                linkedin: '',
                github: '',
                website: '',
                summary: '',
                photo: '',
                photoShape: 'rounded',
                photoSize: 96,
            },
            experiences: [],
            educations: [],
            skills: this.normalizeSkills(null),
            certifications: [],
            projects: [],
            trainings: [],
            languages: [],
        };

        const newDraft = this.buildDraftRecordFromState(null, {
            title: `CV Baru ${this.drafts.length + 1}`,
            cv: emptyCv,
            docLanguage: 'id',
            sectionOrder: null,
            docDensity: 'density-normal',
        });

        this.drafts.unshift(newDraft);
        this.applyDraftRecord(newDraft);
        this.activeSection = 'personal';
        this.persistDraftsStore();
        this.showDraftsModal = false;
        this.showToast(`Draft "${newDraft.title}" dibuat.`, 'success', 'Draft baru siap');
    },

    duplicateDraft(draftId = null) {
        if (this.drafts.length >= MAX_DRAFTS) {
            this.showToast(`Maksimal ${MAX_DRAFTS} draft tersimpan di browser. Hapus draft lama terlebih dahulu.`, 'warning', 'Batas draft tercapai');
            return;
        }

        this.syncActiveDraftRecord();
        const sourceId = draftId || this.activeDraftId;
        const source = this.drafts.find(d => d.id === sourceId);
        if (!source) {
            return;
        }

        const copyTitle = `${source.title} (Salinan)`;
        const copy = this.buildDraftRecordFromState(null, {
            ...cloneJson(source),
            id: null,
            seedSlug: null,
            title: copyTitle,
            updatedAt: new Date().toISOString(),
        });

        this.drafts.unshift(copy);
        this.applyDraftRecord(copy);
        this.persistDraftsStore();
        this.showToast(`Draft diduplikasi sebagai "${copy.title}".`, 'success', 'Duplikasi berhasil');
    },

    deleteDraft(draftId) {
        if (!Array.isArray(this.drafts) || this.drafts.length <= 1) {
            this.showToast('Minimal harus ada 1 draft CV aktif.', 'warning', 'Tidak bisa dihapus');
            return;
        }

        const target = this.drafts.find(d => d.id === draftId);
        if (!target) {
            return;
        }

        this.openConfirm({
            title: 'Hapus draft CV?',
            message: `Draft "${target.title}" akan dihapus permanen dari browser ini.`,
            confirmText: 'Hapus Draft',
            cancelText: 'Batal',
            tone: 'danger',
            onConfirm: () => {
                const wasActive = target.id === this.activeDraftId;
                this.drafts = this.drafts.filter(d => d.id !== draftId);

                if (wasActive && this.drafts.length > 0) {
                    this.applyDraftRecord(this.drafts[0]);
                }

                this.persistDraftsStore();
                this.showToast(`Draft "${target.title}" dihapus.`, 'info', 'Draft dihapus');
            },
        });
    },

    formatDraftTimestamp(isoString) {
        if (!isoString) {
            return '';
        }

        const date = new Date(isoString);
        if (Number.isNaN(date.getTime())) {
            return '';
        }

        const now = new Date();
        const isToday = date.toDateString() === now.toDateString();
        const time = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

        if (isToday) {
            return `Hari ini, ${time}`;
        }

        const dayMonth = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        return `${dayMonth}, ${time}`;
    },
};
