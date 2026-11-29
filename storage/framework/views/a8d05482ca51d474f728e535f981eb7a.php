<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'story',
    'size' => 'a6', // 'a6' or 'business-card'
    'idPrefix' => 'qr-artwork',
    'isBatch' => false,
    'qrSvgHtml' => null,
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
    'story',
    'size' => 'a6', // 'a6' or 'business-card'
    'idPrefix' => 'qr-artwork',
    'isBatch' => false,
    'qrSvgHtml' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $isA6 = $size === 'a6';
    $qrSvg = $qrSvgHtml;

    if (! $qrSvg) {
        $qrSvg = $story->generateQrSvg();
    }
    $qrSvg = preg_replace('/<\?xml.*?\?>/i', '', (string) $qrSvg);

    $badgeText = $story->occasion
        ? trim(($story->occasion->icon ? $story->occasion->icon . ' ' : '') . $story->occasion->name)
        : $story->story_type->label();

    $sizeClasses = $isA6
        ? ($isBatch ? 'w-[105mm] h-[148mm] px-[15mm] py-[19mm]' : 'w-[105mm] min-h-[148mm] px-[15mm] py-[19mm]')
        : 'w-[90mm] h-[55mm] px-[8.5mm] py-[5.5mm]';

    $shapeClasses = $isBatch
        ? 'rounded-none shadow-none'
        : 'rounded-2xl shadow-xl';
?>

<div
    class="print-card-wrapper relative font-body select-none overflow-hidden <?php echo e($sizeClasses); ?> <?php echo e($shapeClasses); ?> mx-auto transition-colors duration-200"
    :style="`background-color: ${palette.bg}; color: ${palette.ink}; border: 1px solid ${palette.border};`"
    style="background-color: #FFF5F7; color: #500724; border: 1px solid #F472B6;"
>
    <!-- Large Layered Floral Vector SVG Artwork Layer -->
    <?php if (isset($component)) { $__componentOriginalf86f82d2fcc9bab5a667e5b13b413895 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf86f82d2fcc9bab5a667e5b13b413895 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.story.qr-card-artwork','data' => ['size' => $size,'idPrefix' => $idPrefix]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('story.qr-card-artwork'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['size' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($size),'idPrefix' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($idPrefix)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf86f82d2fcc9bab5a667e5b13b413895)): ?>
<?php $attributes = $__attributesOriginalf86f82d2fcc9bab5a667e5b13b413895; ?>
<?php unset($__attributesOriginalf86f82d2fcc9bab5a667e5b13b413895); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf86f82d2fcc9bab5a667e5b13b413895)): ?>
<?php $component = $__componentOriginalf86f82d2fcc9bab5a667e5b13b413895; ?>
<?php unset($__componentOriginalf86f82d2fcc9bab5a667e5b13b413895); ?>
<?php endif; ?>

    <?php if($isA6): ?>
        <div class="relative z-10 flex flex-col justify-between min-h-[110mm]">
            <!-- 1. Header / Atelier Branding -->
            <div
                class="text-center pb-2"
                :style="`border-bottom: 1.5px dashed ${palette.border};`"
                style="border-bottom: 1.5px dashed #F472B6;"
            >
                <div class="flex items-center justify-center gap-1.5 mb-1">
                    <span class="text-[9px]" :style="`color: ${palette.accentInk};`" aria-hidden="true">&#10022;</span>
                    <span
                        class="font-heading font-bold tracking-wider text-xs uppercase"
                        :style="`color: ${palette.accentInk};`"
                        style="color: #BE185D;"
                    >
                        Maja Flower Studio
                    </span>
                    <span class="text-[9px]" :style="`color: ${palette.accentInk};`" aria-hidden="true">&#10022;</span>
                </div>
                <div
                    class="inline-block px-3 py-0.5 rounded-full font-mono text-[9px] uppercase tracking-wider font-semibold"
                    :style="`background-color: ${palette.badgeBg}; color: ${palette.accentInk}; border: 1px solid ${palette.border};`"
                    style="background-color: #FCE7F3; color: #BE185D; border: 1px solid #F472B6;"
                >
                    <?php echo e($badgeText); ?>

                </div>
            </div>

            <!-- 2. Card Core: Names, Date & QR Code -->
            <div class="my-2.5 flex flex-col items-center text-center">
                <!-- Recipient & Sender Info -->
                <div class="mb-2.5 max-w-[74mm]">
                    <p
                        class="font-mono text-[8.5px] uppercase tracking-widest font-semibold"
                        :style="`color: ${palette.muted};`"
                        style="color: #9D174D;"
                    >
                        Untuk Tersayang:
                    </p>
                    <h3
                        class="font-heading font-bold text-lg leading-snug mt-0.5"
                        :style="`color: ${palette.accentInk};`"
                        style="color: #BE185D;"
                    >
                        <?php echo e($story->recipient_name); ?>

                    </h3>

                    <p
                        class="font-mono text-[8.5px] uppercase tracking-widest font-semibold mt-1"
                        :style="`color: ${palette.muted};`"
                        style="color: #9D174D;"
                    >
                        Dari:
                    </p>
                    <p
                        class="font-body font-semibold text-xs"
                        :style="`color: ${palette.ink};`"
                        style="color: #500724;"
                    >
                        <?php echo e($story->sender_name); ?>

                    </p>

                    <?php if($story->event_date): ?>
                        <p
                            class="font-mono text-[8.5px] mt-1 inline-flex items-center gap-1 px-2 py-0.5 rounded-full"
                            :style="`background-color: ${palette.badgeBg}; color: ${palette.muted};`"
                            style="background-color: #FCE7F3; color: #9D174D;"
                        >
                            <span>&#128197;</span>
                            <span><?php echo e($story->event_date->translatedFormat('d F Y')); ?></span>
                        </p>
                    <?php endif; ?>
                </div>

                <!-- High-Contrast White QR Box -->
                <div class="flex flex-col items-center shrink-0">
                    <div
                        class="relative bg-white p-1.5 rounded-2xl shadow-sm flex items-center justify-center w-32 h-32"
                        :style="`border: 2px solid ${palette.border};`"
                        style="border: 2px solid #F472B6;"
                    >
                        <?php if($qrSvg): ?>
                            <div class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain [&>svg]:[shape-rendering:crispEdges]">
                                <?php echo $qrSvg; ?>

                            </div>
                        <?php else: ?>
                            <div class="font-mono text-[9px] text-brand-danger text-center p-1">QR Belum Digenerate</div>
                        <?php endif; ?>
                    </div>
                    <span
                        class="font-mono text-[7.5px] mt-1 tracking-wider uppercase font-semibold"
                        :style="`color: ${palette.muted};`"
                        style="color: #9D174D;"
                    >
                        ID: <?php echo e($story->slug); ?>

                    </span>
                </div>
            </div>

            <!-- 3. Instructions & Footer -->
            <div
                class="text-center pt-2 px-2"
                :style="`border-top: 1.5px dashed ${palette.border};`"
                style="border-top: 1.5px dashed #F472B6;"
            >
                <p class="text-[8.5px] font-body italic leading-tight" :style="`color: ${palette.ink}; opacity: 0.88;`">
                    &ldquo;Scan QR Code dengan kamera HP kamu untuk membuka kenangan spesial ini&rdquo;
                </p>
                <p
                    class="font-mono text-[7.5px] mt-1 font-bold break-all"
                    :style="`color: ${palette.accentInk};`"
                    style="color: #BE185D;"
                >
                    <?php echo e(url('/s/' . $story->slug)); ?>

                </p>
            </div>
        </div>
    <?php else: ?>
        <!-- 90x55mm Business Card Layout: Dedicated 31mm Large Scannable QR Box + Zero Clipping -->
        <div class="relative z-10 h-[44mm] flex items-center justify-between gap-2.5">
            <!-- Left Info Column -->
            <div class="flex-1 min-w-0 h-full flex flex-col justify-between text-left">
                <div>
                    <div class="flex items-center gap-1">
                        <span class="text-[8px]" :style="`color: ${palette.accentInk};`" aria-hidden="true">&#10022;</span>
                        <span
                            class="font-heading font-bold tracking-wider text-[9.5px] uppercase truncate"
                            :style="`color: ${palette.accentInk};`"
                            style="color: #BE185D;"
                        >
                            Maja Flower Studio
                        </span>
                    </div>
                    <div
                        class="inline-block px-2 py-0.5 mt-0.5 rounded-full font-mono text-[7px] uppercase tracking-wider font-semibold max-w-full truncate"
                        :style="`background-color: ${palette.badgeBg}; color: ${palette.accentInk}; border: 1px solid ${palette.border};`"
                        style="background-color: #FCE7F3; color: #BE185D; border: 1px solid #F472B6;"
                    >
                        <?php echo e($badgeText); ?>

                    </div>
                </div>

                <div class="my-auto py-0.5">
                    <p
                        class="font-mono text-[6.5px] uppercase tracking-widest font-semibold leading-none"
                        :style="`color: ${palette.muted};`"
                        style="color: #9D174D;"
                    >
                        Untuk Tersayang:
                    </p>
                    <h3
                        class="font-heading font-bold text-[13px] leading-tight truncate mt-0.5"
                        :style="`color: ${palette.accentInk};`"
                        style="color: #BE185D;"
                    >
                        <?php echo e($story->recipient_name); ?>

                    </h3>

                    <p
                        class="font-mono text-[6.5px] uppercase tracking-widest font-semibold leading-none mt-1"
                        :style="`color: ${palette.muted};`"
                        style="color: #9D174D;"
                    >
                        Dari:
                    </p>
                    <p
                        class="font-body font-semibold text-[10px] leading-tight truncate mt-0.5"
                        :style="`color: ${palette.ink};`"
                        style="color: #500724;"
                    >
                        <?php echo e($story->sender_name); ?>

                    </p>
                </div>

                <div
                    class="pt-1"
                    :style="`border-top: 1px dashed ${palette.border};`"
                    style="border-top: 1px dashed #F472B6;"
                >
                    <p class="text-[6.8px] font-body italic leading-tight truncate" :style="`color: ${palette.ink}; opacity: 0.88;`">
                        Scan QR dengan kamera HP untuk membuka
                    </p>
                    <p
                        class="font-mono text-[6.2px] font-bold truncate"
                        :style="`color: ${palette.accentInk};`"
                        style="color: #BE185D;"
                    >
                        <?php echo e(preg_replace('#^https?://#', '', url('/s/' . $story->slug))); ?>

                    </p>
                </div>
            </div>

            <!-- Right Large High-Contrast QR Box (31mm x 31mm for instant scanning) -->
            <div class="shrink-0 flex flex-col items-center justify-center">
                <div
                    class="relative bg-white p-[1.2mm] rounded-xl shadow-sm flex items-center justify-center w-[31mm] h-[31mm]"
                    :style="`border: 1.5px solid ${palette.border};`"
                    style="border: 1.5px solid #F472B6;"
                >
                    <?php if($qrSvg): ?>
                        <div class="w-full h-full flex items-center justify-center [&>svg]:w-full [&>svg]:h-full [&>svg]:object-contain [&>svg]:[shape-rendering:crispEdges]">
                            <?php echo $qrSvg; ?>

                        </div>
                    <?php else: ?>
                        <div class="font-mono text-[8px] text-brand-danger text-center p-1">QR Belum Digenerate</div>
                    <?php endif; ?>
                </div>
                <span
                    class="font-mono text-[6px] mt-0.5 tracking-wide uppercase font-semibold max-w-[31mm] truncate"
                    :style="`color: ${palette.muted};`"
                    style="color: #9D174D;"
                >
                    ID: <?php echo e($story->slug); ?>

                </span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Scissor / Cutting Guide Marker -->
    <div class="cut-guide absolute inset-0 border border-dashed border-dark/25 pointer-events-none <?php echo e($isBatch ? 'rounded-none' : 'rounded-2xl'); ?>"></div>
</div>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/components/story/qr-card-print.blade.php ENDPATH**/ ?>