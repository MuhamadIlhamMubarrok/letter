<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Cetak Kartu QR Buket — <?php echo e($story->recipient_name); ?> | Maja Flower</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hedvig+Letters+Serif:opsz@12..24&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        [x-cloak] { display: none !important; }

        @media print {
            html, body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .print-area {
                padding: 0 !important;
                margin: 0 !important;
                box-shadow: none !important;
            }
            .print-card-wrapper {
                box-shadow: none !important;
                page-break-inside: avoid;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            @page {
                margin: 6mm;
            }
        }
    </style>
</head>
<?php
    $badgeText = $story->occasion
        ? trim(($story->occasion->icon ? $story->occasion->icon . ' ' : '') . $story->occasion->name)
        : $story->story_type->label();

    $printDesignCatalog = [
        ['key' => 'floral_kawaii', 'label' => 'Taman Bunga Rimbun', 'icon' => '🌼'],
        ['key' => 'sweet_bouquet', 'label' => 'Buket Pita Manis', 'icon' => '💐'],
        ['key' => 'tulip_garden', 'label' => 'Tangkai Tulip Besar', 'icon' => '🌷'],
        ['key' => 'atelier_classic', 'label' => 'Botanical Elegan', 'icon' => '🌿'],
    ];

    $printColorPalettes = [
        'blush_sakura' => [
            'key' => 'blush_sakura',
            'label' => 'Blush Sakura',
            'swatch' => '#F9A8D4',
            'bg' => '#FFE4EC',
            'surface' => '#FFF8FA',
            'accentInk' => '#BE185D',
            'flower1' => '#F472B6',
            'flower2' => '#FB7185',
            'leaf' => '#34D399',
        ],
        'sage_botanical' => [
            'key' => 'sage_botanical',
            'label' => 'Sage Maja',
            'swatch' => '#79AE6F',
            'bg' => '#E8F0E3',
            'surface' => '#FAF8E8',
            'accentInk' => '#346739',
            'flower1' => '#F28482',
            'flower2' => '#F6BD60',
            'leaf' => '#5C9052',
        ],
        'buttercream_daisy' => [
            'key' => 'buttercream_daisy',
            'label' => 'Buttercream',
            'swatch' => '#FBBF24',
            'bg' => '#FEF3C7',
            'surface' => '#FFFDF5',
            'accentInk' => '#92400E',
            'flower1' => '#FB923C',
            'flower2' => '#F472B6',
            'leaf' => '#65A30D',
        ],
        'lilac_dream' => [
            'key' => 'lilac_dream',
            'label' => 'Lilac Dream',
            'swatch' => '#C4B5FD',
            'bg' => '#EDE9FE',
            'surface' => '#FAF8FF',
            'accentInk' => '#6D28D9',
            'flower1' => '#A78BFA',
            'flower2' => '#F472B6',
            'leaf' => '#34D399',
        ],
        'clean_white' => [
            'key' => 'clean_white',
            'label' => 'Putih Hemat',
            'swatch' => '#FFFFFF',
            'bg' => '#FFFFFF',
            'surface' => '#FFFFFF',
            'accentInk' => '#346739',
            'flower1' => '#F472B6',
            'flower2' => '#FBBF24',
            'leaf' => '#639659',
        ],
    ];

    $cardExportData = [
        'slug' => $story->slug,
        'badgeText' => $badgeText,
        'recipientName' => $story->recipient_name,
        'senderName' => $story->sender_name,
        'eventDate' => $story->event_date?->translatedFormat('d F Y'),
        'publicUrl' => url('/s/' . $story->slug),
    ];
?>
<body
    x-data="{
        selectedSize: 'a6',
        selectedDesign: 'floral_kawaii',
        selectedPresetKey: 'blush_sakura',
        showCustomHex: true,
        designs: <?php echo \Illuminate\Support\Js::from($printDesignCatalog)->toHtml() ?>,
        presets: <?php echo \Illuminate\Support\Js::from($printColorPalettes)->toHtml() ?>,
        colors: {
            bg: '#FFE4EC',
            surface: '#FFF8FA',
            accentInk: '#BE185D',
            flower1: '#F472B6',
            flower2: '#FB7185',
            leaf: '#34D399',
        },
        cardMeta: <?php echo \Illuminate\Support\Js::from($cardExportData)->toHtml() ?>,
        downloadingCard: false,
        downloadingQr: false,
        normalizeHex(input) {
            if (!input) return null;
            let raw = String(input).trim().replace(/^#/, '');
            if (/^[0-9a-fA-F]{3}$/.test(raw)) {
                raw = raw.split('').map(c => c + c).join('');
            }
            if (/^[0-9a-fA-F]{6}$/.test(raw)) {
                return '#' + raw.toUpperCase();
            }
            return null;
        },
        hexToRgb(hex) {
            const norm = this.normalizeHex(hex) || '#FFFFFF';
            const num = parseInt(norm.slice(1), 16);
            return [(num >> 16) & 255, (num >> 8) & 255, num & 255];
        },
        mixHex(hexA, hexB, weightB = 0.5) {
            const [r1, g1, b1] = this.hexToRgb(hexA);
            const [r2, g2, b2] = this.hexToRgb(hexB);
            const w = Math.max(0, Math.min(1, weightB));
            const toHex = (n) => Math.round(n).toString(16).padStart(2, '0').toUpperCase();
            return '#' + toHex(r1 * (1 - w) + r2 * w) + toHex(g1 * (1 - w) + g2 * w) + toHex(b1 * (1 - w) + b2 * w);
        },
        isDarkHex(hex) {
            const [r, g, b] = this.hexToRgb(hex);
            return (0.299 * r + 0.587 * g + 0.114 * b) < 140;
        },
        applyPreset(key) {
            const p = this.presets[key];
            if (!p) return;
            this.selectedPresetKey = key;
            this.colors = {
                bg: p.bg,
                surface: p.surface,
                accentInk: p.accentInk,
                flower1: p.flower1,
                flower2: p.flower2,
                leaf: p.leaf,
            };
        },
        updateHexColor(field, value) {
            const norm = this.normalizeHex(value);
            if (norm) {
                this.colors[field] = norm;
                this.selectedPresetKey = 'custom';
            }
        },
        get palette() {
            const bg = this.normalizeHex(this.colors.bg) || '#FFE4EC';
            const surface = this.normalizeHex(this.colors.surface) || '#FFF8FA';
            const accentInk = this.normalizeHex(this.colors.accentInk) || '#BE185D';
            const flower1 = this.normalizeHex(this.colors.flower1) || '#F472B6';
            const flower2 = this.normalizeHex(this.colors.flower2) || '#FB7185';
            const leaf = this.normalizeHex(this.colors.leaf) || '#34D399';
            const darkSurface = this.isDarkHex(surface);

            return {
                bg,
                surface,
                accentInk,
                flower1,
                flower2,
                leaf,
                leafLight: this.mixHex(leaf, '#FFFFFF', 0.45),
                border: this.mixHex(accentInk, surface, 0.48),
                badgeBg: this.mixHex(flower1, surface, darkSurface ? 0.68 : 0.84),
                ink: darkSurface ? '#FAF8E8' : this.mixHex(accentInk, '#1F291E', 0.55),
                muted: darkSurface ? '#E2E8F0' : this.mixHex(accentInk, '#404C3F', 0.3),
                flowerCenter: '#FDE047',
                petalLight: '#FFFFFF',
            };
        },
        printCard() {
            window.print();
        },
        triggerDownload(url, filename) {
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        },
        getActiveQrSvgElement() {
            const containerId = this.selectedSize === 'a6' ? 'qr-card-container-a6' : 'qr-card-container-business';
            return document.querySelector('#' + containerId + ' .w-full.h-full svg');
        },
        getActiveArtworkSvgElement() {
            const svgId = this.selectedSize === 'a6' ? 'qr-artwork-a6' : 'qr-artwork-biz';
            return document.getElementById(svgId);
        },
        async loadSvgAsImage(svgEl, explicitW = null, explicitH = null, stripHiddenGroups = false) {
            const cloned = svgEl.cloneNode(true);
            if (!cloned.getAttribute('xmlns')) {
                cloned.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
            }
            if (stripHiddenGroups) {
                cloned.querySelectorAll('[style]').forEach((node) => {
                    if (node.style && node.style.display === 'none') {
                        node.remove();
                    }
                });
            }
            if (explicitW && explicitH) {
                cloned.setAttribute('width', String(explicitW));
                cloned.setAttribute('height', String(explicitH));
            }
            const xml = new XMLSerializer().serializeToString(cloned);
            const blob = new Blob([xml], { type: 'image/svg+xml;charset=utf-8' });
            const url = URL.createObjectURL(blob);

            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => {
                    URL.revokeObjectURL(url);
                    resolve(img);
                };
                img.onerror = (err) => {
                    URL.revokeObjectURL(url);
                    reject(err);
                };
                img.src = url;
            });
        },
        drawWrappedText(ctx, text, x, y, maxWidth, lineHeight) {
            const words = String(text || '').split(/\s+/);
            let line = '';
            let currentY = y;
            for (let i = 0; i < words.length; i++) {
                const testLine = line ? (line + ' ' + words[i]) : words[i];
                if (ctx.measureText(testLine).width > maxWidth && i > 0) {
                    ctx.fillText(line, x, currentY);
                    line = words[i];
                    currentY += lineHeight;
                } else {
                    line = testLine;
                }
            }
            if (line) {
                ctx.fillText(line, x, currentY);
            }
            return currentY + lineHeight;
        },
        drawRoundedRectPath(ctx, x, y, w, h, r) {
            ctx.beginPath();
            ctx.moveTo(x + r, y);
            ctx.lineTo(x + w - r, y);
            ctx.quadraticCurveTo(x + w, y, x + w, y + r);
            ctx.lineTo(x + w, y + h - r);
            ctx.quadraticCurveTo(x + w, y + h, x + w - r, y + h);
            ctx.lineTo(x + r, y + h);
            ctx.quadraticCurveTo(x, y + h, x, y + h - r);
            ctx.lineTo(x, y + r);
            ctx.quadraticCurveTo(x, y, x + r, y);
            ctx.closePath();
        },
        async downloadQrPngOnly() {
            const svgEl = this.getActiveQrSvgElement();
            if (!svgEl || this.downloadingQr) return;
            this.downloadingQr = true;
            try {
                const qrImg = await this.loadSvgAsImage(svgEl, 880, 880);
                const size = 1000;
                const pad = 60;
                const canvas = document.createElement('canvas');
                canvas.width = size;
                canvas.height = size;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, size, size);
                ctx.imageSmoothingEnabled = false;
                ctx.drawImage(qrImg, pad, pad, size - pad * 2, size - pad * 2);
                const pngUrl = canvas.toDataURL('image/png');
                this.triggerDownload(pngUrl, 'qr-only-' + this.cardMeta.slug + '.png');
            } catch (e) {
                alert('Gagal mengunduh gambar QR. Silakan gunakan tombol Cetak / Simpan PDF.');
            } finally {
                this.downloadingQr = false;
            }
        },
        async downloadCardPng() {
            const qrSvgEl = this.getActiveQrSvgElement();
            const artSvgEl = this.getActiveArtworkSvgElement();
            if (!qrSvgEl || !artSvgEl || this.downloadingCard) return;

            this.downloadingCard = true;
            try {
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }

                const isA6 = this.selectedSize === 'a6';
                const width = isA6 ? 1240 : 1063;  // 105mm vs 90mm @ 300dpi
                const height = isA6 ? 1748 : 650;  // 148mm vs 55mm @ 300dpi

                const [artImg, qrImg] = await Promise.all([
                    this.loadSvgAsImage(artSvgEl, width, height, true),
                    this.loadSvgAsImage(qrSvgEl, isA6 ? 380 : 204, isA6 ? 380 : 204),
                ]);

                const p = this.palette;
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');

                // 1. Render Large Vector Floral Artwork + Inner Safe Panel
                ctx.fillStyle = p.bg;
                ctx.fillRect(0, 0, width, height);
                ctx.drawImage(artImg, 0, 0, width, height);

                // Subtle dashed cut guide at outer edge
                ctx.save();
                ctx.strokeStyle = 'rgba(31, 41, 30, 0.18)';
                ctx.lineWidth = 2.5;
                ctx.setLineDash([12, 10]);
                this.drawRoundedRectPath(ctx, 10, 10, width - 20, height - 20, 32);
                ctx.stroke();
                ctx.restore();

                const padX = isA6 ? 180 : 124;
                const padTop = isA6 ? 220 : 94;

                // 2. Header Studio Branding
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = p.accentInk;
                ctx.font = 'bold ' + (isA6 ? '30px' : '20px') + ' &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                ctx.fillText('✦  MAJA FLOWER STUDIO  ✦', width / 2, padTop);

                // Badge pill
                ctx.font = 'bold ' + (isA6 ? '20px' : '14px') + ' &quot;Roboto Mono&quot;, monospace';
                const badgeText = String(this.cardMeta.badgeText || '').toUpperCase();
                const badgeW = Math.min(width - padX * 2, ctx.measureText(badgeText).width + 52);
                const badgeH = isA6 ? 40 : 28;
                const badgeY = padTop + (isA6 ? 32 : 22);
                ctx.fillStyle = p.badgeBg;
                this.drawRoundedRectPath(ctx, (width - badgeW) / 2, badgeY, badgeW, badgeH, badgeH / 2);
                ctx.fill();
                ctx.strokeStyle = p.border;
                ctx.lineWidth = 2;
                ctx.stroke();
                ctx.fillStyle = p.accentInk;
                ctx.fillText(badgeText, width / 2, badgeY + badgeH / 2);

                const headerDividerY = badgeY + badgeH + (isA6 ? 28 : 16);
                ctx.save();
                ctx.strokeStyle = p.border;
                ctx.lineWidth = 2;
                ctx.setLineDash([8, 8]);
                ctx.beginPath();
                ctx.moveTo(padX, headerDividerY);
                ctx.lineTo(width - padX, headerDividerY);
                ctx.stroke();
                ctx.restore();

                if (isA6) {
                    let y = headerDividerY + 54;

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 21px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('UNTUK TERSAYANG:', width / 2, y);
                    y += 46;

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 48px &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.recipientName, width / 2, y, width - padX * 2, 56);
                    y += 12;

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 20px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('DARI:', width / 2, y);
                    y += 38;

                    ctx.fillStyle = p.ink;
                    ctx.font = '600 32px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.senderName, width / 2, y, width - padX * 2, 40);

                    if (this.cardMeta.eventDate) {
                        y += 14;
                        const dateW = 280;
                        const dateH = 38;
                        ctx.fillStyle = p.badgeBg;
                        this.drawRoundedRectPath(ctx, (width - dateW) / 2, y - 19, dateW, dateH, 19);
                        ctx.fill();
                        ctx.fillStyle = p.muted;
                        ctx.font = '600 20px &quot;Roboto Mono&quot;, monospace';
                        ctx.fillText(this.cardMeta.eventDate, width / 2, y);
                        y += 26;
                    }

                    // Crisp White QR Box inside Safe Panel
                    const qrBoxSize = 400;
                    const qrBoxX = (width - qrBoxSize) / 2;
                    const qrBoxY = Math.max(y + 24, 745);
                    ctx.fillStyle = '#FFFFFF';
                    this.drawRoundedRectPath(ctx, qrBoxX, qrBoxY, qrBoxSize, qrBoxSize, 32);
                    ctx.fill();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 3.5;
                    ctx.stroke();

                    ctx.imageSmoothingEnabled = false;
                    ctx.drawImage(qrImg, qrBoxX + 24, qrBoxY + 24, qrBoxSize - 48, qrBoxSize - 48);

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 18px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('ID: ' + String(this.cardMeta.slug).toUpperCase(), width / 2, qrBoxY + qrBoxSize + 34);

                    // Footer inside Safe Panel (with generous bottom breathing room before y=1597 border)
                    const footerDividerY = 1368;
                    ctx.save();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 2;
                    ctx.setLineDash([8, 8]);
                    ctx.beginPath();
                    ctx.moveTo(padX, footerDividerY);
                    ctx.lineTo(width - padX, footerDividerY);
                    ctx.stroke();
                    ctx.restore();

                    ctx.fillStyle = p.ink;
                    ctx.font = 'italic 21px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    const nextY = this.drawWrappedText(
                        ctx,
                        '&quot;Scan QR Code dengan kamera HP kamu untuk membuka kenangan spesial ini&quot;',
                        width / 2,
                        footerDividerY + 38,
                        width - padX * 2,
                        30
                    );

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 19px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText(this.cardMeta.publicUrl, width / 2, nextY + 14);
                } else {
                    const contentTop = headerDividerY + 22;
                    const footerDividerY = 458;
                    const qrBoxSize = 204;
                    const qrBoxX = width - padX - qrBoxSize;
                    const qrBoxY = contentTop + 2;

                    ctx.fillStyle = '#FFFFFF';
                    this.drawRoundedRectPath(ctx, qrBoxX, qrBoxY, qrBoxSize, qrBoxSize, 20);
                    ctx.fill();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 2.5;
                    ctx.stroke();

                    ctx.imageSmoothingEnabled = false;
                    ctx.drawImage(qrImg, qrBoxX + 14, qrBoxY + 14, qrBoxSize - 28, qrBoxSize - 28);

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 12px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('ID: ' + String(this.cardMeta.slug).toUpperCase(), qrBoxX + qrBoxSize / 2, qrBoxY + qrBoxSize + 20);

                    ctx.textAlign = 'left';
                    const textMaxW = qrBoxX - padX - 28;
                    let y = contentTop + 26;

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 15px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('UNTUK TERSAYANG:', padX, y);
                    y += 32;

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 31px &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.recipientName, padX, y, textMaxW, 36);
                    y += 8;

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 14px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('DARI:', padX, y);
                    y += 24;

                    ctx.fillStyle = p.ink;
                    ctx.font = '600 22px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.senderName, padX, y, textMaxW, 26);

                    if (this.cardMeta.eventDate) {
                        y += 8;
                        ctx.fillStyle = p.muted;
                        ctx.font = '600 14px &quot;Roboto Mono&quot;, monospace';
                        ctx.fillText(this.cardMeta.eventDate, padX, y);
                    }

                    ctx.textAlign = 'center';
                    ctx.save();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 2;
                    ctx.setLineDash([7, 7]);
                    ctx.beginPath();
                    ctx.moveTo(padX, footerDividerY);
                    ctx.lineTo(width - padX, footerDividerY);
                    ctx.stroke();
                    ctx.restore();

                    ctx.fillStyle = p.ink;
                    ctx.font = 'italic 14.5px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    const nextBizY = this.drawWrappedText(
                        ctx,
                        '&quot;Scan QR Code dengan kamera HP kamu untuk membuka kenangan spesial ini&quot;',
                        width / 2,
                        footerDividerY + 24,
                        width - padX * 2,
                        20
                    );

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 14px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText(this.cardMeta.publicUrl, width / 2, nextBizY + 12);
                }

                const pngUrl = canvas.toDataURL('image/png');
                const sizeTag = isA6 ? 'A6' : '90x55mm';
                this.triggerDownload(pngUrl, 'kartu-qr-' + this.cardMeta.slug + '-' + this.selectedDesign + '-' + sizeTag + '.png');
            } catch (e) {
                alert('Gagal membuat gambar PNG. Silakan gunakan tombol Cetak / Simpan PDF.');
            } finally {
                this.downloadingCard = false;
            }
        }
    }"
    class="bg-cream-light text-dark font-body antialiased min-h-screen selection:bg-primary selection:text-cream"
>
    <!-- TOP CUSTOMIZER & PRINT TOOLBAR (Hidden during print) -->
    <header class="no-print bg-primary text-cream shadow-lg border-b border-primary-dark sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-3 space-y-3">
            <!-- Row 1: Navigation + Action Buttons -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <a
                        href="<?php echo e(route('admin.digital-stories.index')); ?>"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-cream flex items-center justify-center font-bold text-sm transition"
                        title="Kembali ke Daftar Cerita"
                    >
                        &larr;
                    </a>
                    <div>
                        <h1 class="font-heading text-base font-bold text-cream tracking-tight leading-none">
                            Studio Desain &amp; Cetak Kartu QR Buket
                        </h1>
                        <span class="font-mono text-[10px] text-accent tracking-widest uppercase">
                            <?php echo e($story->recipient_name); ?> &bull; <?php echo e($story->slug); ?>

                        </span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button
                        @click="downloadCardPng()"
                        :disabled="downloadingCard"
                        type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-primary font-bold text-xs font-mono uppercase tracking-wider hover:bg-cream transition shadow-md cursor-pointer disabled:opacity-50"
                        title="Download gambar kartu PNG siap bawa ke tukang print (300 DPI)"
                    >
                        <span x-text="downloadingCard ? 'Menyiapkan PNG...' : 'Download Kartu PNG'"></span>
                    </button>

                    <button
                        @click="downloadQrPngOnly()"
                        :disabled="downloadingQr"
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary-dark/70 hover:bg-primary-dark text-cream border border-white/20 font-semibold text-xs font-mono transition cursor-pointer disabled:opacity-50"
                        title="Download QR Code saja (PNG 1000px)"
                    >
                        <span x-text="downloadingQr ? '...' : 'QR Saja (PNG)'"></span>
                    </button>

                    <button
                        @click="printCard()"
                        type="button"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-accent text-dark font-bold text-xs font-mono uppercase tracking-wider hover:bg-cream transition shadow-md cursor-pointer"
                        title="Cetak langsung atau pilih Tujuan: Simpan sebagai PDF"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Cetak / Simpan PDF</span>
                    </button>
                </div>
            </div>

            <!-- Row 2: Design Style + Quick Presets + Card Size -->
            <div class="pt-2.5 border-t border-white/15 flex flex-col lg:flex-row lg:items-center justify-between gap-2.5">
                <!-- Design Switcher -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold mr-1">Desain:</span>
                    <template x-for="d in designs" :key="d.key">
                        <button
                            type="button"
                            @click="selectedDesign = d.key"
                            class="px-2.5 py-1.5 rounded-lg text-[11px] font-mono transition flex items-center gap-1.5 cursor-pointer border"
                            :class="selectedDesign === d.key
                                ? 'bg-cream text-dark font-bold border-cream shadow-xs'
                                : 'bg-primary-dark/50 text-cream/85 hover:bg-primary-dark border-white/10'"
                        >
                            <span x-text="d.icon"></span>
                            <span x-text="d.label"></span>
                        </button>
                    </template>
                </div>

                <!-- Preset Swatches + Custom Hex Toggle + Size -->
                <div class="flex flex-wrap items-center justify-between lg:justify-end gap-2.5">
                    <div class="flex items-center gap-1.5 bg-primary-dark/50 px-2.5 py-1.5 rounded-xl border border-white/10">
                        <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold mr-0.5">Preset:</span>
                        <template x-for="(pal, key) in presets" :key="key">
                            <button
                                type="button"
                                @click="applyPreset(key)"
                                :title="pal.label"
                                :aria-label="'Preset ' + pal.label"
                                class="w-5 h-5 rounded-full border-2 transition transform cursor-pointer"
                                :class="selectedPresetKey === key ? 'border-white scale-110 ring-2 ring-accent' : 'border-white/40 hover:scale-105'"
                                :style="`background-color: ${pal.swatch};`"
                            ></button>
                        </template>
                        <button
                            type="button"
                            @click="showCustomHex = !showCustomHex"
                            class="ml-1 px-2 py-0.5 rounded-md text-[10px] font-mono border border-white/20 cursor-pointer transition"
                            :class="showCustomHex ? 'bg-accent text-dark font-bold' : 'bg-white/10 text-cream hover:bg-white/20'"
                        >
                            Custom Hex
                        </button>
                    </div>

                    <div class="inline-flex rounded-xl bg-primary-dark/60 p-1 border border-white/10 text-[11px] font-mono">
                        <button
                            @click="selectedSize = 'a6'"
                            type="button"
                            class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                            :class="selectedSize === 'a6' ? 'bg-cream text-dark font-bold shadow-xs' : 'text-cream/80 hover:text-cream'"
                        >
                            A6 (105&times;148)
                        </button>
                        <button
                            @click="selectedSize = 'business-card'"
                            type="button"
                            class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                            :class="selectedSize === 'business-card' ? 'bg-cream text-dark font-bold shadow-xs' : 'text-cream/80 hover:text-cream'"
                        >
                            Kartu Nama (90&times;55)
                        </button>
                    </div>
                </div>
            </div>

            <!-- Row 3: Free Custom Hex Color Controls -->
            <div x-show="showCustomHex" x-cloak class="pt-2.5 border-t border-white/15">
                <div class="grid grid-cols-2 xs:grid-cols-3 lg:grid-cols-6 gap-2">
                    <template x-for="item in [
                        { key: 'bg', label: 'Latar Kartu' },
                        { key: 'surface', label: 'Panel Teks' },
                        { key: 'accentInk', label: 'Teks &amp; Bingkai' },
                        { key: 'flower1', label: 'Bunga Utama' },
                        { key: 'flower2', label: 'Bunga Kedua' },
                        { key: 'leaf', label: 'Daun &amp; Tangkai' }
                    ]" :key="item.key">
                        <div class="bg-primary-dark/60 border border-white/15 rounded-xl px-2.5 py-1.5 flex items-center gap-2">
                            <input
                                type="color"
                                :value="colors[item.key]"
                                @input="updateHexColor(item.key, $event.target.value)"
                                :aria-label="'Pilih warna ' + item.label"
                                class="w-7 h-7 rounded-lg border border-white/25 bg-transparent cursor-pointer shrink-0 p-0"
                            >
                            <div class="min-w-0 flex-1">
                                <label class="block font-mono text-[9px] uppercase tracking-wider text-accent truncate" x-html="item.label"></label>
                                <input
                                    type="text"
                                    :value="colors[item.key]"
                                    @input="updateHexColor(item.key, $event.target.value)"
                                    @blur="$event.target.value = colors[item.key]"
                                    maxlength="7"
                                    placeholder="#FF88AA"
                                    class="w-full bg-transparent border-0 p-0 font-mono text-[11px] font-bold text-cream uppercase focus:outline-none focus:ring-0"
                                >
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </header>

    <!-- PRINT PREVIEW SHEET CONTAINER -->
    <main class="max-w-5xl mx-auto px-4 py-8 sm:py-10 flex flex-col items-center justify-center">
        <!-- Florist Instructions Banner (Screen only) -->
        <div class="no-print max-w-2xl w-full bg-white border border-primary/20 rounded-2xl p-4 mb-6 shadow-sm flex items-start gap-3">
            <span class="text-xl">&#127800;</span>
            <div class="text-xs space-y-1">
                <strong class="font-heading text-primary block">Bebas Sesuaikan Hex Warna &amp; Cetak Siap Bawa ke Percetakan:</strong>
                <p class="font-body text-dark/80 leading-relaxed">
                    Gunakan <strong>Preset</strong> atau ketik langsung kode <strong>Hex Color</strong> (misal <code>#FF6B8B</code>, <code>#1E3A8A</code>, dll.) di toolbar atas untuk mencocokkan wrapping buket. Klik <strong>Download Kartu PNG</strong> (300 DPI) atau <strong>Cetak / Simpan PDF</strong>.
                </p>
            </div>
        </div>

        <!-- THE PHYSICAL PRINT PREVIEW WRAPPER -->
        <div class="print-area w-full flex items-center justify-center">
            <!-- A6 Preview -->
            <div id="qr-card-container-a6" x-show="selectedSize === 'a6'" x-cloak>
                <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'a6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'a6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a)): ?>
<?php $attributes = $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a; ?>
<?php unset($__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a)): ?>
<?php $component = $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a; ?>
<?php unset($__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a); ?>
<?php endif; ?>
            </div>

            <!-- Business Card (90x55mm) Preview -->
            <div id="qr-card-container-business" x-show="selectedSize === 'business-card'" x-cloak>
                <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'business-card']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'business-card']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a)): ?>
<?php $attributes = $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a; ?>
<?php unset($__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a)): ?>
<?php $component = $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a; ?>
<?php unset($__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a); ?>
<?php endif; ?>
            </div>
        </div>

        <!-- Direct Link & Edit Button -->
        <div class="no-print mt-8 flex flex-wrap items-center justify-center gap-3">
            <a
                href="<?php echo e(route('story.public.show', ['slug' => $story->slug])); ?>"
                target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-night-card hover:bg-night-surface text-cream text-xs font-mono transition border border-night-border"
            >
                <span>Buka Halaman Surat / Undangan &#8599;</span>
            </a>
            <a
                href="<?php echo e(route('admin.digital-stories.edit', $story)); ?>"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-cream text-primary text-xs font-mono font-semibold transition border border-primary/20"
            >
                <span>Edit Pesan &amp; Foto</span>
            </a>
        </div>
    </main>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/admin/print-qr-card.blade.php ENDPATH**/ ?>