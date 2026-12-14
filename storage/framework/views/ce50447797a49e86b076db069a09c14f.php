<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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

        .a4-autofill-sheet {
            width: 210mm;
            min-height: 297mm;
            padding: 5mm;
            background: #ffffff;
        }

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
            .a4-autofill-sheet {
                width: 200mm !important;
                min-height: auto !important;
                height: auto !important;
                padding: 0 !important;
                margin: 0 auto !important;
                box-shadow: none !important;
                border: none !important;
            }
            .print-card-wrapper {
                box-shadow: none !important;
                page-break-inside: avoid;
                break-inside: avoid;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .print-hide-autofill {
                display: none !important;
            }
            .print-show-autofill {
                display: block !important;
            }
            @page {
                size: A4 portrait;
                margin: 5mm;
            }
        }
    </style>
</head>
<?php
    $badgeText = $story->occasion
        ? trim(($story->occasion->icon ? $story->occasion->icon . ' ' : '') . $story->occasion->name)
        : $story->story_type->label();

    $printDesignCatalog = \App\Domains\DigitalStory\Support\PrintCardConfig::designs();
    $printColorPalettes = \App\Domains\DigitalStory\Support\PrintCardConfig::presets();
    $savedStyle = \App\Domains\DigitalStory\Support\PrintCardConfig::resolveStyleForStory($story);
    $cachedQrSvg = $story->generateQrSvg();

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
        selectedDesign: <?php echo \Illuminate\Support\Js::from($savedStyle['design'])->toHtml() ?>,
        selectedPresetKey: <?php echo \Illuminate\Support\Js::from($savedStyle['preset'])->toHtml() ?>,
        showCustomHex: true,
        autoFillA4: true,
        previewMode: 'single',
        savingStyle: false,
        saveStyleStatus: '',
        designs: <?php echo \Illuminate\Support\Js::from($printDesignCatalog)->toHtml() ?>,
        presets: <?php echo \Illuminate\Support\Js::from($printColorPalettes)->toHtml() ?>,
        colors: <?php echo \Illuminate\Support\Js::from($savedStyle['colors'])->toHtml() ?>,
        cardMeta: <?php echo \Illuminate\Support\Js::from($cardExportData)->toHtml() ?>,
        downloadingCard: false,
        downloadingQr: false,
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
        selectDesign(design) {
            if (!design) return;
            this.selectedDesign = design.key;
            if (design.recommendedPreset && this.presets[design.recommendedPreset]) {
                this.applyPreset(design.recommendedPreset);
            }
        },
        updateHexColor(field, value) {
            const norm = window.majaPrintColorHelpers.normalizeHex(value);
            if (norm) {
                this.colors[field] = norm;
                this.selectedPresetKey = 'custom';
            }
        },
        get palette() {
            return window.majaPrintColorHelpers.computePalette(this.colors);
        },
        async saveCardStyle() {
            if (this.savingStyle) return;
            this.savingStyle = true;
            this.saveStyleStatus = '';
            try {
                const csrf = document.querySelector('meta[name=csrf-token]')?.getAttribute('content') || '';
                const res = await fetch('<?php echo e(route('admin.digital-stories.print-style', $story)); ?>', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        design: this.selectedDesign,
                        preset: this.selectedPresetKey,
                        colors: this.colors,
                    }),
                });
                this.saveStyleStatus = res.ok ? 'Tersimpan!' : 'Gagal';
            } catch (e) {
                this.saveStyleStatus = 'Gagal';
            } finally {
                this.savingStyle = false;
                setTimeout(() => { this.saveStyleStatus = ''; }, 2500);
            }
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
                    this.loadSvgAsImage(qrSvgEl, isA6 ? 380 : 350, isA6 ? 380 : 350),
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

                const padX = isA6 ? 180 : 100;
                const padTop = isA6 ? 220 : 82;

                if (isA6) {
                    // 2. Header Studio Branding
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 30px &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                    ctx.fillText('✦  MAJA FLOWER STUDIO  ✦', width / 2, padTop);

                    // Badge pill
                    ctx.font = 'bold 20px &quot;Roboto Mono&quot;, monospace';
                    const badgeText = String(this.cardMeta.badgeText || '').toUpperCase();
                    const badgeW = Math.min(width - padX * 2, ctx.measureText(badgeText).width + 52);
                    const badgeH = 40;
                    const badgeY = padTop + 32;
                    ctx.fillStyle = p.badgeBg;
                    this.drawRoundedRectPath(ctx, (width - badgeW) / 2, badgeY, badgeW, badgeH, badgeH / 2);
                    ctx.fill();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 2;
                    ctx.stroke();
                    ctx.fillStyle = p.accentInk;
                    ctx.fillText(badgeText, width / 2, badgeY + badgeH / 2);

                    const headerDividerY = badgeY + badgeH + 28;
                    ctx.save();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 2;
                    ctx.setLineDash([8, 8]);
                    ctx.beginPath();
                    ctx.moveTo(padX, headerDividerY);
                    ctx.lineTo(width - padX, headerDividerY);
                    ctx.stroke();
                    ctx.restore();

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
                    ctx.drawImage(qrImg, qrBoxX + 18, qrBoxY + 18, qrBoxSize - 36, qrBoxSize - 36);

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
                    // 90x55mm Business Card: Large 360px (~30.5mm) Scannable QR Box on Right + Balanced Left Column
                    const qrBoxSize = 360;
                    const qrBoxX = width - padX - qrBoxSize;
                    const qrBoxY = 115;

                    ctx.fillStyle = '#FFFFFF';
                    this.drawRoundedRectPath(ctx, qrBoxX, qrBoxY, qrBoxSize, qrBoxSize, 22);
                    ctx.fill();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 3;
                    ctx.stroke();

                    ctx.imageSmoothingEnabled = false;
                    ctx.drawImage(qrImg, qrBoxX + 14, qrBoxY + 14, qrBoxSize - 28, qrBoxSize - 28);

                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 12px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('ID: ' + String(this.cardMeta.slug).toUpperCase(), qrBoxX + qrBoxSize / 2, qrBoxY + qrBoxSize + 24);

                    // Left Info Column
                    const textMaxW = qrBoxX - padX - 32;
                    ctx.textAlign = 'left';
                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 20px &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                    ctx.fillText('✦ MAJA FLOWER STUDIO', padX, padTop);

                    const badgeText = String(this.cardMeta.badgeText || '').toUpperCase();
                    ctx.font = 'bold 13px &quot;Roboto Mono&quot;, monospace';
                    const badgeW = Math.min(textMaxW, ctx.measureText(badgeText).width + 36);
                    const badgeH = 26;
                    const badgeY = padTop + 22;
                    ctx.fillStyle = p.badgeBg;
                    this.drawRoundedRectPath(ctx, padX, badgeY, badgeW, badgeH, badgeH / 2);
                    ctx.fill();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 1.5;
                    ctx.stroke();
                    ctx.textAlign = 'center';
                    ctx.fillStyle = p.accentInk;
                    ctx.fillText(badgeText, padX + badgeW / 2, badgeY + badgeH / 2);

                    ctx.textAlign = 'left';
                    let y = badgeY + badgeH + 42;
                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 14px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('UNTUK TERSAYANG:', padX, y);
                    y += 30;

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 31px &quot;Hedvig Letters Serif&quot;, Georgia, serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.recipientName, padX, y, textMaxW, 34);
                    y += 8;

                    ctx.fillStyle = p.muted;
                    ctx.font = 'bold 13px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText('DARI:', padX, y);
                    y += 24;

                    ctx.fillStyle = p.ink;
                    ctx.font = '600 22px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    y = this.drawWrappedText(ctx, this.cardMeta.senderName, padX, y, textMaxW, 26);

                    const footerY = 515;
                    ctx.save();
                    ctx.strokeStyle = p.border;
                    ctx.lineWidth = 1.5;
                    ctx.setLineDash([6, 6]);
                    ctx.beginPath();
                    ctx.moveTo(padX, footerY);
                    ctx.lineTo(qrBoxX - 32, footerY);
                    ctx.stroke();
                    ctx.restore();

                    ctx.fillStyle = p.ink;
                    ctx.font = 'italic 13.5px &quot;Plus Jakarta Sans&quot;, sans-serif';
                    ctx.fillText('Scan QR dengan kamera HP untuk membuka', padX, footerY + 22);

                    ctx.fillStyle = p.accentInk;
                    ctx.font = 'bold 13px &quot;Roboto Mono&quot;, monospace';
                    ctx.fillText(this.cardMeta.publicUrl.replace(/^https?:\/\//, ''), padX, footerY + 44);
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
                        @click="saveCardStyle()"
                        :disabled="savingStyle"
                        type="button"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-primary-dark/70 hover:bg-primary-dark text-cream border border-white/20 font-semibold text-xs font-mono transition cursor-pointer disabled:opacity-50"
                        title="Simpan warna & desain ini ke pesanan (otomatis terpakai saat Cetak Batch)"
                    >
                        <span x-text="savingStyle ? 'Menyimpan...' : (saveStyleStatus || 'Simpan Warna')"></span>
                    </button>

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
                        title="Cetak langsung ke A4 atau Simpan sebagai PDF"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span x-text="autoFillA4 ? (selectedSize === 'a6' ? 'Cetak 1 A4 (4× A6)' : 'Cetak 1 A4 (10× Kartu)') : 'Cetak 1 Kartu'"></span>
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
                            @click="selectDesign(d)"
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
        <!-- Florist Instructions & A4 Auto-Fill Bar (Screen only) -->
        <div class="no-print max-w-3xl w-full bg-white border border-primary/20 rounded-2xl p-4 mb-6 shadow-sm space-y-3">
            <div class="flex items-start gap-3">
                <span class="text-xl">&#127800;</span>
                <div class="text-xs space-y-1 flex-1">
                    <strong class="font-heading text-primary block">Penuhi 1 Kertas A4 Otomatis &amp; Simpan Warna Per Kartu:</strong>
                    <p class="font-body text-dark/80 leading-relaxed">
                        Saat mencetak 1 pesanan, mode <strong>Penuhi 1 Lembar A4</strong> otomatis menggandakan kartu ini menjadi <strong x-text="selectedSize === 'a6' ? '4 kartu A6 (2×2)' : '10 kartu 90×55mm (2×5)'"></strong> dalam 1 lembar A4 agar tidak boros kertas.
                    </p>
                </div>
            </div>

            <div class="pt-2.5 border-t border-primary/10 flex flex-wrap items-center justify-between gap-2 text-xs">
                <label class="inline-flex items-center gap-2 font-semibold text-dark cursor-pointer">
                    <input type="checkbox" x-model="autoFillA4" class="w-4 h-4 accent-primary rounded cursor-pointer">
                    <span>Penuhi 1 Lembar A4 saat Cetak (<span x-text="selectedSize === 'a6' ? '4× A6' : '10× Kartu Nama'"></span>)</span>
                </label>

                <div class="flex items-center gap-2">
                    <div x-show="autoFillA4" class="inline-flex rounded-lg bg-cream-light p-0.5 border border-primary/15 font-mono text-[11px]">
                        <button
                            type="button"
                            @click="previewMode = 'single'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer"
                            :class="previewMode === 'single' ? 'bg-primary text-cream font-bold' : 'text-dark-muted hover:text-dark'"
                        >
                            Edit 1 Kartu
                        </button>
                        <button
                            type="button"
                            @click="previewMode = 'a4'"
                            class="px-2.5 py-1 rounded-md transition cursor-pointer"
                            :class="previewMode === 'a4' ? 'bg-primary text-cream font-bold' : 'text-dark-muted hover:text-dark'"
                        >
                            Pratinjau Lembar A4
                        </button>
                    </div>

                    <a
                        href="<?php echo e(route('admin.digital-stories.print-batch', ['ids' => $story->id])); ?>"
                        class="px-2.5 py-1.5 rounded-lg bg-cream hover:bg-cream-dark text-dark font-mono text-[11px] font-semibold border border-primary/20 transition"
                    >
                        Studio Batch A4 &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- THE PHYSICAL PRINT PREVIEW WRAPPER (Single Card Studio) -->
        <div
            class="print-area w-full flex items-center justify-center"
            x-show="!autoFillA4 || previewMode === 'single'"
            :class="autoFillA4 ? 'print-hide-autofill' : ''"
        >
            <!-- A6 Preview -->
            <div id="qr-card-container-a6" x-show="selectedSize === 'a6'" x-cloak>
                <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'a6','qrSvgHtml' => $cachedQrSvg]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'a6','qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cachedQrSvg)]); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'business-card','qrSvgHtml' => $cachedQrSvg]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'business-card','qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cachedQrSvg)]); ?>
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

        <!-- A4 AUTO-FILL SHEET (4x A6 or 10x Business Card on 1 A4 Sheet) -->
        <div
            class="print-area w-full overflow-x-auto"
            x-show="autoFillA4 && previewMode === 'a4'"
            x-cloak
            :class="autoFillA4 ? 'print-show-autofill' : 'print-hide-autofill'"
        >
            <section class="a4-autofill-sheet mx-auto shadow-xl border border-primary/15">
                <!-- 4x A6 Grid (Fit-A4 93% = 97.65x137.64mm each) -->
                <div x-show="selectedSize === 'a6'" class="grid grid-cols-2 justify-center content-start" style="gap: 2.5mm;">
                    <?php for($copy = 0; $copy < 4; $copy++): ?>
                        <div style="width: 97.65mm; height: 137.64mm; overflow: hidden;">
                            <div style="width: 105mm; height: 148mm; transform: scale(0.93); transform-origin: top left;">
                                <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'a6','idPrefix' => 'qr-sheet-a6','isBatch' => true,'qrSvgHtml' => $cachedQrSvg]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'a6','idPrefix' => 'qr-sheet-a6','isBatch' => true,'qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cachedQrSvg)]); ?>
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
                    <?php endfor; ?>
                </div>

                <!-- 10x Business Card Grid (90x55mm actual size) -->
                <div x-show="selectedSize === 'business-card'" class="grid grid-cols-2 justify-center content-start" style="gap: 2.5mm;">
                    <?php for($copy = 0; $copy < 10; $copy++): ?>
                        <div style="width: 90mm; height: 55mm; overflow: hidden;">
                            <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'business-card','idPrefix' => 'qr-sheet-biz','isBatch' => true,'qrSvgHtml' => $cachedQrSvg]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'business-card','idPrefix' => 'qr-sheet-biz','isBatch' => true,'qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($cachedQrSvg)]); ?>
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
                    <?php endfor; ?>
                </div>
            </section>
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