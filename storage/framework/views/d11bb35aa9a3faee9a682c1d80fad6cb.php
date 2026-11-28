<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Kelola Kategori Momen Surat — Maja Flower']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Kelola Kategori Momen Surat — Maja Flower']); ?>
     <?php $__env->slot('header', null, []); ?> 
        Kategori Momen Surat Digital
     <?php $__env->endSlot(); ?>

    <?php
        $occasionPayloads = $occasions->map(function ($occ) {
            return array_merge($occ->toSnapshotArray(), [
                'is_default' => (bool) $occ->is_default,
                'stories_count' => (int) ($occ->stories_count ?? 0),
            ]);
        })->values();

        $managerConfig = [
            'occasions' => $occasionPayloads,
            'storeUrl' => route('admin.occasions.store'),
            'baseUrl' => url('/admin/occasions'),
        ];
    ?>

    <script>
        window.majaOccasionManager = function (config) {
            return {
                occasions: config.occasions || [],
                modalOpen: false,
                editingId: null,
                submitting: false,
                deletingId: null,
                formError: '',
                form: {
                    name: '',
                    icon: '🌸',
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

                openCreate() {
                    this.editingId = null;
                    this.formError = '';
                    this.form = {
                        name: '',
                        icon: '🌸',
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
                    this.modalOpen = true;
                },

                openEdit(occ) {
                    if (!occ) return;
                    this.editingId = occ.id;
                    this.formError = '';
                    this.form = {
                        name: occ.name || '',
                        icon: occ.icon || '🌸',
                        date_label: occ.date_label || '',
                        date_mode: occ.date_mode || 'date_badge',
                        date_badge_prefix: occ.date_badge_prefix || '',
                        title_placeholder: occ.title_placeholder || '',
                        envelope_subtitle: occ.envelope_subtitle || '',
                        greeting_badge: occ.greeting_badge || '',
                        greeting_subtitle: occ.greeting_subtitle || '',
                        footer_tagline: occ.footer_tagline || '',
                        show_romantic_extras: Boolean(occ.show_romantic_extras),
                        is_default: Boolean(occ.is_default),
                    };
                    this.modalOpen = true;
                },

                csrfToken() {
                    const meta = document.querySelector('meta[name="csrf-token"]');
                    return meta ? meta.content : '';
                },

                async saveForm() {
                    if (!this.form.name.trim()) {
                        this.formError = 'Nama kategori wajib diisi.';
                        return;
                    }
                    this.submitting = true;
                    this.formError = '';

                    const url = this.editingId ? (config.baseUrl + '/' + this.editingId) : config.storeUrl;
                    const method = this.editingId ? 'PUT' : 'POST';

                    try {
                        const res = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                            body: JSON.stringify(this.form),
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.formError = data.message || 'Gagal menyimpan kategori.';
                            return;
                        }
                        window.location.reload();
                    } catch (e) {
                        this.formError = 'Gangguan koneksi saat menyimpan.';
                    } finally {
                        this.submitting = false;
                    }
                },

                async deleteOccasion(occ) {
                    if (!occ || !confirm('Hapus kategori "' + occ.name + '"?\n\nSurat yang sudah dibuat sebelumnya tetap aman.')) {
                        return;
                    }
                    this.deletingId = occ.id;
                    try {
                        const res = await fetch(config.baseUrl + '/' + occ.id, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrfToken(),
                            },
                        });
                        if (!res.ok) {
                            alert('Gagal menghapus kategori.');
                            return;
                        }
                        window.location.reload();
                    } catch (e) {
                        alert('Gangguan koneksi saat menghapus kategori.');
                    } finally {
                        this.deletingId = null;
                    }
                }
            };
        };
    </script>

    <div
        x-data="majaOccasionManager(<?php echo \Illuminate\Support\Js::from($managerConfig)->toHtml() ?>)"
        class="space-y-6 max-w-5xl mx-auto"
    >
        <!-- Header Banner -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-border-subtle">
            <div>
                <a href="<?php echo e(route('admin.digital-stories.index')); ?>" class="text-xs font-mono text-neutral-400 hover:text-cream flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Kembali ke Pipeline CMS</span>
                </a>
                <h1 class="font-heading text-xl sm:text-2xl font-bold text-cream mt-1">
                    Kategori Momen Surat Digital
                </h1>
                <p class="text-xs text-neutral-400 mt-0.5">
                    Tambah, ubah, atau hapus kategori acara (Wisuda, Kelahiran, Ulang Tahun, Anniversary, dll.) untuk menyesuaikan input tanggal dan tampilan surat.
                </p>
            </div>

            <button
                type="button"
                @click="openCreate()"
                class="px-4 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold shadow-lg shadow-primary/30 flex items-center justify-center gap-2 cursor-pointer transition shrink-0"
            >
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Kategori Baru</span>
            </button>
        </div>

        <!-- Occasion Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $occasions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $occ): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-night-surface border border-border-subtle rounded-2xl p-5 flex flex-col justify-between gap-4 shadow-lg">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-night-bg border border-border-subtle flex items-center justify-center text-2xl shrink-0">
                                    <?php echo e($occ->icon); ?>

                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h3 class="font-heading font-bold text-base text-cream"><?php echo e($occ->name); ?></h3>
                                        <?php if($occ->is_default): ?>
                                            <span class="px-2 py-0.5 rounded-md bg-primary/30 border border-primary/50 text-accent font-mono text-[10px] font-bold">
                                                Default
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="font-mono text-[11px] text-neutral-400 mt-0.5">
                                        <?php echo e($occ->date_mode?->label() ?? 'Badge Tanggal'); ?> • <?php echo e($occ->stories_count); ?> surat
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 shrink-0">
                                <button
                                    type="button"
                                    @click="openEdit(occasions[<?php echo e($loop->index); ?>])"
                                    class="px-2.5 py-1.5 rounded-lg bg-night-bg hover:bg-white/10 text-neutral-300 border border-border-subtle text-xs font-mono cursor-pointer transition"
                                    title="Edit kategori"
                                >
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button
                                    type="button"
                                    @click="deleteOccasion(occasions[<?php echo e($loop->index); ?>])"
                                    :disabled="deletingId === <?php echo e($occ->id); ?>"
                                    class="px-2.5 py-1.5 rounded-lg bg-night-bg hover:bg-rose-950 text-neutral-400 hover:text-rose-300 border border-border-subtle text-xs font-mono cursor-pointer transition disabled:opacity-50"
                                    title="Hapus kategori"
                                >
                                    <i class="fa-solid" :class="deletingId === <?php echo e($occ->id); ?> ? 'fa-spinner fa-spin' : 'fa-trash'"></i>
                                </button>
                            </div>
                        </div>

                        <div class="bg-night-bg rounded-xl p-3 border border-border-subtle space-y-1.5 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] text-neutral-400">Label Tanggal:</span>
                                <span class="text-cream font-medium text-right"><?php echo e($occ->date_label); ?></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] text-neutral-400">Badge Sambutan:</span>
                                <span class="text-accent font-medium text-right"><?php echo e($occ->greeting_badge ?: '-'); ?></span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] text-neutral-400">Fitur Surat:</span>
                                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-night-surface border border-border-subtle <?php echo e($occ->show_romantic_extras ? 'text-rose-300' : 'text-secondary'); ?>">
                                    <?php echo e($occ->show_romantic_extras ? 'Mini-Game & Kupon Cinta' : 'Netral / Apresiasi'); ?>

                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="md:col-span-2 bg-night-surface border border-border-subtle rounded-2xl p-8 text-center space-y-3">
                    <p class="text-sm text-neutral-300 font-medium">Belum ada kategori momen surat.</p>
                    <button
                        type="button"
                        @click="openCreate()"
                        class="px-4 py-2 rounded-xl bg-primary text-cream font-mono text-xs font-bold cursor-pointer"
                    >
                        + Buat Kategori Pertama
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal Create / Edit -->
        <div
            x-show="modalOpen"
            x-cloak
            @keydown.escape.window="modalOpen = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm"
        >
            <div
                @click.away="modalOpen = false"
                class="w-full max-w-lg bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto"
            >
                <div class="flex items-center justify-between border-b border-border-subtle pb-3">
                    <h3 class="font-heading text-lg font-bold text-cream" x-text="editingId ? 'Edit Kategori Momen' : 'Tambah Kategori Momen'"></h3>
                    <button
                        type="button"
                        @click="modalOpen = false"
                        class="w-8 h-8 rounded-lg bg-night-bg text-neutral-400 hover:text-cream border border-border-subtle flex items-center justify-center cursor-pointer"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div x-show="formError" class="p-3 rounded-xl bg-rose-950/70 border border-rose-700/60 text-rose-200 text-xs font-mono" x-text="formError"></div>

                <div class="space-y-3.5">
                    <div class="grid grid-cols-4 gap-3">
                        <div class="col-span-3">
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Nama Kategori *</label>
                            <input type="text" x-model="form.name" placeholder="Contoh: Wisuda / Hari Ibu" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                        <div class="col-span-1">
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Ikon</label>
                            <input type="text" x-model="form.icon" maxlength="10" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3 py-2 text-sm text-center text-cream focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5">
                        <template x-for="em in emojiPresets" :key="em">
                            <button type="button" @click="form.icon = em" class="w-7 h-7 rounded-lg bg-night-bg border border-border-subtle text-sm flex items-center justify-center cursor-pointer" :class="form.icon === em ? 'border-primary ring-1 ring-primary' : ''" x-text="em"></button>
                        </template>
                    </div>

                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Mode Tampilan Tanggal *</label>
                        <select x-model="form.date_mode" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary cursor-pointer">
                            <?php $__currentLoopData = $dateModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($mode->value); ?>"><?php echo e($mode->label()); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Label Input Tanggal</label>
                            <input type="text" x-model="form.date_label" placeholder="Tanggal Wisuda (Opsional)" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Awalan Badge Tanggal</label>
                            <input type="text" x-model="form.date_badge_prefix" placeholder="🎓 Momen Wisuda" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Badge Sambutan Surat</label>
                            <input type="text" x-model="form.greeting_badge" placeholder="🎓 Happy Graduation!" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Placeholder Judul</label>
                            <input type="text" x-model="form.title_placeholder" placeholder="Contoh: Selamat Wisuda!" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Subjudul Pembuka di Surat</label>
                        <input type="text" x-model="form.greeting_subtitle" placeholder="Bangga atas pencapaianmu..." class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Subjudul Amplop Depan</label>
                            <input type="text" x-model="form.envelope_subtitle" placeholder="Ada ucapan spesial buat kamu..." class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Tagline Footer</label>
                            <input type="text" x-model="form.footer_tagline" placeholder="With Warmest Wishes" class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-night-bg border border-border-subtle cursor-pointer">
                        <input type="checkbox" x-model="form.show_romantic_extras" class="rounded border-border-muted bg-night-surface text-primary">
                        <span class="text-xs text-neutral-300">Aktifkan Mini-Game &amp; 3 Kupon Cinta Romantis (khusus pasangan)</span>
                    </label>

                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-night-bg border border-border-subtle cursor-pointer">
                        <input type="checkbox" x-model="form.is_default" class="rounded border-border-muted bg-night-surface text-primary">
                        <span class="text-xs text-neutral-300">Jadikan kategori default saat membuat surat baru</span>
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-border-subtle">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-xl bg-night-bg text-neutral-300 border border-border-subtle font-mono text-xs cursor-pointer">Batal</button>
                    <button type="button" @click="saveForm()" :disabled="submitting" class="px-5 py-2 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold flex items-center gap-2 cursor-pointer disabled:opacity-50">
                        <i class="fa-solid" :class="submitting ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                        <span x-text="submitting ? 'Menyimpan...' : 'Simpan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/admin/occasions.blade.php ENDPATH**/ ?>