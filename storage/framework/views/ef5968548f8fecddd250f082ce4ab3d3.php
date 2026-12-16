<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Antrian Request Surat Online (ERP) — Maja Flower']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Antrian Request Surat Online (ERP) — Maja Flower']); ?>
     <?php $__env->slot('header', null, []); ?> 
        Antrian Request Surat Online dari BucketFlow ERP
     <?php $__env->endSlot(); ?>

    <div class="space-y-6">
        <!-- Header & Summary Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-night-surface border border-border-subtle rounded-2xl p-5 shadow-xl">
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-primary/30 text-accent border border-primary/50 uppercase">
                        Cross-DB Read-Only Sync
                    </span>
                    <?php if($erpAvailable): ?>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-brand-emerald/20 text-brand-emerald border border-brand-emerald/40 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-emerald animate-pulse"></span>
                            <span>Terhubung ke BucketFlow ERP</span>
                        </span>
                    <?php else: ?>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-brand-danger/20 text-brand-danger border border-brand-danger/40">
                            Koneksi ERP Terputus
                        </span>
                    <?php endif; ?>
                </div>
                <h1 class="font-heading text-xl sm:text-2xl font-bold text-cream">
                    Antrian Pembuatan Surat &amp; Undangan Online
                </h1>
                <p class="text-xs text-neutral-400">
                    Pesanan Custom Buket + Surat Online atau Surat Online Saja yang diinput di BucketFlow ERP otomatis tampil di sini berdasarkan <span class="font-mono text-accent">tracking_code</span>.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-night-bg border border-border-subtle text-center">
                    <span class="block font-mono text-[10px] uppercase text-neutral-400">Menunggu Diproses</span>
                    <span class="font-mono text-2xl font-extrabold text-cream"><?php echo e($pendingCount); ?></span>
                </div>
                <a
                    href="<?php echo e(route('admin.erp-requests.index')); ?>"
                    class="touch-target px-3.5 py-2.5 rounded-xl bg-night-bg hover:bg-white/10 text-cream border border-border-subtle text-xs font-mono font-semibold transition flex items-center gap-1.5"
                >
                    <i class="fa-solid fa-rotate text-accent"></i>
                    <span>Refresh</span>
                </a>
            </div>
        </div>

        <?php if(session('error')): ?>
            <div class="p-4 rounded-2xl bg-brand-danger/15 border border-brand-danger/40 text-cream text-xs flex items-start gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-brand-danger mt-0.5"></i>
                <span><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?>

        <?php if(!$erpAvailable && $erpError): ?>
            <div class="p-5 rounded-2xl bg-brand-amber/15 border border-brand-amber/40 text-cream text-xs space-y-1.5">
                <p class="font-mono font-bold text-brand-amber flex items-center gap-2">
                    <i class="fa-solid fa-database"></i>
                    <span>Database BucketFlow ERP Tidak Dapat Dijangkau</span>
                </p>
                <p class="text-neutral-300"><?php echo e($erpError); ?></p>
            </div>
        <?php elseif($pendingOrders->isEmpty()): ?>
            <div class="bg-night-surface border border-border-subtle rounded-2xl p-10 text-center space-y-3 shadow-xl">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-primary/20 border border-primary/40 flex items-center justify-center text-accent">
                    <i class="fa-solid fa-circle-check text-2xl"></i>
                </div>
                <h2 class="font-heading text-lg font-bold text-cream">Semua Request ERP Sudah Ditangani</h2>
                <p class="text-xs text-neutral-400 max-w-md mx-auto">
                    Belum ada pesanan Surat Online baru dari BucketFlow ERP yang menunggu antrian. Pesanan baru akan langsung muncul di sini dan di lonceng notifikasi.
                </p>
                <div class="pt-2">
                    <a
                        href="<?php echo e(route('admin.digital-stories.index')); ?>"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary hover:bg-primary-dark text-cream text-xs font-semibold transition"
                    >
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Lihat Pipeline CMS</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <?php $__currentLoopData = $pendingOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-night-surface border border-border-subtle hover:border-primary/60 rounded-2xl p-5 shadow-xl flex flex-col justify-between gap-4 transition">
                        <div class="space-y-3">
                            <!-- Top Row: Tracking Code & Badges -->
                            <div class="flex items-start justify-between gap-2 flex-wrap">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-mono font-extrabold text-base text-cream tracking-wide">
                                            <?php echo e($order->tracking_code); ?>

                                        </span>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-primary/25 text-accent border border-primary/40">
                                            <?php echo e($order->online_letter_type_label); ?>

                                        </span>
                                        <?php if($order->is_digital_only): ?>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-brand-indigo/25 text-cream border border-brand-indigo/40">
                                                Surat Online Saja
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-mono font-semibold bg-night-bg text-secondary border border-border-subtle">
                                                Buket + Surat Online
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-[11px] font-mono text-neutral-400 mt-1">
                                        Masuk <?php echo e($order->created_at?->diffForHumans() ?? '-'); ?>

                                        <?php if($order->payment_status === 'paid'): ?>
                                            • <span class="text-brand-emerald font-semibold">Lunas</span>
                                        <?php else: ?>
                                            • <span class="text-brand-amber font-semibold">Belum Lunas (DP)</span>
                                        <?php endif; ?>
                                    </p>
                                </div>

                                <span class="px-2.5 py-1 rounded-lg bg-night-bg border border-border-subtle font-mono text-[11px] text-cream font-semibold shrink-0">
                                    <?php echo e($order->online_letter_duration_label); ?>

                                </span>
                            </div>

                            <!-- Customer & Deadline Info -->
                            <div class="grid grid-cols-1 xs:grid-cols-2 gap-2.5 p-3 rounded-xl bg-night-bg border border-border-subtle text-xs">
                                <div>
                                    <span class="block text-[10px] font-mono uppercase text-neutral-400">Pemesan</span>
                                    <p class="font-semibold text-cream truncate"><?php echo e($order->customer_name); ?></p>
                                    <p class="font-mono text-[11px] text-accent"><?php echo e($order->customer_phone); ?></p>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-mono uppercase text-neutral-400">Deadline Pesanan</span>
                                    <?php if($order->deadline_at): ?>
                                        <p class="font-mono font-semibold text-brand-amber">
                                            <?php echo e($order->deadline_at->translatedFormat('d M Y, H:i')); ?> WIB
                                        </p>
                                    <?php else: ?>
                                        <p class="text-neutral-400 font-mono">Tidak ditentukan</p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Brief / Notes -->
                            <?php if($order->online_letter_notes || $order->greeting_card_message): ?>
                                <div class="p-3 rounded-xl bg-primary/10 border border-primary/30 space-y-1 text-xs">
                                    <?php if($order->online_letter_notes): ?>
                                        <p class="text-cream">
                                            <span class="font-mono text-[10px] uppercase text-accent font-semibold block">Brief Surat Online:</span>
                                            <?php echo e($order->online_letter_notes); ?>

                                        </p>
                                    <?php endif; ?>
                                    <?php if($order->greeting_card_message): ?>
                                        <p class="text-neutral-300 italic text-[11px]">
                                            <span class="not-italic font-mono text-[10px] uppercase text-neutral-400">Catatan Ucapan:</span>
                                            "<?php echo e($order->greeting_card_message); ?>"
                                        </p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col xs:flex-row items-stretch xs:items-center gap-2 pt-3 border-t border-border-subtle">
                            <a
                                href="<?php echo e(route('admin.digital-stories.create', ['tracking_code' => $order->tracking_code])); ?>"
                                class="touch-target flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-primary hover:bg-primary-dark text-cream text-xs font-semibold transition shadow-md shadow-primary/30"
                            >
                                <i class="fa-solid fa-pen-nib"></i>
                                <span>Buat Surat Langsung</span>
                            </a>

                            <form
                                action="<?php echo e(route('admin.erp-requests.intake', $order->tracking_code)); ?>"
                                method="POST"
                                x-data="{ submitting: false }"
                                @submit="if (submitting) return false; submitting = true"
                                class="flex-1"
                            >
                                <?php echo csrf_field(); ?>
                                <button
                                    type="submit"
                                    :disabled="submitting"
                                    :class="submitting ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer active:scale-95'"
                                    class="touch-target w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-night-bg hover:bg-white/10 text-accent border border-primary/50 text-xs font-semibold transition"
                                >
                                    <i class="fa-brands fa-whatsapp" :class="submitting ? 'animate-spin' : ''"></i>
                                    <span x-text="submitting ? 'Membuat Link...' : 'Buat Link Isi Data WA'"></span>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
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
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/admin/erp-requests.blade.php ENDPATH**/ ?>