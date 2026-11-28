<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 — Kendala Sistem Studio | Maja Flower</title>

    <link rel="icon" type="image/png" href="<?php echo e(asset('general/logo.png')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hedvig+Letters+Serif:opsz@12..24&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Roboto+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-night-bg text-cream font-body antialiased min-h-screen flex items-center justify-center p-4 selection:bg-primary selection:text-cream relative overflow-hidden">
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>

    <?php
        $whatsappNumber = '6285882119900';
        try {
            $whatsappNumber = (string) config('app.support_whatsapp', '6285882119900');
        } catch (\Throwable) {
            $whatsappNumber = '6285882119900';
        }
    ?>

    <div class="relative z-10 max-w-lg w-full text-center space-y-6 bg-night-surface border border-night-border p-6 xs:p-8 sm:p-10 rounded-3xl shadow-2xl">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-primary/20 border border-primary/30 text-3xl font-heading text-cream mx-auto">
            500
        </div>

        <div class="space-y-2">
            <h1 class="font-heading text-2xl sm:text-3xl text-cream font-semibold">
                Sistem Sedang Merawat Kelopak
            </h1>
            <p class="text-sm font-body text-cream/75 leading-relaxed">
                Maaf, terjadi kendala teknis di server kami saat memproses permintaan Anda. Tim Maja Flower sedang menanganinya agar halaman kembali normal.
            </p>
        </div>

        <div class="p-4 rounded-2xl bg-night-bg/60 border border-night-border text-left space-y-1">
            <p class="text-xs font-mono font-semibold uppercase tracking-wider text-accent">
                Apa yang bisa Anda lakukan?
            </p>
            <p class="text-xs font-body text-cream/70 leading-relaxed">
                Coba muat ulang halaman beberapa saat lagi, atau hubungi tim studio kami jika masalah berlanjut.
            </p>
        </div>

        <div class="flex flex-col xs:flex-row flex-wrap items-center justify-center gap-3 pt-2">
            <a href="<?php echo e(route('home')); ?>"
                class="w-full xs:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-primary hover:bg-primary-dark text-cream text-xs font-mono font-semibold uppercase tracking-wider transition shadow-md">
                &larr; Kembali ke Beranda
            </a>

            <a href="https://wa.me/<?php echo e($whatsappNumber); ?>?text=<?php echo e(urlencode('Halo Studio Maja Flower, saya mengalami kendala teknis (Error 500) saat membuka halaman.')); ?>"
                target="_blank"
                rel="noopener noreferrer"
                class="w-full xs:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-night-bg hover:bg-night-card text-cream border border-night-border text-xs font-mono font-semibold uppercase tracking-wider transition">
                Hubungi Studio via WhatsApp
            </a>
        </div>

        <div class="pt-4 border-t border-night-border">
            <p class="text-xs font-mono text-cream/40">
                Maja Flower &mdash; Digital Story Studio
            </p>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/errors/500.blade.php ENDPATH**/ ?>