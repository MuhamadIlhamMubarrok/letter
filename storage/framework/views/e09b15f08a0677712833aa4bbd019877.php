<?php
    $isPublished = $story->status === \App\Domains\DigitalStory\Enums\StoryStatus::ACTIVE;
?>
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($isPublished ? 'Pesanan Sudah Aktif' : 'Data Berhasil Dikirim'); ?> — Maja Flower</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-canvas text-cream font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-night-surface border border-border-subtle rounded-3xl p-6 sm:p-8 shadow-2xl text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl <?php echo e($isPublished ? 'bg-primary/30 border-primary/50 text-accent' : 'bg-amber-500/15 border-amber-500/40 text-amber-300'); ?> border flex items-center justify-center text-2xl">
            <i class="fa-solid <?php echo e($isPublished ? 'fa-circle-check' : 'fa-hourglass-half'); ?>"></i>
        </div>

        <div class="space-y-2">
            <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold block">
                Maja Flower Atelier
            </span>
            <h1 class="font-heading text-2xl font-bold text-cream">
                <?php echo e($isPublished ? 'Pesanan Anda Sudah Aktif & Tayang!' : 'Data Anda Berhasil Dikirim!'); ?>

            </h1>
            <p class="text-xs sm:text-sm text-neutral-300 leading-relaxed">
                <?php if($isPublished): ?>
                    Tim Maja Flower sudah memvalidasi dan mempublish <?php echo e($story->story_type->label()); ?> Anda. Anda dapat langsung membuka tautan aktif di bawah ini.
                <?php else: ?>
                    Terima kasih! Data Anda telah masuk ke sistem kami dan sedang dalam proses pengecekan serta validasi oleh tim Maja Flower sebelum resmi dipublish.
                <?php endif; ?>
            </p>
        </div>

        <div class="bg-night-bg border border-border-subtle rounded-2xl p-4 text-left space-y-1.5 text-xs font-mono">
            <?php if($story->order_code): ?>
                <div class="flex justify-between gap-2">
                    <span class="text-neutral-400">Kode Order:</span>
                    <span class="text-accent font-bold"><?php echo e($story->order_code); ?></span>
                </div>
            <?php endif; ?>
            <div class="flex justify-between gap-2">
                <span class="text-neutral-400">Judul:</span>
                <span class="text-cream font-semibold text-right"><?php echo e($story->title); ?></span>
            </div>
            <div class="flex justify-between gap-2">
                <span class="text-neutral-400">Status:</span>
                <span class="<?php echo e($isPublished ? 'text-emerald-400' : 'text-amber-300'); ?> font-bold">
                    <?php echo e($isPublished ? 'Aktif (Live)' : 'Menunggu Validasi Admin'); ?>

                </span>
            </div>
        </div>

        <?php if($isPublished): ?>
            <a
                href="<?php echo e($story->public_url); ?>"
                class="w-full py-3 px-5 rounded-xl bg-primary hover:bg-primary-dark text-cream font-mono text-xs font-bold uppercase tracking-wider inline-flex items-center justify-center gap-2 transition shadow-lg shadow-primary/30"
            >
                <span>Buka Halaman Live</span>
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        <?php else: ?>
            <p class="text-[11px] font-mono text-neutral-400">
                Link form ini otomatis dikunci setelah pengiriman. Hubungi admin Maja Flower jika ada data yang perlu direvisi.
            </p>
        <?php endif; ?>
    </div>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/intake/submitted.blade.php ENDPATH**/ ?>