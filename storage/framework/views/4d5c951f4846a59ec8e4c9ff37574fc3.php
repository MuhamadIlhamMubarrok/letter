<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'occasions',
    'dateModes',
    'initialOccasionId' => null,
    'initialEventDate' => '',
    'initialTitle' => '',
    'initialRecipientName' => '',
    'initialSenderName' => '',
    'initialMessage' => '',
    'fallbackOccasion' => null,
    'stepLabel' => 'Langkah 5',
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'occasions',
    'dateModes',
    'initialOccasionId' => null,
    'initialEventDate' => '',
    'initialTitle' => '',
    'initialRecipientName' => '',
    'initialSenderName' => '',
    'initialMessage' => '',
    'fallbackOccasion' => null,
    'stepLabel' => 'Langkah 5',
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $occasionItems = $occasions->map->toSnapshotArray()->values();
    $defaultId = $occasions->firstWhere('is_default', true)?->id ?? $occasions->first()?->id;
    $resolvedInitialId = $initialOccasionId !== null && $initialOccasionId !== ''
        ? (int) $initialOccasionId
        : ($fallbackOccasion === null ? $defaultId : null);

    $selectorConfig = [
        'occasions' => $occasionItems,
        'selectedOccasionId' => $resolvedInitialId,
        'fallbackOccasion' => $fallbackOccasion,
        'eventDate' => $initialEventDate ?? '',
        'storeUrl' => route('admin.occasions.store'),
        'destroyBaseUrl' => url('/admin/occasions'),
    ];
?>

<?php if (! $__env->hasRenderedOnce('3aa77cb0-2f1b-4751-811d-6a1880cf974a')): $__env->markAsRenderedOnce('3aa77cb0-2f1b-4751-811d-6a1880cf974a'); ?>
<script>
    window.majaOccasionSelector = function (config) {
        return {
            occasions: config.occasions || [],
            selectedOccasionId: config.selectedOccasionId ?? null,
            fallbackOccasion: config.fallbackOccasion || null,
            eventDate: config.eventDate || '',

            addModalOpen: false,
            savingOccasion: false,
            deletingId: null,
            occasionError: '',
            newOccasion: {
                name: '',
                icon: '💐',
                date_label: '',
                date_mode: 'date_badge',
                date_badge_prefix: '',
                title_placeholder: '',
                envelope_subtitle: '',
                greeting_badge: '',
                greeting_subtitle: '',
                footer_tagline: '',
                show_romantic_extras: false,
                is_default: false,
            },
            emojiPresets: ['💕', '🎓', '🍼', '🎂', '🌸', '💐', '💍', '🎉', '🏆', '🙏'],

            get currentOccasion() {
                const found = this.occasions.find(o => Number(o.id) === Number(this.selectedOccasionId));
                if (found) return found;
                if (this.fallbackOccasion) return this.fallbackOccasion;
                return {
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

            get dateModePreviewHint() {
                const mode = this.currentOccasion.date_mode;
                if (mode === 'none') {
                    return 'Tanggal hanya tersimpan untuk arsip order CMS (tidak tampil di halaman surat).';
                }
                if (!this.eventDate) {
                    return 'Opsional — kosongkan jika tidak perlu menampilkan tanggal di halaman surat.';
                }
                if (mode === 'count_up') {
                    return 'Di surat tampil sebagai penghitung hari bersama (misal: Sudah 365 Hari Bersama).';
                }
                if (mode === 'count_down') {
                    return 'Di surat tampil sebagai hitung mundur live (Hari : Jam : Menit : Detik) menuju ' + this.eventDate + '.';
                }
                if (mode === 'birth_age') {
                    return 'Di surat tampil sebagai tanggal kelahiran beserta usia hari/bulan.';
                }
                return 'Di surat tampil sebagai badge tanggal: ' + (this.currentOccasion.date_badge_prefix || '📅 Momen Spesial') + ' • ' + this.eventDate;
            },

            openAddModal() {
                this.occasionError = '';
                this.newOccasion = {
                    name: '',
                    icon: '💐',
                    date_label: '',
                    date_mode: 'date_badge',
                    date_badge_prefix: '',
                    title_placeholder: '',
                    envelope_subtitle: '',
                    greeting_badge: '',
                    greeting_subtitle: '',
                    footer_tagline: '',
                    show_romantic_extras: false,
                    is_default: false,
                };
                this.addModalOpen = true;
            },

            autoFillDefaults() {
                const name = this.newOccasion.name.trim();
                if (!name) return;
                if (!this.newOccasion.date_label) {
                    this.newOccasion.date_label = 'Tanggal ' + name + ' (Opsional)';
                }
                if (!this.newOccasion.date_badge_prefix) {
                    this.newOccasion.date_badge_prefix = (this.newOccasion.icon || '🌸') + ' Momen ' + name;
                }
                if (!this.newOccasion.greeting_badge) {
                    this.newOccasion.greeting_badge = (this.newOccasion.icon || '✨') + ' Selamat ' + name + '!';
                }
            },

            csrfToken() {
                const meta = document.querySelector('meta[name="csrf-token"]');
                return meta ? meta.content : '';
            },

            async saveNewOccasion() {
                if (!this.newOccasion.name.trim()) {
                    this.occasionError = 'Nama kategori wajib diisi.';
                    return;
                }
                this.autoFillDefaults();
                this.savingOccasion = true;
                this.occasionError = '';

                try {
                    const res = await fetch(config.storeUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken(),
                        },
                        body: JSON.stringify(this.newOccasion),
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.occasionError = data.message || 'Gagal menambahkan kategori.';
                        return;
                    }
                    this.occasions.push(data.occasion);
                    this.selectedOccasionId = data.occasion.id;
                    this.addModalOpen = false;
                    if (typeof showToast === 'function') {
                        showToast(data.message);
                    }
                } catch (e) {
                    this.occasionError = 'Terjadi gangguan jaringan saat menyimpan kategori.';
                } finally {
                    this.savingOccasion = false;
                }
            },

            async deleteOccasion(occ) {
                if (!confirm('Hapus kategori "' + occ.name + '"?\n\nSurat yang sudah dibuat sebelumnya tetap aman.')) {
                    return;
                }
                this.deletingId = occ.id;
                try {
                    const res = await fetch(config.destroyBaseUrl + '/' + occ.id, {
                        method: 'DELETE',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': this.csrfToken(),
                        },
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        alert(data.message || 'Gagal menghapus kategori.');
                        return;
                    }
                    this.occasions = this.occasions.filter(o => Number(o.id) !== Number(occ.id));
                    if (Number(this.selectedOccasionId) === Number(occ.id)) {
                        this.selectedOccasionId = this.occasions.length > 0 ? this.occasions[0].id : null;
                    }
                    if (typeof showToast === 'function') {
                        showToast(data.message);
                    }
                } catch (e) {
                    alert('Terjadi gangguan jaringan saat menghapus kategori.');
                } finally {
                    this.deletingId = null;
                }
            }
        };
    };
</script>
<?php endif; ?>

<div
    x-show="storyType === 'love_letter'"
    x-data="majaOccasionSelector(<?php echo \Illuminate\Support\Js::from($selectorConfig)->toHtml() ?>)"
    class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-5"
>
    <!-- Header -->
    <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-3 border-b border-border-subtle pb-3">
        <div>
            <?php if($stepLabel): ?>
                <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block"><?php echo e($stepLabel); ?></span>
            <?php endif; ?>
            <h2 class="font-heading text-lg font-bold text-cream">Konten Surat Digital &amp; Kategori Momen</h2>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <button
                type="button"
                @click="openAddModal()"
                class="px-3 py-1.5 rounded-xl bg-primary/30 hover:bg-primary/50 text-accent border border-primary/50 font-mono text-[11px] font-bold transition flex items-center gap-1.5 cursor-pointer"
            >
                <i class="fa-solid fa-plus text-[10px]"></i>
                <span>Tambah Kategori</span>
            </button>
            <a
                href="<?php echo e(route('admin.occasions.index')); ?>"
                target="_blank"
                class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-white/10 text-neutral-300 border border-border-subtle font-mono text-[11px] transition flex items-center gap-1.5"
                title="Buka halaman kelola kategori lengkap"
            >
                <i class="fa-solid fa-sliders text-[10px]"></i>
                <span>Kelola</span>
            </a>
        </div>
    </div>

    <!-- Occasion Category Selector -->
    <div class="space-y-2.5">
        <div class="flex items-center justify-between">
            <label class="block font-mono text-xs text-neutral-300 font-semibold">
                Pilih Kategori Momen / Tujuan Ucapan
            </label>
            <span class="font-mono text-[10px] text-neutral-400">
                Menyesuaikan label tanggal &amp; nuansa halaman surat
            </span>
        </div>

        <input
            type="hidden"
            name="occasion_id"
            :value="selectedOccasionId ?? ''"
            :disabled="storyType !== 'love_letter'"
        >

        <div x-show="occasions.length > 0" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
            <template x-for="occ in occasions" :key="occ.id">
                <div
                    @click="selectedOccasionId = occ.id"
                    class="group relative p-3 rounded-xl border-2 cursor-pointer transition-all duration-200 flex flex-col justify-between gap-2 select-none"
                    :class="Number(selectedOccasionId) === Number(occ.id)
                        ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40'
                        : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                >
                    <div class="flex items-start justify-between gap-1">
                        <span class="text-xl leading-none" x-text="occ.icon"></span>
                        <button
                            type="button"
                            @click.stop="deleteOccasion(occ)"
                            :disabled="deletingId === occ.id"
                            title="Hapus kategori ini"
                            class="w-5 h-5 rounded-md bg-night-surface/90 hover:bg-rose-950 text-neutral-400 hover:text-rose-300 border border-border-subtle flex items-center justify-center text-[10px] opacity-80 sm:opacity-0 sm:group-hover:opacity-100 transition cursor-pointer disabled:opacity-50"
                        >
                            <i class="fa-solid" :class="deletingId === occ.id ? 'fa-spinner fa-spin' : 'fa-xmark'"></i>
                        </button>
                    </div>
                    <div>
                        <p class="font-heading font-bold text-xs text-cream leading-snug line-clamp-2" x-text="occ.name"></p>
                        <span
                            class="font-mono text-[9px] mt-1 inline-block px-1.5 py-0.5 rounded bg-night-surface text-neutral-400 border border-border-subtle"
                            x-text="occ.show_romantic_extras ? 'Romantis + Kupon' : 'Ucapan / Momen'"
                        ></span>
                    </div>
                </div>
            </template>
        </div>

        <div
            x-show="occasions.length === 0"
            class="p-4 rounded-xl bg-night-bg border border-border-subtle text-center text-xs text-neutral-400 font-mono"
        >
            Belum ada kategori momen. Klik <strong>+ Tambah Kategori</strong> di atas untuk membuat kategori baru.
        </div>

        <?php if($fallbackOccasion && ! $initialOccasionId): ?>
            <p class="text-[11px] font-mono text-amber-300/90 flex items-center gap-1.5">
                <i class="fa-solid fa-circle-info"></i>
                <span>Surat ini masih memakai snapshot kategori "<?php echo e($fallbackOccasion['name'] ?? 'Bawaan'); ?>". Pilih salah satu kategori di atas jika ingin mengganti.</span>
            </p>
        <?php endif; ?>
    </div>

    <!-- Recipient & Sender -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-border-subtle">
        <div>
            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Penerima *</label>
            <input
                type="text"
                name="recipient_name"
                value="<?php echo e($initialRecipientName); ?>"
                placeholder="Contoh: Dinda Permata / Wisudawan / Baby Kenzo"
                :required="storyType === 'love_letter'"
                :disabled="storyType !== 'love_letter'"
                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary transition"
            >
        </div>

        <div>
            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Pemesan / Pengirim *</label>
            <input
                type="text"
                name="sender_name"
                value="<?php echo e($initialSenderName); ?>"
                placeholder="Contoh: Rian Pratama / Sahabat Kuliah"
                :required="storyType === 'love_letter'"
                :disabled="storyType !== 'love_letter'"
                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary transition"
            >
        </div>
    </div>

    <!-- Title & Event Date -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Judul Surat / Ucapan *</label>
            <input
                type="text"
                name="title"
                value="<?php echo e($initialTitle); ?>"
                :placeholder="currentOccasion.title_placeholder || 'Contoh: Pesan Spesial Untukmu'"
                :required="storyType === 'love_letter'"
                :disabled="storyType !== 'love_letter'"
                class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary transition"
            >
        </div>

        <div>
            <label
                class="block font-mono text-xs text-neutral-300 mb-1 font-semibold"
                x-text="currentOccasion.date_label || 'Tanggal Momen Spesial (Opsional)'"
            >Tanggal Momen Spesial (Opsional)</label>
            <div class="flex items-center gap-2">
                <input
                    type="date"
                    name="event_date"
                    x-model="eventDate"
                    :disabled="storyType !== 'love_letter'"
                    class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-2.5 text-xs text-cream focus:outline-none focus:border-primary transition"
                >
                <button
                    type="button"
                    x-show="eventDate"
                    @click="eventDate = ''"
                    title="Kosongkan tanggal"
                    class="px-3 py-2.5 rounded-xl bg-night-bg hover:bg-white/10 text-neutral-400 hover:text-cream border border-border-subtle text-xs font-mono shrink-0 cursor-pointer transition"
                >
                    Reset
                </button>
            </div>
            <span class="font-mono text-[10px] text-neutral-400 mt-1 block" x-text="dateModePreviewHint"></span>
        </div>
    </div>

    <!-- Message Body -->
    <div>
        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Isi Pesan / Ucapan *</label>
        <textarea
            name="message"
            rows="6"
            placeholder="Tuliskan ucapan selamat, doa terbaik, atau pesan tulus Anda..."
            :required="storyType === 'love_letter'"
            :disabled="storyType !== 'love_letter'"
            class="w-full bg-night-bg border border-border-subtle rounded-xl px-4 py-3 text-xs text-cream placeholder-neutral-500 focus:outline-none focus:border-primary leading-relaxed transition"
        ><?php echo e($initialMessage); ?></textarea>
    </div>

    <!-- INLINE MODAL: TAMBAH KATEGORI MOMEN BARU -->
    <div
        x-show="addModalOpen"
        x-cloak
        @keydown.escape.window="addModalOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
    >
        <div
            @click.away="addModalOpen = false"
            class="w-full max-w-lg bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto"
        >
            <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                <div>
                    <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold block">Kategori Surat Digital</span>
                    <h3 class="font-heading text-lg font-bold text-cream">Tambah Kategori Momen Baru</h3>
                </div>
                <button
                    type="button"
                    @click="addModalOpen = false"
                    class="w-8 h-8 rounded-lg bg-night-bg text-neutral-400 hover:text-cream border border-border-subtle flex items-center justify-center cursor-pointer"
                >
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div x-show="occasionError" class="p-3 rounded-xl bg-rose-950/70 border border-rose-700/60 text-rose-200 text-xs font-mono" x-text="occasionError"></div>

            <div class="space-y-3.5">
                <div class="grid grid-cols-4 gap-3">
                    <div class="col-span-3">
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Kategori *</label>
                        <input
                            type="text"
                            x-model="newOccasion.name"
                            @blur="autoFillDefaults()"
                            placeholder="Contoh: Hari Ibu / Lamaran / Promosi"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                    <div class="col-span-1">
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Ikon</label>
                        <input
                            type="text"
                            x-model="newOccasion.icon"
                            maxlength="10"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3 py-2 text-sm text-center text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="font-mono text-[10px] text-neutral-400 mr-1">Pilih cepat:</span>
                    <template x-for="em in emojiPresets" :key="em">
                        <button
                            type="button"
                            @click="newOccasion.icon = em"
                            class="w-7 h-7 rounded-lg bg-night-bg hover:bg-primary/30 border border-border-subtle text-sm flex items-center justify-center cursor-pointer transition"
                            :class="newOccasion.icon === em ? 'border-primary ring-1 ring-primary' : ''"
                            x-text="em"
                        ></button>
                    </template>
                </div>

                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Mode Tampilan Tanggal di Surat *</label>
                    <select
                        x-model="newOccasion.date_mode"
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary cursor-pointer"
                    >
                        <?php $__currentLoopData = $dateModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($mode->value); ?>"><?php echo e($mode->label()); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Label Input Tanggal</label>
                        <input
                            type="text"
                            x-model="newOccasion.date_label"
                            placeholder="Contoh: Tanggal Hari Ibu (Opsional)"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Awalan Badge Tanggal</label>
                        <input
                            type="text"
                            x-model="newOccasion.date_badge_prefix"
                            placeholder="Contoh: 💐 Momen Hari Ibu"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Badge Sambutan di Surat</label>
                        <input
                            type="text"
                            x-model="newOccasion.greeting_badge"
                            placeholder="Contoh: 💐 Selamat Hari Ibu! 💐"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Contoh Placeholder Judul</label>
                        <input
                            type="text"
                            x-model="newOccasion.title_placeholder"
                            placeholder="Contoh: Terima Kasih Bunda Tercinta"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Subjudul Pembuka di Surat</label>
                    <input
                        type="text"
                        x-model="newOccasion.greeting_subtitle"
                        placeholder="Contoh: Ditulis dengan penuh kasih dan rasa hormat"
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Subjudul Amplop Depan</label>
                        <input
                            type="text"
                            x-model="newOccasion.envelope_subtitle"
                            placeholder="Contoh: Ada ucapan spesial buat kamu..."
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Tagline Footer</label>
                        <input
                            type="text"
                            x-model="newOccasion.footer_tagline"
                            placeholder="Contoh: With Warmest Wishes"
                            class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                        >
                    </div>
                </div>

                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-night-bg border border-border-subtle cursor-pointer">
                    <input
                        type="checkbox"
                        x-model="newOccasion.show_romantic_extras"
                        class="mt-0.5 rounded border-border-muted bg-night-surface text-primary focus:ring-primary"
                    >
                    <span class="text-xs text-neutral-300 leading-relaxed">
                        <strong class="text-cream block">Aktifkan Mini-Game &amp; Kupon Cinta Romantis</strong>
                        Centang hanya jika kategori ini khusus untuk pasangan (menampilkan game "Sayang gak?" &amp; 3 Kupon Cinta). Jika tidak dicentang, akan tampil tombol Apresiasi / Doa Baik yang netral.
                    </span>
                </label>

                <label class="flex items-center gap-2.5 p-3 rounded-xl bg-night-bg border border-border-subtle cursor-pointer">
                    <input
                        type="checkbox"
                        x-model="newOccasion.is_default"
                        class="rounded border-border-muted bg-night-surface text-primary focus:ring-primary"
                    >
                    <span class="text-xs text-neutral-300">
                        Jadikan kategori default saat membuat surat baru
                    </span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-border-subtle">
                <button
                    type="button"
                    @click="addModalOpen = false"
                    class="px-4 py-2 rounded-xl bg-night-bg hover:bg-white/10 text-neutral-300 border border-border-subtle font-mono text-xs font-semibold cursor-pointer transition"
                >
                    Batal
                </button>
                <button
                    type="button"
                    @click="saveNewOccasion()"
                    :disabled="savingOccasion"
                    class="px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold shadow-lg shadow-primary/30 flex items-center gap-2 cursor-pointer disabled:opacity-50 transition"
                >
                    <i class="fa-solid" :class="savingOccasion ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                    <span x-text="savingOccasion ? 'Menyimpan...' : 'Simpan Kategori'"></span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/components/story/occasion-selector.blade.php ENDPATH**/ ?>