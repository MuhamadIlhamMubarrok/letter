<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Pustaka Musik Reusable — Maja Flower']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pustaka Musik Reusable — Maja Flower']); ?>
     <?php $__env->slot('header', null, []); ?> 
        Pustaka Musik Reusable
     <?php $__env->endSlot(); ?>

    <div x-data="{ submitting: false }" class="space-y-6 max-w-5xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-border-subtle">
            <div>
                <a href="<?php echo e(route('admin.digital-stories.index')); ?>" class="text-xs font-mono text-neutral-400 hover:text-cream flex items-center gap-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Kembali ke Pipeline CMS</span>
                </a>
                <h1 class="font-heading text-xl sm:text-2xl font-bold text-cream mt-1">
                    Pustaka Musik Reusable
                </h1>
                <p class="text-xs text-neutral-400 mt-0.5">
                    Unggah lagu 1 kali untuk dipakai berulang kali pada berbagai pesanan surat &amp; undangan digital.
                </p>
            </div>
        </div>

        <!-- Upload Form -->
        <form
            action="<?php echo e(route('admin.tracks.store')); ?>"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitting = true"
            class="bg-night-surface border border-border-subtle rounded-2xl p-5 sm:p-6 shadow-xl space-y-4"
        >
            <?php echo csrf_field(); ?>
            <h2 class="font-heading text-base font-bold text-cream border-b border-border-subtle pb-3">
                Tambah Lagu ke Pustaka
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Judul Lagu *</label>
                    <input
                        type="text"
                        name="title"
                        value="<?php echo e(old('title')); ?>"
                        required
                        placeholder="Contoh: Perfect / Canon in D"
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                    >
                </div>
                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Penyanyi / Artis</label>
                    <input
                        type="text"
                        name="artist"
                        value="<?php echo e(old('artist')); ?>"
                        placeholder="Contoh: Ed Sheeran"
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary"
                    >
                </div>
                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Kategori Suasana</label>
                    <select
                        name="category"
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2 text-xs text-cream focus:outline-none focus:border-primary cursor-pointer"
                    >
                        <option value="romantis">Romantis / Pasangan</option>
                        <option value="wisuda">Wisuda / Perayaan</option>
                        <option value="kelahiran">Kelahiran / Lembut</option>
                        <option value="wedding">Wedding / Klasik</option>
                        <option value="umum">Umum</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Unggah File Audio (MP3/WAV/M4A, maks 15MB)</label>
                    <input
                        type="file"
                        name="audio_file"
                        accept="audio/mp3,audio/wav,audio/ogg,audio/m4a,audio/*"
                        class="w-full text-xs font-mono text-neutral-300 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:bg-primary file:text-cream file:text-xs hover:file:bg-primary-dark cursor-pointer bg-night-bg p-1.5 rounded-xl border border-border-subtle"
                    >
                </div>
                <div>
                    <label class="block font-mono text-xs text-neutral-300 mb-1 font-semibold">Atau URL Audio Eksternal</label>
                    <input
                        type="url"
                        name="audio_url"
                        value="<?php echo e(old('audio_url')); ?>"
                        placeholder="https://..."
                        class="w-full bg-night-bg border border-border-subtle rounded-xl px-3.5 py-2.5 text-xs text-cream focus:outline-none focus:border-primary"
                    >
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button
                    type="submit"
                    :disabled="submitting"
                    class="px-5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold shadow-lg shadow-primary/30 flex items-center gap-2 cursor-pointer disabled:opacity-50 transition"
                >
                    <i class="fa-solid" :class="submitting ? 'fa-spinner fa-spin' : 'fa-plus'"></i>
                    <span x-text="submitting ? 'Menyimpan...' : 'Simpan ke Pustaka'"></span>
                </button>
            </div>
        </form>

        <!-- Track List -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $tracks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $track): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-night-surface border border-border-subtle rounded-2xl p-4 sm:p-5 space-y-3 shadow-lg">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <span class="px-2 py-0.5 rounded-md bg-primary/30 border border-primary/40 text-accent font-mono text-[10px] font-bold uppercase">
                                <?php echo e($track->category); ?>

                            </span>
                            <h3 class="font-heading font-bold text-base text-cream truncate mt-1.5"><?php echo e($track->title); ?></h3>
                            <p class="font-mono text-[11px] text-neutral-400">
                                <?php echo e($track->artist ?: 'Maja Library'); ?> • Dipakai <?php echo e($track->stories_count); ?> pesanan
                            </p>
                        </div>

                        <form
                            action="<?php echo e(route('admin.tracks.destroy', $track)); ?>"
                            method="POST"
                            onsubmit="return confirm('Hapus lagu ini dari Pustaka Musik? Pesanan yang sudah terbit tetap aman.')"
                        >
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button
                                type="submit"
                                class="px-2.5 py-1.5 rounded-lg bg-night-bg hover:bg-rose-950 text-neutral-400 hover:text-rose-300 border border-border-subtle text-xs cursor-pointer transition"
                                title="Hapus dari pustaka"
                            >
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>

                    <audio controls preload="none" src="<?php echo e($track->audio_url); ?>" class="w-full h-9"></audio>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="md:col-span-2 bg-night-surface border border-border-subtle rounded-2xl p-8 text-center text-xs font-mono text-neutral-400">
                    Belum ada lagu di pustaka musik.
                </div>
            <?php endif; ?>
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
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/admin/tracks.blade.php ENDPATH**/ ?>