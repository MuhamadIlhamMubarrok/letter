<?php
    $isWedding = $story->story_type === \App\Domains\DigitalStory\Enums\StoryType::WEDDING_INVITATION;
    $occasionItems = $occasions->map->toSnapshotArray()->values();
    $defaultOccasionId = old('occasion_id', $story->occasion_id ?? ($occasions->firstWhere('is_default', true)?->id ?? $occasions->first()?->id));
    $existingPhotosCount = $story->media ? $story->media->count() : 0;
    $meta = is_array($story->metadata) ? $story->metadata : [];

    $intakeConfig = [
        'isWedding' => $isWedding,
        'selectedTemplate' => old('template_key', $story->template_key?->value ?? ($isWedding ? 'online_wedding' : 'online_love_letter')),
        'occasions' => $occasionItems,
        'selectedOccasionId' => $defaultOccasionId ? (int) $defaultOccasionId : null,
        'eventDate' => old('event_date', $story->event_date ? ($isWedding ? $story->event_date->format('Y-m-d\TH:i') : $story->event_date->format('Y-m-d')) : ''),
        'existingPhotosCount' => $existingPhotosCount,
    ];
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Pengisian Data <?php echo e($story->story_type->label()); ?> — Maja Flower</title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hedvig+Letters+Serif:opsz@12..24&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <script>
        window.majaCustomerIntake = function (config) {
            return {
                isWedding: Boolean(config.isWedding),
                selectedTemplate: config.selectedTemplate,
                occasions: config.occasions || [],
                selectedOccasionId: config.selectedOccasionId ?? null,
                eventDate: config.eventDate || '',
                existingPhotosCount: Number(config.existingPhotosCount || 0),
                deletedPhotoIds: [],
                newPhotos: [],
                photoLimitWarning: '',
                submitting: false,
                openHints: {
                    template: false,
                    content: false,
                    maps: false,
                    photos: false,
                    audio: false,
                },

                toggleHint(key) {
                    this.openHints[key] = !this.openHints[key];
                },

                get currentOccasion() {
                    const found = this.occasions.find(o => Number(o.id) === Number(this.selectedOccasionId));
                    return found || {
                        id: null,
                        name: 'Ucapan Umum',
                        icon: '🌸',
                        date_label: 'Tanggal Momen Spesial (Opsional)',
                        date_mode: 'date_badge',
                        date_badge_prefix: '🌸 Momen Spesial',
                        title_placeholder: 'Contoh: Pesan Spesial Untukmu',
                        show_romantic_extras: false,
                    };
                },

                get datePreviewHint() {
                    const mode = this.currentOccasion.date_mode;
                    if (mode === 'none') {
                        return 'Tanggal hanya dicatat untuk arsip pesanan, tidak ditampilkan di halaman surat.';
                    }
                    if (!this.eventDate) {
                        return 'Opsional — boleh dikosongkan jika tidak ingin menampilkan tanggal di surat.';
                    }
                    if (mode === 'count_up') {
                        return 'Akan tampil sebagai penghitung hari bersama (contoh: "Sudah 365 Hari Bersama").';
                    }
                    if (mode === 'count_down') {
                        return 'Akan tampil sebagai hitung mundur live (Hari : Jam : Menit : Detik) menuju tanggal pilihan.';
                    }
                    if (mode === 'birth_age') {
                        return 'Akan tampil sebagai tanggal kelahiran beserta perhitungan usia.';
                    }
                    return 'Akan tampil sebagai badge tanggal: ' + (this.currentOccasion.date_badge_prefix || '🌸 Momen Spesial') + ' • ' + this.eventDate;
                },

                get maxNewPhotosAllowed() {
                    const remainingExisting = Math.max(0, this.existingPhotosCount - this.deletedPhotoIds.length);
                    return Math.max(0, 12 - remainingExisting);
                },

                get totalSelectedPhotos() {
                    const remainingExisting = Math.max(0, this.existingPhotosCount - this.deletedPhotoIds.length);
                    return remainingExisting + this.newPhotos.length;
                },

                handlePhotoSelection(e) {
                    const files = Array.from(e.target.files || []);
                    this.photoLimitWarning = '';
                    if (files.length > this.maxNewPhotosAllowed) {
                        this.photoLimitWarning = 'Maksimal total 12 foto. Mohon pilih maksimal ' + this.maxNewPhotosAllowed + ' foto.';
                        e.target.value = '';
                        this.newPhotos = [];
                        return;
                    }
                    this.newPhotos = [];
                    files.forEach((file, idx) => {
                        const reader = new FileReader();
                        reader.onload = (ev) => {
                            this.newPhotos.push({ id: idx, url: ev.target.result, name: file.name });
                        };
                        reader.readAsDataURL(file);
                    });
                }
            };
        };
    </script>
</head>
<body class="bg-canvas text-cream font-sans antialiased min-h-screen py-6 sm:py-10 px-3 sm:px-6 selection:bg-primary selection:text-cream">
    <div x-data="majaCustomerIntake(<?php echo \Illuminate\Support\Js::from($intakeConfig)->toHtml() ?>)" class="max-w-4xl mx-auto space-y-6">

        <!-- TOP BRANDING & ORDER SUMMARY -->
        <header class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-7 shadow-2xl space-y-4">
            <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-primary to-secondary flex items-center justify-center text-cream text-lg shadow-lg shadow-primary/30 shrink-0">
                        <i class="fa-solid <?php echo e($isWedding ? 'fa-ring' : 'fa-envelope-open-text'); ?>"></i>
                    </div>
                    <div>
                        <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold block">
                            Maja Flower Atelier • Self-Service Form
                        </span>
                        <h1 class="font-heading text-xl sm:text-2xl font-bold text-cream">
                            Pengisian Data <?php echo e($story->story_type->label()); ?>

                        </h1>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <?php if($story->order_code): ?>
                        <span class="px-2.5 py-1 rounded-lg bg-primary/30 border border-primary/50 text-accent font-mono text-xs font-bold">
                            Order: <?php echo e($story->order_code); ?>

                        </span>
                    <?php endif; ?>
                    <span class="px-2.5 py-1 rounded-lg bg-night-bg border border-border-subtle text-neutral-300 font-mono text-xs">
                        Paket: <?php echo e($story->duration_plan->shortLabel()); ?>

                    </span>
                </div>
            </div>

            <!-- Interactive Explanation Callout -->
            <div class="p-4 rounded-xl bg-night-bg border border-border-subtle flex items-start gap-3 text-xs text-neutral-300 leading-relaxed">
                <i class="fa-solid fa-shield-check text-accent text-base mt-0.5 shrink-0"></i>
                <div>
                    <strong class="text-cream block mb-0.5">Alur Aman &amp; Mudah:</strong>
                    Lengkapi data di bawah ini sesuai keinginan Anda. Setelah dikirim, tim florist kami akan <strong>mengecek &amp; memvalidasi</strong> tampilannya terlebih dahulu sebelum dipublish. Masa aktif paket <strong>(<?php echo e($story->duration_plan->label()); ?>)</strong> baru mulai dihitung saat pesanan resmi dipublish.
                </div>
            </div>
        </header>

        <!-- VALIDATION ERRORS / ALERTS -->
        <?php if(session('error')): ?>
            <div class="p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-xs font-mono">
                <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-rose-200 text-xs space-y-1">
                <p class="font-bold"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Mohon periksa kembali isian berikut:</p>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p class="ml-4">• <?php echo e($err); ?></p>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form
            action="<?php echo e(route('story.intake.store', ['token' => $story->intake_token])); ?>"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitting = true"
            class="space-y-6"
        >
            <?php echo csrf_field(); ?>

            <!-- LANGKAH 1: PILIH TEMPLATE DESAIN -->
            <section class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-4">
                <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2 border-b border-border-subtle pb-3">
                    <div>
                        <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">Langkah 1</span>
                        <h2 class="font-heading text-lg font-bold text-cream">Pilih Template Desain</h2>
                    </div>
                    <button
                        type="button"
                        @click="toggleHint('template')"
                        class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 border border-border-subtle text-accent font-mono text-[11px] flex items-center gap-1.5 cursor-pointer transition self-start xs:self-auto"
                    >
                        <i class="fa-regular fa-circle-question"></i>
                        <span x-text="openHints.template ? 'Tutup Panduan' : 'Apa fungsi bagian ini?'"></span>
                    </button>
                </div>

                <div
                    x-show="openHints.template"
                    x-cloak
                    class="p-3.5 rounded-xl bg-primary/15 border border-primary/40 text-xs text-neutral-200 leading-relaxed"
                >
                    <strong>Penjelasan Template:</strong> Template menentukan gaya visual, animasi amplop pembuka, palet warna, dan nuansa halaman saat dibuka di smartphone. Klik tombol <strong>"Contoh Live"</strong> pada kartu template untuk mencoba demo interaktifnya terlebih dahulu sebelum memilih.
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <?php $__currentLoopData = $templates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tpl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label
                            class="relative p-4 sm:p-5 rounded-2xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between"
                            :class="selectedTemplate === '<?php echo e($tpl->value); ?>' ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40' : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                        >
                            <input type="radio" name="template_key" value="<?php echo e($tpl->value); ?>" x-model="selectedTemplate" class="sr-only">
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <span class="px-2.5 py-0.5 rounded-md bg-primary/30 text-accent font-mono text-[10px] font-bold border border-primary/40">
                                        <?php echo e($tpl->badge()); ?>

                                    </span>
                                    <span
                                        class="w-4 h-4 rounded-full border-2 flex items-center justify-center shrink-0"
                                        :class="selectedTemplate === '<?php echo e($tpl->value); ?>' ? 'border-accent bg-accent' : 'border-neutral-500'"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full bg-dark" x-show="selectedTemplate === '<?php echo e($tpl->value); ?>'"></span>
                                    </span>
                                </div>
                                <h3 class="font-heading font-bold text-cream text-sm sm:text-base"><?php echo e($tpl->title()); ?></h3>
                                <p class="text-xs text-neutral-300 mt-1 leading-relaxed"><?php echo e($tpl->description()); ?></p>
                                <div class="flex flex-wrap gap-1 mt-3">
                                    <?php $__currentLoopData = $tpl->features(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="px-2 py-0.5 bg-night-surface text-neutral-300 rounded-md text-[9px] font-mono border border-border-subtle">
                                            ✓ <?php echo e($feat); ?>

                                        </span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <div class="mt-3 pt-2.5 border-t border-border-subtle flex items-center justify-between text-[11px] font-mono">
                                <a
                                    href="<?php echo e(route('story.public.preview', ['templateKey' => $tpl->value])); ?>"
                                    target="_blank"
                                    @click.stop
                                    class="text-accent hover:underline flex items-center gap-1 font-semibold"
                                >
                                    <span>Contoh Live</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
                                </a>
                                <span class="text-neutral-400 text-[10px]" x-text="selectedTemplate === '<?php echo e($tpl->value); ?>' ? 'Terpilih ✓' : 'Klik untuk memilih'"></span>
                            </div>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <!-- LANGKAH 2: TEKS, KATEGORI MOMEN & TANGGAL -->
            <?php if(! $isWedding): ?>
                <section class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-5">
                    <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2 border-b border-border-subtle pb-3">
                        <div>
                            <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">Langkah 2</span>
                            <h2 class="font-heading text-lg font-bold text-cream">Kategori Momen, Teks Surat &amp; Tanggal</h2>
                        </div>
                        <button
                            type="button"
                            @click="toggleHint('content')"
                            class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 border border-border-subtle text-accent font-mono text-[11px] flex items-center gap-1.5 cursor-pointer transition self-start xs:self-auto"
                        >
                            <i class="fa-regular fa-circle-question"></i>
                            <span x-text="openHints.content ? 'Tutup Panduan' : 'Panduan Teks & Tanggal'"></span>
                        </button>
                    </div>

                    <div
                        x-show="openHints.content"
                        x-cloak
                        class="p-3.5 rounded-xl bg-primary/15 border border-primary/40 text-xs text-neutral-200 space-y-1.5 leading-relaxed"
                    >
                        <p><strong>1. Kategori Momen:</strong> Menentukan gaya sambutan pada surat dan cara tampilan tanggal. Kategori <em>Pasangan / Romantis</em> menyertakan mini-game &amp; kupon cinta, sedangkan kategori seperti <em>Wisuda / Kelahiran / Ulang Tahun</em> memakai ucapan &amp; tombol apresiasi yang lebih netral.</p>
                        <p><strong>2. Tanggal Momen (Opsional):</strong> Sesuaikan dengan acaranya (misal tanggal jadian, tanggal wisuda, atau tanggal lahir). Boleh dikosongkan jika tidak ingin menampilkan tanggal di surat.</p>
                    </div>

                    <!-- Category Picker -->
                    <div class="space-y-2">
                        <label class="block font-mono text-xs text-neutral-300 font-semibold">
                            Pilih Tujuan / Kategori Momen Surat
                        </label>
                        <input type="hidden" name="occasion_id" :value="selectedOccasionId ?? ''">
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                            <template x-for="occ in occasions" :key="occ.id">
                                <div
                                    @click="selectedOccasionId = occ.id"
                                    class="p-3 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between gap-1.5 select-none"
                                    :class="Number(selectedOccasionId) === Number(occ.id)
                                        ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40'
                                        : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                                >
                                    <span class="text-xl leading-none" x-text="occ.icon"></span>
                                    <div>
                                        <p class="font-heading font-bold text-xs text-cream leading-snug" x-text="occ.name"></p>
                                        <span class="font-mono text-[9px] text-neutral-400 block mt-0.5" x-text="occ.show_romantic_extras ? 'Nuansa Romantis' : 'Ucapan & Apresiasi'"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Penerima *</label>
                            <input
                                type="text"
                                name="recipient_name"
                                value="<?php echo e(old('recipient_name', $story->intake_submitted_at ? $story->recipient_name : '')); ?>"
                                required
                                placeholder="Contoh: Jessica Ng / Wisudawan / Baby Kenzo"
                                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary"
                            >
                            <span class="font-mono text-[10px] text-neutral-400 mt-1 block">Akan tampil di sampul amplop: "Surat Ini Khusus Untuk: ..."</span>
                        </div>

                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Pengirim *</label>
                            <input
                                type="text"
                                name="sender_name"
                                value="<?php echo e(old('sender_name', $story->intake_submitted_at ? $story->sender_name : '')); ?>"
                                required
                                placeholder="Contoh: Ricco / Sahabat Kuliah"
                                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary"
                            >
                            <span class="font-mono text-[10px] text-neutral-400 mt-1 block">Akan tampil sebagai pengirim di sampul &amp; bagian bawah surat</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Judul Surat / Ucapan *</label>
                            <input
                                type="text"
                                name="title"
                                value="<?php echo e(old('title', $story->intake_submitted_at ? $story->title : '')); ?>"
                                required
                                :placeholder="currentOccasion.title_placeholder || 'Contoh: Pesan Spesial Untukmu'"
                                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary"
                            >
                        </div>

                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold" x-text="currentOccasion.date_label || 'Tanggal Momen Spesial (Opsional)'"></label>
                            <div class="flex items-center gap-2">
                                <input
                                    type="date"
                                    name="event_date"
                                    x-model="eventDate"
                                    class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream focus:outline-none focus:border-primary"
                                >
                                <button
                                    type="button"
                                    x-show="eventDate"
                                    @click="eventDate = ''"
                                    class="px-3 py-2.5 rounded-xl bg-night-bg hover:bg-white/10 text-neutral-400 hover:text-cream border border-border-subtle text-xs font-mono cursor-pointer"
                                >
                                    Reset
                                </button>
                            </div>
                            <span class="font-mono text-[10px] text-accent/90 mt-1 block" x-text="datePreviewHint"></span>
                        </div>
                    </div>

                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Isi Pesan / Ucapan *</label>
                        <textarea
                            name="message"
                            rows="6"
                            required
                            placeholder="Tuliskan pesan tulus, ucapan selamat, atau doa terbaik Anda di sini..."
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-3 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary leading-relaxed"
                        ><?php echo e(old('message', $story->intake_submitted_at ? $story->message : '')); ?></textarea>
                    </div>
                </section>
            <?php else: ?>
                <!-- WEDDING INVITATION SELF-SERVICE SECTIONS -->
                <section class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-5">
                    <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2 border-b border-border-subtle pb-3">
                        <div>
                            <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">Langkah 2</span>
                            <h2 class="font-heading text-lg font-bold text-cream">Data Mempelai, Waktu &amp; Lokasi Acara</h2>
                        </div>
                        <button
                            type="button"
                            @click="toggleHint('maps')"
                            class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 border border-border-subtle text-accent font-mono text-[11px] flex items-center gap-1.5 cursor-pointer transition self-start xs:self-auto"
                        >
                            <i class="fa-regular fa-circle-question"></i>
                            <span x-text="openHints.maps ? 'Tutup Panduan' : 'Panduan Tanggal & Google Maps'"></span>
                        </button>
                    </div>

                    <div
                        x-show="openHints.maps"
                        x-cloak
                        class="p-3.5 rounded-xl bg-primary/15 border border-primary/40 text-xs text-neutral-200 space-y-1.5 leading-relaxed"
                    >
                        <p><strong>1. Tanggal Hari H:</strong> Digunakan untuk <em>Countdown Live</em> (Hari, Jam, Menit, Detik) dan tombol <em>Simpan ke Google Calendar</em> tamu.</p>
                        <p><strong>2. Cara isi link Google Maps:</strong> Cari gedung/rumah di aplikasi Google Maps → tekan <strong>Bagikan (Share)</strong> → pilih <strong>Salin Link</strong> → tempel pada kolom Link Google Maps.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Judul Undangan</label>
                            <input
                                type="text"
                                name="title"
                                value="<?php echo e(old('title', $story->intake_submitted_at ? $story->title : '')); ?>"
                                placeholder="Contoh: The Wedding of Daffa & Caca (otomatis jika kosong)"
                                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary"
                            >
                        </div>
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Tanggal &amp; Jam Hari H (Countdown) *</label>
                            <input
                                type="datetime-local"
                                name="event_date"
                                value="<?php echo e(old('event_date', $story->event_date ? $story->event_date->format('Y-m-d\TH:i') : '')); ?>"
                                required
                                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream focus:outline-none focus:border-primary"
                            >
                        </div>
                    </div>

                    <!-- Mempelai Pria & Wanita -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
                        <div class="bg-night-bg/80 border border-primary/30 rounded-2xl p-4 space-y-3">
                            <h3 class="font-heading font-bold text-sm text-accent">🤵🏻 Mempelai Pria</h3>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Lengkap &amp; Gelar *</label>
                                <input type="text" name="groom_full_name" required value="<?php echo e(old('groom_full_name', $meta['groom_full_name'] ?? '')); ?>" placeholder="Contoh: Daffa Ramadhan, S.T." class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Panggilan *</label>
                                    <input type="text" name="groom_nickname" required value="<?php echo e(old('groom_nickname', $meta['groom_nickname'] ?? '')); ?>" placeholder="Daffa" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] text-neutral-300 mb-1">Instagram</label>
                                    <input type="text" name="groom_instagram" value="<?php echo e(old('groom_instagram', $meta['groom_instagram'] ?? '')); ?>" placeholder="@daffa" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                                </div>
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Orang Tua</label>
                                <input type="text" name="groom_parents" value="<?php echo e(old('groom_parents', $meta['groom_parents'] ?? '')); ?>" placeholder="Putra dari Bpk. ... & Ibu ..." class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Foto Profil Mempelai Pria (Opsional)</label>
                                <input type="file" name="groom_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-[11px] font-mono text-neutral-300 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-primary file:text-cream cursor-pointer">
                            </div>
                        </div>

                        <div class="bg-night-bg/80 border border-primary/30 rounded-2xl p-4 space-y-3">
                            <h3 class="font-heading font-bold text-sm text-accent">👰🏻 Mempelai Wanita</h3>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Lengkap &amp; Gelar *</label>
                                <input type="text" name="bride_full_name" required value="<?php echo e(old('bride_full_name', $meta['bride_full_name'] ?? '')); ?>" placeholder="Contoh: Clarissa Putri, S.I.Kom." class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Panggilan *</label>
                                    <input type="text" name="bride_nickname" required value="<?php echo e(old('bride_nickname', $meta['bride_nickname'] ?? '')); ?>" placeholder="Caca" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                                </div>
                                <div>
                                    <label class="block font-mono text-[11px] text-neutral-300 mb-1">Instagram</label>
                                    <input type="text" name="bride_instagram" value="<?php echo e(old('bride_instagram', $meta['bride_instagram'] ?? '')); ?>" placeholder="@caca" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                                </div>
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Nama Orang Tua</label>
                                <input type="text" name="bride_parents" value="<?php echo e(old('bride_parents', $meta['bride_parents'] ?? '')); ?>" placeholder="Putri dari Bpk. ... & Ibu ..." class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block font-mono text-[11px] text-neutral-300 mb-1">Foto Profil Mempelai Wanita (Opsional)</label>
                                <input type="file" name="bride_photo" accept="image/jpeg,image/png,image/webp" class="w-full text-[11px] font-mono text-neutral-300 file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border-0 file:bg-primary file:text-cream cursor-pointer">
                            </div>
                        </div>
                    </div>

                    <!-- Akad & Resepsi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
                        <div class="bg-night-bg/80 border border-border-subtle rounded-2xl p-4 space-y-3">
                            <h3 class="font-heading font-bold text-sm text-cream">🕌 Akad Nikah / Pemberkatan</h3>
                            <input type="text" name="wedding_ceremony_time" value="<?php echo e(old('wedding_ceremony_time', $meta['ceremony_time'] ?? '')); ?>" placeholder="Waktu (misal: 08.00 - 10.00 WIB)" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="text" name="ceremony_venue_name" value="<?php echo e(old('ceremony_venue_name', $meta['ceremony_venue'] ?? '')); ?>" placeholder="Nama Tempat / Masjid" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="text" name="ceremony_venue_address" value="<?php echo e(old('ceremony_venue_address', $meta['ceremony_venue_address'] ?? '')); ?>" placeholder="Alamat Lengkap" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="url" name="ceremony_maps_url" value="<?php echo e(old('ceremony_maps_url', $meta['ceremony_maps_url'] ?? '')); ?>" placeholder="Link Google Maps (https://maps.app.goo.gl/...)" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                        </div>

                        <div class="bg-night-bg/80 border border-border-subtle rounded-2xl p-4 space-y-3">
                            <h3 class="font-heading font-bold text-sm text-cream">🎉 Resepsi Pernikahan</h3>
                            <input type="text" name="wedding_reception_time" value="<?php echo e(old('wedding_reception_time', $meta['reception_time'] ?? '')); ?>" placeholder="Waktu (misal: 11.00 - 14.00 WIB)" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="text" name="wedding_venue_name" value="<?php echo e(old('wedding_venue_name', $meta['venue_name'] ?? '')); ?>" placeholder="Nama Gedung / Ballroom" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="text" name="wedding_venue_address" value="<?php echo e(old('wedding_venue_address', $meta['venue_address'] ?? '')); ?>" placeholder="Alamat Lengkap" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                            <input type="url" name="wedding_maps_url" value="<?php echo e(old('wedding_maps_url', $meta['maps_url'] ?? '')); ?>" placeholder="Link Google Maps (https://maps.app.goo.gl/...)" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream">
                        </div>
                    </div>

                    <!-- Amplop Digital (Opsional) -->
                    <div class="bg-night-bg/80 border border-border-subtle rounded-2xl p-4 space-y-3">
                        <div>
                            <h3 class="font-heading font-bold text-sm text-cream">💳 Amplop Digital &amp; Alamat Kado (Opsional)</h3>
                            <p class="text-[11px] text-neutral-400">Tamu dapat menyalin nomor rekening dengan 1 klik. Kosongkan jika tidak diperlukan.</p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <input type="text" name="bank_1_name" value="<?php echo e(old('bank_1_name', $meta['bank_1_name'] ?? '')); ?>" placeholder="Bank 1 (misal: BCA)" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream">
                            <input type="text" name="bank_1_number" value="<?php echo e(old('bank_1_number', $meta['bank_1_number'] ?? '')); ?>" placeholder="No. Rekening 1" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream font-mono">
                            <input type="text" name="bank_1_holder" value="<?php echo e(old('bank_1_holder', $meta['bank_1_holder'] ?? '')); ?>" placeholder="Atas Nama 1" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            <input type="text" name="bank_2_name" value="<?php echo e(old('bank_2_name', $meta['bank_2_name'] ?? '')); ?>" placeholder="Bank 2 / E-Wallet" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream">
                            <input type="text" name="bank_2_number" value="<?php echo e(old('bank_2_number', $meta['bank_2_number'] ?? '')); ?>" placeholder="No. Rekening 2" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream font-mono">
                            <input type="text" name="bank_2_holder" value="<?php echo e(old('bank_2_holder', $meta['bank_2_holder'] ?? '')); ?>" placeholder="Atas Nama 2" class="bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream">
                        </div>
                        <input type="text" name="gift_delivery_address" value="<?php echo e(old('gift_delivery_address', $meta['gift_delivery_address'] ?? '')); ?>" placeholder="Alamat pengiriman kado fisik (opsional)" class="w-full bg-night-surface border border-border-subtle rounded-xl px-3 py-2 text-xs text-cream">
                    </div>

                    <!-- Sambutan -->
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Kata Sambutan Undangan</label>
                        <textarea
                            name="message"
                            rows="4"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-3 text-xs text-cream leading-relaxed focus:outline-none focus:border-primary"
                        ><?php echo e(old('message', $story->intake_submitted_at ? $story->message : 'Dengan penuh rasa syukur kepada Tuhan Yang Maha Esa, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada hari bahagia pernikahan kami.')); ?></textarea>
                    </div>
                </section>
            <?php endif; ?>

            <!-- LANGKAH 3: UPLOAD FOTO (MAKS 12 FOTO) -->
            <section class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-4">
                <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2 border-b border-border-subtle pb-3">
                    <div>
                        <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">Langkah 3</span>
                        <h2 class="font-heading text-lg font-bold text-cream">
                            <?php echo e($isWedding ? 'Galeri Foto Prewedding (Maks. 12 Foto)' : 'Foto Kenangan Polaroid (Opsional, Maks. 12 Foto)'); ?>

                        </h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-lg bg-primary/30 border border-primary/50 text-accent font-mono text-xs font-bold" x-text="totalSelectedPhotos + ' / 12 Foto'"></span>
                        <button
                            type="button"
                            @click="toggleHint('photos')"
                            class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 border border-border-subtle text-accent font-mono text-[11px] flex items-center gap-1.5 cursor-pointer transition"
                        >
                            <i class="fa-regular fa-circle-question"></i>
                            <span x-text="openHints.photos ? 'Tutup' : 'Info Foto'"></span>
                        </button>
                    </div>
                </div>

                <div
                    x-show="openHints.photos"
                    x-cloak
                    class="p-3.5 rounded-xl bg-primary/15 border border-primary/40 text-xs text-neutral-200 leading-relaxed"
                >
                    <strong>Penjelasan Galeri Foto:</strong> Anda dapat mengunggah hingga <strong>12 foto</strong> (JPG/PNG/WEBP, maks 5MB/foto). Untuk Surat Digital, foto akan tampil sebagai kartu <em>Polaroid 3D</em> yang bisa diklik dan memiliki catatan rahasia di baliknya (isi caption di bawah tiap foto). Jika tidak ada foto, bagian galeri otomatis disembunyikan agar tampilan tetap rapi.
                </div>

                <?php if($story->media && $story->media->count() > 0): ?>
                    <div class="space-y-2">
                        <p class="font-mono text-xs text-neutral-300 font-semibold">Foto yang sudah tersimpan (centang jika ingin menghapus):</p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            <?php $__currentLoopData = $story->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mediaItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="bg-night-bg p-2 rounded-xl border border-border-subtle space-y-1.5 cursor-pointer">
                                    <img src="<?php echo e($mediaItem->file_url); ?>" alt="Foto tersimpan" class="aspect-square object-cover w-full rounded-lg">
                                    <span class="flex items-center gap-1.5 text-[11px] font-mono text-rose-300">
                                        <input type="checkbox" value="<?php echo e($mediaItem->id); ?>" name="delete_photos[]" x-model="deletedPhotoIds" class="rounded border-border-muted bg-night-surface text-rose-500">
                                        <span>Hapus foto</span>
                                    </span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div>
                    <input
                        type="file"
                        name="photos[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        @change="handlePhotoSelection($event)"
                        class="w-full text-xs font-mono text-neutral-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-primary file:text-cream file:text-xs hover:file:bg-primary-dark cursor-pointer bg-night-bg p-1.5 rounded-xl border border-border-subtle"
                    >
                    <p x-show="photoLimitWarning" x-cloak class="text-xs font-mono text-rose-400 mt-1.5" x-text="photoLimitWarning"></p>
                </div>

                <div x-show="newPhotos.length > 0" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <template x-for="(item, idx) in newPhotos" :key="idx">
                        <div class="bg-night-bg p-2.5 rounded-xl border border-border-subtle text-center space-y-2">
                            <img :src="item.url" class="aspect-square object-cover w-full rounded-lg">
                            <input
                                type="text"
                                :name="`photo_captions[${idx}]`"
                                placeholder="Tulis caption foto..."
                                class="w-full bg-night-surface border border-border-subtle rounded-lg px-2 py-1 text-[11px] text-cream"
                            >
                        </div>
                    </template>
                </div>
            </section>

            <!-- LANGKAH 4: PILIH LAGU DARI PUSTAKA ATAU UPLOAD MP3 -->
            <section class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-4">
                <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2 border-b border-border-subtle pb-3">
                    <div>
                        <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">Langkah 4</span>
                        <h2 class="font-heading text-lg font-bold text-cream">Musik Latar (Pustaka Lagu / Upload MP3)</h2>
                    </div>
                    <button
                        type="button"
                        @click="toggleHint('audio')"
                        class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 border border-border-subtle text-accent font-mono text-[11px] flex items-center gap-1.5 cursor-pointer transition self-start xs:self-auto"
                    >
                        <i class="fa-regular fa-circle-question"></i>
                        <span x-text="openHints.audio ? 'Tutup' : 'Panduan Musik'"></span>
                    </button>
                </div>

                <div
                    x-show="openHints.audio"
                    x-cloak
                    class="p-3.5 rounded-xl bg-primary/15 border border-primary/40 text-xs text-neutral-200 leading-relaxed"
                >
                    <strong>Penjelasan Musik Latar:</strong> Anda bisa langsung memilih lagu dari <strong>Pustaka Musik</strong> di bawah atau mengunggah file lagu MP3/M4A milik Anda sendiri (maks 15MB). Setelah lagu dimuat, Anda dapat memakai <strong>Editor Potong Lagu</strong> untuk menentukan detik mulai (misal langsung ke bagian reff) dan tombol <strong>Tes Cut</strong>.
                </div>

                <?php if (isset($component)) { $__componentOriginalce540f88ce968f556584a812e6007d6e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce540f88ce968f556584a812e6007d6e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.audio-trimmer','data' => ['tracks' => $tracks,'allowLibraryManage' => false,'initialTrackId' => old('selected_track_id', $story->story_track_id),'initialAudioUrl' => old('audio_url', $story->audio_url),'initialAudioTitle' => old('audio_title', $story->audio_title ?? ''),'initialStartSec' => (float) old('audio_start_sec', $story->audio_start_sec ?? 0),'initialEndSec' => old('audio_end_sec', $story->audio_end_sec)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.audio-trimmer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['tracks' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tracks),'allowLibraryManage' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(false),'initialTrackId' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('selected_track_id', $story->story_track_id)),'initialAudioUrl' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('audio_url', $story->audio_url)),'initialAudioTitle' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('audio_title', $story->audio_title ?? '')),'initialStartSec' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((float) old('audio_start_sec', $story->audio_start_sec ?? 0)),'initialEndSec' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('audio_end_sec', $story->audio_end_sec))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce540f88ce968f556584a812e6007d6e)): ?>
<?php $attributes = $__attributesOriginalce540f88ce968f556584a812e6007d6e; ?>
<?php unset($__attributesOriginalce540f88ce968f556584a812e6007d6e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce540f88ce968f556584a812e6007d6e)): ?>
<?php $component = $__componentOriginalce540f88ce968f556584a812e6007d6e; ?>
<?php unset($__componentOriginalce540f88ce968f556584a812e6007d6e); ?>
<?php endif; ?>
            </section>

            <!-- SUBMIT -->
            <div class="bg-night-surface border border-border-subtle rounded-2xl p-5 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="text-xs text-neutral-300 leading-relaxed">
                    <i class="fa-solid fa-circle-info text-accent mr-1"></i>
                    Setelah dikirim, data akan masuk ke antrean validasi tim <strong>Maja Flower</strong> sebelum dipublish.
                </p>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="px-6 py-3 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold uppercase tracking-wider shadow-lg shadow-primary/30 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-50 active:scale-95 transition shrink-0"
                >
                    <i class="fa-solid" :class="submitting ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i>
                    <span x-text="submitting ? 'Mengirim Data...' : 'Kirim Data untuk Validasi Admin'">Kirim Data untuk Validasi Admin</span>
                </button>
            </div>
        </form>
    </div>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/intake/form.blade.php ENDPATH**/ ?>