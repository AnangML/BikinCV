export const DRAFTS_STORAGE_KEY = 'bikincv_drafts_v1';
export const LEGACY_DRAFT_KEY = 'bikincv_draft';
export const MAX_DRAFTS = 15;

export function createCvDraftsState() {
    return {
        drafts: [],
        activeDraftId: null,
        showDraftsModal: false,
        _isApplyingDraft: false,
        _draftApplyToken: 0,
        editingDraftId: null,
        editingDraftTitle: '',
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
            selectedTemplate: typeof this.sanitizeTemplateId === 'function'
                ? this.sanitizeTemplateId(override.selectedTemplate || this.selectedTemplate || 'classic')
                : (override.selectedTemplate || this.selectedTemplate || 'classic'),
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

    hasStoredDraft() {
        try {
            const raw = localStorage.getItem(DRAFTS_STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && Array.isArray(parsed.drafts) && parsed.drafts.some(item => item && typeof item === 'object' && item.cv)) {
                    return true;
                }
            }

            const legacyRaw = localStorage.getItem(LEGACY_DRAFT_KEY);
            if (legacyRaw) {
                const legacy = JSON.parse(legacyRaw);
                if (legacy && legacy.cv) {
                    return true;
                }
            }
        } catch {
            // ignore storage access errors
        }

        return false;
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
                            selectedTemplate: typeof this.sanitizeTemplateId === 'function'
                                ? this.sanitizeTemplateId(item.selectedTemplate || 'classic')
                                : (item.selectedTemplate || 'classic'),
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

    syncActiveDraftRecord(touchTimestamp = true) {
        if (!Array.isArray(this.drafts)) {
            this.drafts = [];
        }

        const existingIndex = this.drafts.findIndex(d => d.id === this.activeDraftId);
        const existing = existingIndex >= 0 ? this.drafts[existingIndex] : null;
        const record = this.buildDraftRecordFromState(existing ? existing.id : this.activeDraftId, {
            updatedAt: (!touchTimestamp && existing?.updatedAt) ? existing.updatedAt : new Date().toISOString(),
            seedSlug: existing?.seedSlug ?? null,
        });

        if (existingIndex >= 0) {
            this.drafts.splice(existingIndex, 1, record);
        } else {
            this.drafts = [record, ...this.drafts];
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

    applyDraftRecord(draft, preserveApplyingFlag = false) {
        if (!draft) {
            return;
        }

        this._draftApplyToken = (this._draftApplyToken || 0) + 1;
        const token = this._draftApplyToken;
        this._isApplyingDraft = true;

        this.activeDraftId = draft.id;
        this.cv = this.normalizeCvState(cloneJson(draft.cv));
        this.cvTitle = draft.title || 'Resume Saya';
        this.docLanguage = draft.docLanguage || 'id';
        this.selectedTemplate = typeof this.sanitizeTemplateId === 'function'
            ? this.sanitizeTemplateId(draft.selectedTemplate || 'classic')
            : (draft.selectedTemplate || 'classic');
        this.selectedFont = draft.selectedFont || 'inter';
        this.docFontSize = draft.docFontSize || 'doc-size-base';
        this.docDensity = draft.docDensity || 'density-normal';
        this.accentColor = draft.accentColor || '#111827';
        this.sectionOrder = Array.isArray(draft.sectionOrder) ? [...draft.sectionOrder] : null;
        this.keywordMatchResult = null;
        this.collapsedCards = {};

        const finishApply = () => {
            if (!preserveApplyingFlag && this._draftApplyToken === token) {
                this._isApplyingDraft = false;
            }
            if (typeof this.applySectionOrder === 'function') {
                this.applySectionOrder();
            }
            if (typeof this.syncPreviewActiveSpotlight === 'function') {
                this.syncPreviewActiveSpotlight();
            }
            if (typeof this.checkPageOverflow === 'function') {
                this.checkPageOverflow();
            }
        };

        if (typeof this.$nextTick === 'function') {
            this.$nextTick(finishApply);
        } else {
            finishApply();
        }
    },

    getSortedDrafts() {
        if (!Array.isArray(this.drafts)) {
            return [];
        }

        return [...this.drafts].sort((a, b) => {
            const ta = Date.parse(a.updatedAt || '') || 0;
            const tb = Date.parse(b.updatedAt || '') || 0;
            return tb - ta;
        });
    },

    openDraftsModal() {
        this.syncActiveDraftRecord(false);
        this.cancelRenameDraft();
        this.showDraftsModal = true;
    },

    closeDraftsModal() {
        if (!this.showDraftsModal) {
            return;
        }
        if (this.confirmDialog?.open) {
            return;
        }
        if (this.editingDraftId) {
            this.cancelRenameDraft();
            return;
        }
        this.showDraftsModal = false;
    },

    startRenameDraft(draft) {
        if (!draft) {
            return;
        }

        this.editingDraftId = draft.id;
        this.editingDraftTitle = draft.title || 'Resume Saya';

        if (typeof this.$nextTick === 'function') {
            this.$nextTick(() => {
                const input = document.querySelector('[data-draft-rename-input]');
                if (input && typeof input.focus === 'function') {
                    input.focus();
                    if (typeof input.select === 'function') {
                        input.select();
                    }
                }
            });
        }
    },

    cancelRenameDraft() {
        this.editingDraftId = null;
        this.editingDraftTitle = '';
    },

    commitRenameDraft() {
        if (!this.editingDraftId) {
            return;
        }

        const index = this.drafts.findIndex(d => d.id === this.editingDraftId);
        if (index < 0) {
            this.cancelRenameDraft();
            return;
        }

        const cleanTitle = String(this.editingDraftTitle || '').trim() || 'Resume Saya';
        const updated = {
            ...this.drafts[index],
            title: cleanTitle,
            updatedAt: new Date().toISOString(),
        };

        this.drafts.splice(index, 1, updated);

        if (updated.id === this.activeDraftId) {
            this._draftApplyToken = (this._draftApplyToken || 0) + 1;
            const token = this._draftApplyToken;
            this._isApplyingDraft = true;
            this.cvTitle = cleanTitle;

            const release = () => {
                if (this._draftApplyToken === token) {
                    this._isApplyingDraft = false;
                }
            };
            if (typeof this.$nextTick === 'function') {
                this.$nextTick(release);
            } else {
                release();
            }
        }

        this.cancelRenameDraft();
        this.persistDraftsStore();
        this.showToast('Nama draft diperbarui.', 'success', 'Tersimpan');
    },

    switchDraft(draftId) {
        this.cancelRenameDraft();

        if (draftId === this.activeDraftId) {
            this.showDraftsModal = false;
            return;
        }

        const target = this.drafts.find(d => d.id === draftId);
        if (!target) {
            return;
        }

        this.syncActiveDraftRecord(false);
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

        this.cancelRenameDraft();
        this.syncActiveDraftRecord(false);

        const existingTitles = new Set(this.drafts.map(d => String(d.title || '').trim()));
        let counter = this.drafts.length + 1;
        let nextTitle = `CV Baru ${counter}`;
        while (existingTitles.has(nextTitle)) {
            counter += 1;
            nextTitle = `CV Baru ${counter}`;
        }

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
            title: nextTitle,
            cv: emptyCv,
            docLanguage: this.docLanguage === 'en' ? 'en' : 'id',
            sectionOrder: null,
            docDensity: 'density-normal',
        });

        this.drafts = [newDraft, ...this.drafts];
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

        this.cancelRenameDraft();
        this.syncActiveDraftRecord(false);
        const sourceId = draftId || this.activeDraftId;
        const source = this.drafts.find(d => d.id === sourceId);
        if (!source) {
            return;
        }

        const existingTitles = new Set(this.drafts.map(d => String(d.title || '').trim()));
        let copyTitle = `${source.title} (Salinan)`;
        let counter = 2;
        while (existingTitles.has(copyTitle)) {
            copyTitle = `${source.title} (Salinan ${counter})`;
            counter += 1;
        }

        const copy = this.buildDraftRecordFromState(null, {
            ...cloneJson(source),
            id: null,
            seedSlug: null,
            title: copyTitle,
            updatedAt: new Date().toISOString(),
        });

        this.drafts = [copy, ...this.drafts];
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
                if (this.editingDraftId === draftId) {
                    this.cancelRenameDraft();
                }

                const wasActive = target.id === this.activeDraftId;
                this.drafts = this.drafts.filter(d => d.id !== draftId);

                if (wasActive && this.drafts.length > 0) {
                    const nextDraft = this.getSortedDrafts()[0] || this.drafts[0];
                    this.applyDraftRecord(nextDraft);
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
