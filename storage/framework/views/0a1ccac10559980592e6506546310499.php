<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Cetak Batch Kartu QR A4 (<?php echo e($stories->count()); ?> Pesanan) | Maja Flower</title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hedvig+Letters+Serif:opsz@12..24&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        [x-cloak] { display: none !important; }

        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            padding: 5mm;
            background: #ffffff;
        }

        .hide-cut-guides .cut-guide {
            display: none !important;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .batch-workspace {
                display: block !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: none !important;
            }
            .a4-sheet {
                width: 200mm !important;
                min-height: auto !important;
                height: auto !important;
                padding: 0 !important;
                margin: 0 auto !important;
                box-shadow: none !important;
                border: none !important;
                page-break-after: always;
                break-after: page;
            }
            .a4-sheet:last-of-type {
                page-break-after: auto;
                break-after: auto;
            }
            .slot-selected-ring {
                box-shadow: none !important;
                outline: none !important;
            }
            .print-card-wrapper {
                box-shadow: none !important;
                page-break-inside: avoid;
                break-inside: avoid;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            @page {
                size: A4 portrait;
                margin: 5mm;
            }
        }
    </style>
</head>
<?php
    $designs = \App\Domains\DigitalStory\Support\PrintCardConfig::designs();
    $presets = \App\Domains\DigitalStory\Support\PrintCardConfig::presets();

    $storyItems = $stories->map(function ($story) {
        return [
            'id' => $story->id,
            'orderCode' => $story->order_code ?? $story->slug,
            'title' => $story->title,
            'recipientName' => $story->recipient_name ?: 'Penerima',
            'senderName' => $story->sender_name ?: 'Pengirim',
            'slug' => $story->slug,
            'style' => \App\Domains\DigitalStory\Support\PrintCardConfig::resolveStyleForStory($story),
            'saveUrl' => route('admin.digital-stories.print-style', $story),
        ];
    })->values();

    $qrSvgMap = [];
    foreach ($stories as $story) {
        $qrSvgMap[$story->id] = $story->generateQrSvg();
    }
?>
<body
    x-data="window.majaBatchPrintStudio({
        items: <?php echo \Illuminate\Support\Js::from($storyItems)->toHtml() ?>,
        designs: <?php echo \Illuminate\Support\Js::from($designs)->toHtml() ?>,
        presets: <?php echo \Illuminate\Support\Js::from($presets)->toHtml() ?>,
        initialSize: <?php echo \Illuminate\Support\Js::from($initialSize ?? 'a6')->toHtml() ?>,
    })"
    class="bg-cream-light text-dark font-body antialiased min-h-screen selection:bg-primary selection:text-cream"
>
    <!-- TOAST FEEDBACK -->
    <div
        x-show="toastVisible"
        x-cloak
        x-transition
        class="no-print fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-xl bg-dark text-cream text-xs font-mono font-semibold shadow-2xl border border-accent/40"
    >
        <span x-text="toastMessage"></span>
    </div>

    <!-- TOP BAR -->
    <header class="no-print bg-primary text-cream shadow-lg border-b border-primary-dark sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a
                    href="<?php echo e(route('admin.digital-stories.index')); ?>"
                    class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-cream flex items-center justify-center font-bold text-sm transition"
                    title="Kembali ke Daftar Pesanan"
                >
                    &larr;
                </a>
                <div>
                    <h1 class="font-heading text-base font-bold text-cream tracking-tight leading-none">
                        Studio Cetak Batch Kertas A4
                    </h1>
                    <p class="font-mono text-[10px] text-accent tracking-wider uppercase mt-1">
                        <span x-text="items.length"></span> Pesanan &bull;
                        <span x-text="totalCardsCount"></span> Kartu &bull;
                        <span x-text="paginatedSheets.length"></span> Lembar A4
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Size Selector -->
                <div class="inline-flex rounded-xl bg-primary-dark/60 p-1 border border-white/10 text-[11px] font-mono">
                    <button
                        type="button"
                        @click="cardSize = 'a6'"
                        class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                        :class="cardSize === 'a6' ? 'bg-cream text-dark font-bold shadow-xs' : 'text-cream/80 hover:text-cream'"
                    >
                        A6 (4/Lembar A4)
                    </button>
                    <button
                        type="button"
                        @click="cardSize = 'business-card'"
                        class="px-2.5 py-1 rounded-lg transition cursor-pointer"
                        :class="cardSize === 'business-card' ? 'bg-cream text-dark font-bold shadow-xs' : 'text-cream/80 hover:text-cream'"
                    >
                        90&times;55 (10/Lembar A4)
                    </button>
                </div>

                <button
                    type="button"
                    @click="saveAllStyles()"
                    :disabled="savingAll"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary-dark/70 hover:bg-primary-dark text-cream border border-white/20 font-semibold text-xs font-mono transition cursor-pointer disabled:opacity-50"
                    title="Simpan warna & desain setiap kartu ke pesanan masing-masing"
                >
                    <span x-text="savingAll ? 'Menyimpan...' : 'Simpan Semua Warna'"></span>
                </button>

                <button
                    type="button"
                    @click="printSheets()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-accent text-dark font-bold text-xs font-mono uppercase tracking-wider hover:bg-cream transition shadow-md cursor-pointer"
                    title="Cetak semua lembar A4 atau Simpan sebagai PDF"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>Cetak A4 / PDF</span>
                </button>
            </div>
        </div>
    </header>

    <!-- MAIN WORKSPACE -->
    <div class="batch-workspace max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- LEFT SIDEBAR: ORDER LIST, QTY & PER-CARD COLOR EDITOR -->
        <aside class="no-print lg:col-span-4 space-y-4 lg:sticky lg:top-20">
            <!-- A4 Sheet Settings -->
            <div class="bg-white border border-primary/20 rounded-2xl p-4 shadow-sm space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-heading font-bold text-sm text-primary">Pengaturan Lembar A4</h2>
                    <span class="font-mono text-[10px] px-2 py-0.5 rounded-full bg-cream text-dark font-semibold" x-text="cardSize === 'a6' ? '2×2 = 4 Kartu/A4' : '2×5 = 10 Kartu/A4'"></span>
                </div>

                <div class="space-y-2 text-xs">
                    <template x-if="items.length === 1">
                        <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-cream-light border border-primary/15 cursor-pointer">
                            <div>
                                <span class="font-semibold text-dark block">Penuhi 1 Lembar A4 Otomatis</span>
                                <span class="text-[11px] text-dark-muted">Duplikat 1 pesanan jadi <span x-text="slotsPerPage"></span> kartu penuh agar kertas tidak terbuang.</span>
                            </div>
                            <input type="checkbox" x-model="autoFillSingle" class="w-4 h-4 accent-primary rounded cursor-pointer shrink-0">
                        </label>
                    </template>

                    <template x-if="cardSize === 'a6'">
                        <label class="flex items-center justify-between gap-2 cursor-pointer">
                            <span class="text-dark/80">Skala Fit-A4 (93% — Anti Terpotong Printer)</span>
                            <input type="checkbox" x-model="fitA4" class="w-4 h-4 accent-primary rounded cursor-pointer">
                        </label>
                    </template>

                    <label class="flex items-center justify-between gap-2 cursor-pointer">
                        <span class="text-dark/80">Tampilkan Garis Potong (Putus-putus)</span>
                        <input type="checkbox" x-model="showCutGuides" class="w-4 h-4 accent-primary rounded cursor-pointer">
                    </label>

                    <label class="flex items-center justify-between gap-2 cursor-pointer">
                        <span class="text-dark/80">Beri Jarak Antar Kartu (2.5mm)</span>
                        <input type="checkbox" x-model="cardGap" class="w-4 h-4 accent-primary rounded cursor-pointer">
                    </label>
                </div>

                <!-- Remaining Slots Helper -->
                <div
                    x-show="remainingOnLastSheet > 0"
                    x-cloak
                    class="p-2.5 rounded-xl bg-cream border border-primary/20 flex items-center justify-between gap-2"
                >
                    <p class="text-[11px] text-dark leading-snug">
                        Lembar terakhir masih ada <strong x-text="remainingOnLastSheet"></strong> slot kosong.
                    </p>
                    <button
                        type="button"
                        @click="fillRemainingWithActive()"
                        class="px-2.5 py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-cream font-mono text-[10px] font-bold shrink-0 cursor-pointer transition"
                    >
                        + Isi Penuh
                    </button>
                </div>
            </div>

            <!-- Order Queue List (Select Card + Qty) -->
            <div class="bg-white border border-primary/20 rounded-2xl p-4 shadow-sm space-y-2.5">
                <div class="flex items-center justify-between">
                    <h2 class="font-heading font-bold text-sm text-primary">Daftar Kartu di Lembar</h2>
                    <span class="font-mono text-[10px] text-dark-muted">Klik kartu untuk atur warna</span>
                </div>

                <div class="space-y-2 max-h-60 overflow-y-auto pr-1">
                    <template x-for="item in items" :key="item.id">
                        <div
                            @click="selectCard(item.id)"
                            class="p-2.5 rounded-xl border transition cursor-pointer flex items-center justify-between gap-2"
                            :class="activeStoryId === item.id ? 'bg-cream-light border-primary ring-1 ring-primary' : 'bg-white border-primary/15 hover:border-primary/40'"
                        >
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span
                                    class="w-6 h-6 rounded-full border shrink-0 shadow-xs"
                                    :style="`background-color: ${styles[item.id]?.colors?.bg || '#FFE4EC'}; border-color: ${styles[item.id]?.colors?.accentInk || '#BE185D'};`"
                                ></span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-dark truncate" x-text="item.recipientName"></p>
                                    <p class="font-mono text-[10px] text-dark-muted truncate">
                                        <span x-text="item.orderCode"></span> &bull; <span x-text="item.senderName"></span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1 shrink-0" @click.stop>
                                <button
                                    type="button"
                                    @click="decrementQty(item.id)"
                                    class="w-6 h-6 rounded-lg bg-cream hover:bg-cream-dark text-dark font-mono font-bold text-xs flex items-center justify-center cursor-pointer"
                                    title="Kurangi jumlah cetak"
                                >
                                    &minus;
                                </button>
                                <span class="w-6 text-center font-mono text-xs font-bold text-dark" x-text="quantities[item.id]"></span>
                                <button
                                    type="button"
                                    @click="incrementQty(item.id)"
                                    class="w-6 h-6 rounded-lg bg-primary hover:bg-primary-dark text-cream font-mono font-bold text-xs flex items-center justify-center cursor-pointer"
                                    title="Tambah jumlah cetak"
                                >
                                    +
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Per-Card Color & Design Editor -->
            <div x-show="activeItem" class="bg-white border border-primary/20 rounded-2xl p-4 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-2 border-b border-primary/10 pb-2.5">
                    <div class="min-w-0">
                        <span class="font-mono text-[10px] uppercase tracking-wider text-primary font-semibold block">Edit Warna Kartu Terpilih:</span>
                        <h3 class="font-heading font-bold text-sm text-dark truncate" x-text="activeItem?.recipientName"></h3>
                    </div>
                    <button
                        type="button"
                        @click="saveActiveStyle()"
                        :disabled="savingStyle"
                        class="px-2.5 py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-cream font-mono text-[10px] font-bold shrink-0 cursor-pointer disabled:opacity-50 transition"
                    >
                        <span x-text="savingStyle ? '...' : 'Simpan'"></span>
                    </button>
                </div>

                <!-- Design Style Switcher -->
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-wider text-dark-muted font-semibold block mb-1.5">Desain Ilustrasi:</span>
                    <div class="grid grid-cols-2 gap-1.5">
                        <template x-for="d in designs" :key="d.key">
                            <button
                                type="button"
                                @click="setActiveDesign(d.key)"
                                class="px-2 py-1.5 rounded-lg text-[11px] font-mono border text-left flex items-center gap-1.5 cursor-pointer transition"
                                :class="activeStyle.design === d.key ? 'bg-primary text-cream border-primary font-bold' : 'bg-cream-light text-dark border-primary/15 hover:border-primary/40'"
                            >
                                <span x-text="d.icon"></span>
                                <span class="truncate" x-text="d.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Preset Swatches -->
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-wider text-dark-muted font-semibold block mb-1.5">Preset Warna:</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <template x-for="(pal, key) in presets" :key="key">
                            <button
                                type="button"
                                @click="applyPresetToActive(key)"
                                :title="pal.label"
                                class="px-2 py-1 rounded-lg border text-[10px] font-mono flex items-center gap-1.5 cursor-pointer transition"
                                :class="activeStyle.preset === key ? 'border-primary bg-cream font-bold text-dark ring-1 ring-primary' : 'border-primary/15 bg-white text-dark-muted hover:border-primary/40'"
                            >
                                <span class="w-3.5 h-3.5 rounded-full border border-dark/20 shrink-0" :style="`background-color: ${pal.swatch};`"></span>
                                <span x-text="pal.label"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Custom Hex Colors -->
                <div class="grid grid-cols-2 xs:grid-cols-3 gap-2">
                    <template x-for="field in [
                        { key: 'bg', label: 'Latar' },
                        { key: 'surface', label: 'Panel' },
                        { key: 'accentInk', label: 'Teks' },
                        { key: 'flower1', label: 'Bunga 1' },
                        { key: 'flower2', label: 'Bunga 2' },
                        { key: 'leaf', label: 'Daun' }
                    ]" :key="field.key">
                        <div class="bg-cream-light border border-primary/15 rounded-xl px-2 py-1.5 flex items-center gap-1.5">
                            <input
                                type="color"
                                :value="activeStyle.colors[field.key]"
                                @input="updateActiveColor(field.key, $event.target.value)"
                                class="w-6 h-6 rounded border border-dark/20 bg-transparent cursor-pointer shrink-0 p-0"
                            >
                            <div class="min-w-0 flex-1">
                                <label class="block font-mono text-[9px] uppercase text-dark-muted truncate" x-text="field.label"></label>
                                <input
                                    type="text"
                                    :value="activeStyle.colors[field.key]"
                                    @input="updateActiveColor(field.key, $event.target.value)"
                                    maxlength="7"
                                    class="w-full bg-transparent border-0 p-0 font-mono text-[10px] font-bold text-dark uppercase focus:outline-none"
                                >
                            </div>
                        </div>
                    </template>
                </div>

                <button
                    x-show="items.length > 1"
                    type="button"
                    @click="applyActiveStyleToAll()"
                    class="w-full py-2 rounded-xl bg-cream hover:bg-cream-dark text-dark font-mono text-[11px] font-semibold border border-primary/20 cursor-pointer transition"
                >
                    Samakan Warna Ini ke Semua Kartu
                </button>
            </div>
        </aside>

        <!-- RIGHT PREVIEW & PRINT SHEETS -->
        <main class="lg:col-span-8 space-y-6 overflow-x-auto pb-8" :class="{ 'hide-cut-guides': !showCutGuides }">
            <template x-if="paginatedSheets.length === 0">
                <div class="no-print bg-white border border-primary/20 rounded-2xl p-10 text-center text-sm font-mono text-dark-muted">
                    Semua jumlah cetak bernilai 0. Tambahkan minimal 1 kartu di panel sebelah kiri.
                </div>
            </template>

            <template x-for="sheet in paginatedSheets" :key="sheet.pageIndex">
                <div class="space-y-2">
                    <div class="no-print flex items-center justify-between px-1">
                        <span class="font-mono text-xs font-bold text-primary">
                            Lembar A4 #<span x-text="sheet.pageIndex"></span>
                            (<span x-text="sheet.slots.length"></span> / <span x-text="slotsPerPage"></span> slot terisi)
                        </span>
                        <span class="font-mono text-[11px] text-dark-muted">210mm &times; 297mm</span>
                    </div>

                    <section class="a4-sheet mx-auto shadow-xl border border-primary/15">
                        <div
                            class="grid grid-cols-2 justify-center content-start"
                            :style="cardGap ? 'gap: 2.5mm;' : 'gap: 0;'"
                        >
                            <template x-for="slot in sheet.slots" :key="slot.uid">
                                <div
                                    @click="selectCard(slot.storyId)"
                                    class="relative cursor-pointer transition"
                                    :class="activeStoryId === slot.storyId ? 'slot-selected-ring ring-2 ring-primary ring-offset-1' : ''"
                                    :style="cardSize === 'a6'
                                        ? (fitA4 ? 'width: 97.65mm; height: 137.64mm; overflow: hidden;' : 'width: 105mm; height: 148mm; overflow: hidden;')
                                        : 'width: 90mm; height: 55mm; overflow: hidden;'"
                                    x-data="{
                                        get selectedDesign() { return getDesign(slot.storyId); },
                                        get palette() { return getPalette(slot.storyId); }
                                    }"
                                >
                                    <div
                                        :style="cardSize === 'a6' && fitA4
                                            ? 'width: 105mm; height: 148mm; transform: scale(0.93); transform-origin: top left;'
                                            : ''"
                                    >
                                        <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <template x-if="slot.storyId === <?php echo e($story->id); ?> && cardSize === 'a6'">
                                                <div>
                                                    <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'a6','idPrefix' => 'qr-batch-' . $story->id,'isBatch' => true,'qrSvgHtml' => $qrSvgMap[$story->id]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'a6','idPrefix' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('qr-batch-' . $story->id),'isBatch' => true,'qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($qrSvgMap[$story->id])]); ?>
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
                                            </template>
                                            <template x-if="slot.storyId === <?php echo e($story->id); ?> && cardSize === 'business-card'">
                                                <div>
                                                    <?php if (isset($component)) { $__componentOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbd3c7f6f12e3961f04a6c744ab6ea29a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-print','data' => ['story' => $story,'size' => 'business-card','idPrefix' => 'qr-batch-' . $story->id,'isBatch' => true,'qrSvgHtml' => $qrSvgMap[$story->id]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-print'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['story' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($story),'size' => 'business-card','idPrefix' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute('qr-batch-' . $story->id),'isBatch' => true,'qrSvgHtml' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($qrSvgMap[$story->id])]); ?>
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
                                            </template>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </section>
                </div>
            </template>
        </main>
    </div>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/admin/print-qr-batch.blade.php ENDPATH**/ ?>