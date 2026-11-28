<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Diverifikasi — Maja Flower</title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-canvas text-cream font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-night-surface border border-border-subtle rounded-3xl p-6 sm:p-8 shadow-2xl text-center space-y-5">
        <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-500/15 border border-amber-500/40 text-amber-300 flex items-center justify-center text-2xl">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
        </div>
        <div class="space-y-2">
            <span class="font-mono text-[10px] uppercase tracking-widest text-accent font-semibold block">
                Maja Flower Atelier
            </span>
            <h1 class="font-heading text-2xl font-bold text-cream">
                Pesanan Sedang Disiapkan
            </h1>
            <p class="text-xs sm:text-sm text-neutral-300 leading-relaxed">
                Halaman <?php echo e($story->story_type->label()); ?> ini sedang dalam proses pemeriksaan dan penyusunan oleh tim Maja Flower sebelum resmi dipublish.
            </p>
        </div>
        <p class="text-[11px] font-mono text-neutral-400">
            Silakan coba buka kembali beberapa saat lagi setelah tim kami mengonfirmasi aktivasi.
        </p>
    </div>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/digital-story/pending-review.blade.php ENDPATH**/ ?>