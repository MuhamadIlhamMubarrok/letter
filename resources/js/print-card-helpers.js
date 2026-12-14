// Shared color normalization, palette generation, and A4 batch print studio state

function normalizeHex(input) {
    if (!input) return null;
    let raw = String(input).trim().replace(/^#/, '');
    if (/^[0-9a-fA-F]{3}$/.test(raw)) {
        raw = raw.split('').map((c) => c + c).join('');
    }
    if (/^[0-9a-fA-F]{6}$/.test(raw)) {
        return '#' + raw.toUpperCase();
    }
    return null;
}

function hexToRgb(hex) {
    const norm = normalizeHex(hex) || '#FFFFFF';
    const num = parseInt(norm.slice(1), 16);
    return [(num >> 16) & 255, (num >> 8) & 255, num & 255];
}

function mixHex(hexA, hexB, weightB = 0.5) {
    const [r1, g1, b1] = hexToRgb(hexA);
    const [r2, g2, b2] = hexToRgb(hexB);
    const w = Math.max(0, Math.min(1, weightB));
    const toHex = (n) => Math.round(n).toString(16).padStart(2, '0').toUpperCase();
    return '#' + toHex(r1 * (1 - w) + r2 * w) + toHex(g1 * (1 - w) + g2 * w) + toHex(b1 * (1 - w) + b2 * w);
}

function isDarkHex(hex) {
    const [r, g, b] = hexToRgb(hex);
    return (0.299 * r + 0.587 * g + 0.114 * b) < 140;
}

function computePalette(colors) {
    const bg = normalizeHex(colors?.bg) || '#FFE4EC';
    const surface = normalizeHex(colors?.surface) || '#FFF8FA';
    const accentInk = normalizeHex(colors?.accentInk) || '#BE185D';
    const flower1 = normalizeHex(colors?.flower1) || '#F472B6';
    const flower2 = normalizeHex(colors?.flower2) || '#FB7185';
    const leaf = normalizeHex(colors?.leaf) || '#34D399';
    const darkSurface = isDarkHex(surface);

    return {
        bg,
        surface,
        accentInk,
        flower1,
        flower2,
        leaf,
        leafLight: mixHex(leaf, '#FFFFFF', 0.45),
        border: mixHex(accentInk, surface, 0.48),
        badgeBg: mixHex(flower1, surface, darkSurface ? 0.68 : 0.84),
        ink: darkSurface ? '#FAF8E8' : mixHex(accentInk, '#1F291E', 0.55),
        muted: darkSurface ? '#E2E8F0' : mixHex(accentInk, '#404C3F', 0.3),
        flowerCenter: '#FDE047',
        petalLight: '#FFFFFF',
    };
}

window.majaPrintColorHelpers = {
    normalizeHex,
    hexToRgb,
    mixHex,
    isDarkHex,
    computePalette,
};

window.majaBatchPrintStudio = function (config) {
    const items = Array.isArray(config.items) ? config.items : [];
    const presets = config.presets || {};
    const designs = config.designs || [];
    const initialSize = config.initialSize === 'business-card' ? 'business-card' : 'a6';
    const initialSlots = initialSize === 'a6' ? 4 : 10;

    const styles = {};
    const quantities = {};
    items.forEach((item) => {
        styles[item.id] = {
            design: item.style?.design || 'floral_kawaii',
            preset: item.style?.preset || 'blush_sakura',
            colors: { ...(item.style?.colors || {}) },
        };
        quantities[item.id] = items.length === 1 ? initialSlots : 1;
    });

    return {
        items,
        designs,
        presets,
        cardSize: initialSize,
        fitA4: true,
        showCutGuides: true,
        cardGap: true,
        autoFillSingle: items.length === 1,
        activeStoryId: items[0]?.id ?? null,
        styles,
        quantities,
        savingStyle: false,
        savingAll: false,
        toastVisible: false,
        toastMessage: '',
        _paletteCache: {},

        init() {
            this.$watch('cardSize', () => {
                if (this.items.length === 1 && this.autoFillSingle) {
                    this.quantities[this.items[0].id] = this.slotsPerPage;
                }
            });
            this.$watch('autoFillSingle', (enabled) => {
                if (this.items.length === 1) {
                    this.quantities[this.items[0].id] = enabled ? this.slotsPerPage : 1;
                }
            });
        },

        get slotsPerPage() {
            return this.cardSize === 'a6' ? 4 : 10;
        },

        get activeItem() {
            return this.items.find((i) => i.id === this.activeStoryId) || this.items[0] || null;
        },

        get activeStyle() {
            if (!this.activeStoryId || !this.styles[this.activeStoryId]) {
                return {
                    design: 'floral_kawaii',
                    preset: 'blush_sakura',
                    colors: {
                        bg: '#FFE4EC',
                        surface: '#FFF8FA',
                        accentInk: '#BE185D',
                        flower1: '#F472B6',
                        flower2: '#FB7185',
                        leaf: '#34D399',
                    },
                };
            }
            return this.styles[this.activeStoryId];
        },

        getDesign(storyId) {
            return this.styles[storyId]?.design || 'floral_kawaii';
        },

        getPalette(storyId) {
            const colors = this.styles[storyId]?.colors || {};
            return computePalette(colors);
        },

        get expandedSlots() {
            const slots = [];
            this.items.forEach((item) => {
                const count = Math.max(0, parseInt(this.quantities[item.id] ?? 1, 10) || 0);
                for (let c = 0; c < count; c += 1) {
                    slots.push({
                        uid: `${item.id}-${c}-${this.cardSize}`,
                        storyId: item.id,
                        copyIndex: c + 1,
                    });
                }
            });
            return slots;
        },

        get paginatedSheets() {
            const all = this.expandedSlots;
            const perPage = this.slotsPerPage;
            const sheets = [];
            for (let i = 0; i < all.length; i += perPage) {
                sheets.push({
                    pageIndex: sheets.length + 1,
                    slots: all.slice(i, i + perPage),
                });
            }
            return sheets;
        },

        get totalCardsCount() {
            return this.expandedSlots.length;
        },

        get remainingOnLastSheet() {
            const total = this.totalCardsCount;
            if (total === 0) return this.slotsPerPage;
            const rem = total % this.slotsPerPage;
            return rem === 0 ? 0 : this.slotsPerPage - rem;
        },

        selectCard(storyId) {
            this.activeStoryId = storyId;
        },

        incrementQty(storyId) {
            if (this.items.length === 1) this.autoFillSingle = false;
            this.quantities[storyId] = Math.min(40, (parseInt(this.quantities[storyId] ?? 1, 10) || 0) + 1);
        },

        decrementQty(storyId) {
            if (this.items.length === 1) this.autoFillSingle = false;
            const minQty = this.items.length === 1 ? 1 : 0;
            this.quantities[storyId] = Math.max(minQty, (parseInt(this.quantities[storyId] ?? 1, 10) || 0) - 1);
        },

        fillRemainingWithActive() {
            if (!this.activeStoryId || this.remainingOnLastSheet === 0) return;
            if (this.items.length === 1) this.autoFillSingle = false;
            const current = parseInt(this.quantities[this.activeStoryId] ?? 0, 10) || 0;
            this.quantities[this.activeStoryId] = current + this.remainingOnLastSheet;
            this.triggerToast(`Ditambahkan ${this.remainingOnLastSheet} salinan untuk memenuhi lembar A4.`);
        },

        setActiveDesign(designKey) {
            if (!this.activeStoryId || !this.styles[this.activeStoryId]) return;
            this.styles[this.activeStoryId].design = designKey;
            const matched = this.designs.find((d) => d.key === designKey);
            if (matched?.recommendedPreset && this.presets[matched.recommendedPreset]) {
                this.applyPresetToActive(matched.recommendedPreset);
            }
        },

        applyPresetToActive(presetKey) {
            const p = this.presets[presetKey];
            if (!p || !this.activeStoryId || !this.styles[this.activeStoryId]) return;
            this.styles[this.activeStoryId].preset = presetKey;
            this.styles[this.activeStoryId].colors = {
                bg: p.bg,
                surface: p.surface,
                accentInk: p.accentInk,
                flower1: p.flower1,
                flower2: p.flower2,
                leaf: p.leaf,
            };
        },

        updateActiveColor(field, value) {
            const norm = normalizeHex(value);
            if (!norm || !this.activeStoryId || !this.styles[this.activeStoryId]) return;
            this.styles[this.activeStoryId].colors[field] = norm;
            this.styles[this.activeStoryId].preset = 'custom';
        },

        applyActiveStyleToAll() {
            const src = this.activeStyle;
            this.items.forEach((item) => {
                this.styles[item.id] = {
                    design: src.design,
                    preset: src.preset,
                    colors: { ...src.colors },
                };
            });
            this.triggerToast('Desain & warna kartu aktif diterapkan ke semua pesanan.');
        },

        async persistStyle(item) {
            const csrf = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '';
            const payload = this.styles[item.id];
            const res = await fetch(item.saveUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify(payload),
            });
            if (!res.ok) {
                throw new Error('Gagal menyimpan warna kartu.');
            }
            return res.json();
        },

        async saveActiveStyle() {
            const item = this.activeItem;
            if (!item || this.savingStyle) return;
            this.savingStyle = true;
            try {
                await this.persistStyle(item);
                this.triggerToast(`Warna kartu "${item.recipientName}" tersimpan!`);
            } catch (e) {
                this.triggerToast('Gagal menyimpan warna ke database.');
            } finally {
                this.savingStyle = false;
            }
        },

        async saveAllStyles() {
            if (this.savingAll) return;
            this.savingAll = true;
            try {
                await Promise.all(this.items.map((item) => this.persistStyle(item)));
                this.triggerToast(`Semua (${this.items.length}) warna kartu berhasil disimpan!`);
            } catch (e) {
                this.triggerToast('Sebagian warna gagal disimpan. Coba lagi.');
            } finally {
                this.savingAll = false;
            }
        },

        printSheets() {
            if (this.totalCardsCount === 0) {
                this.triggerToast('Minimal harus ada 1 kartu untuk dicetak.');
                return;
            }
            window.print();
        },

        triggerToast(msg) {
            this.toastMessage = msg;
            this.toastVisible = true;
            clearTimeout(this._toastTimer);
            this._toastTimer = setTimeout(() => {
                this.toastVisible = false;
            }, 3000);
        },
    };
};
