<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'size' => 'a6', // 'a6' or 'business-card'
    'idPrefix' => 'qr-artwork',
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
    'size' => 'a6', // 'a6' or 'business-card'
    'idPrefix' => 'qr-artwork',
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
    $viewBox = $isA6 ? '0 0 1050 1480' : '0 0 900 550';
    $defsId = $idPrefix . '-' . ($isA6 ? 'a6' : 'biz');
?>

<svg
    id="<?php echo e($defsId); ?>"
    viewBox="<?php echo e($viewBox); ?>"
    preserveAspectRatio="none"
    xmlns="http://www.w3.org/2000/svg"
    class="absolute inset-0 w-full h-full pointer-events-none select-none"
>
    <defs>
        <!-- Lush Layered Peony / Ranunculus Bloom (soft multi-layer petals, organic feel) -->
        <g id="<?php echo e($defsId); ?>-peony">
            <!-- Outer petal ring -->
            <g :fill="palette.flower1" :stroke="palette.accentInk" stroke-opacity="0.35" stroke-width="1.6">
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(0)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(45)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(90)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(135)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(180)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(225)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(270)" />
                <path d="M 0 -18 C -28 -68, 28 -68, 0 -18 Z" transform="rotate(315)" />
            </g>
            <!-- Mid petal layer (lighter highlight tone) -->
            <g :fill="palette.petalLight" fill-opacity="0.65" :stroke="palette.flower1" stroke-width="1.3">
                <ellipse cx="0" cy="-24" rx="18" ry="22" transform="rotate(22)" />
                <ellipse cx="0" cy="-24" rx="18" ry="22" transform="rotate(94)" />
                <ellipse cx="0" cy="-24" rx="18" ry="22" transform="rotate(166)" />
                <ellipse cx="0" cy="-24" rx="18" ry="22" transform="rotate(238)" />
                <ellipse cx="0" cy="-24" rx="18" ry="22" transform="rotate(310)" />
            </g>
            <!-- Inner cup & warm center -->
            <circle cx="0" cy="0" r="19" :fill="palette.flower2" opacity="0.9" />
            <circle cx="0" cy="0" r="12" :fill="palette.flowerCenter" />
            <circle cx="-4" cy="-3" r="2.2" :fill="palette.petalLight" opacity="0.85" />
            <circle cx="5" cy="4" r="1.8" :fill="palette.petalLight" opacity="0.85" />
        </g>

        <!-- Big Soft Chubby Kawaii Daisy -->
        <g id="<?php echo e($defsId); ?>-daisy">
            <g :fill="palette.petalLight" :stroke="palette.flower1" stroke-opacity="0.55" stroke-width="1.8">
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(0)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(45)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(90)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(135)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(180)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(225)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(270)" />
                <ellipse cx="0" cy="-34" rx="15" ry="26" transform="rotate(315)" />
            </g>
            <circle cx="0" cy="0" r="20" :fill="palette.flowerCenter" :stroke="palette.accentInk" stroke-opacity="0.35" stroke-width="1.6" />
            <!-- Gentle sweet face -->
            <circle cx="-6.5" cy="-2" r="2.1" :fill="palette.ink" opacity="0.82" />
            <circle cx="6.5" cy="-2" r="2.1" :fill="palette.ink" opacity="0.82" />
            <ellipse cx="-10" cy="3" rx="3.4" ry="2" :fill="palette.flower1" opacity="0.65" />
            <ellipse cx="10" cy="3" rx="3.4" ry="2" :fill="palette.flower1" opacity="0.65" />
            <path d="M -4 4 Q 0 8.5 4 4" fill="none" :stroke="palette.ink" stroke-opacity="0.82" stroke-width="1.9" stroke-linecap="round" />
        </g>

        <!-- Big Soft 5-Petal Blossom -->
        <g id="<?php echo e($defsId); ?>-blossom">
            <g :fill="palette.flower2" :stroke="palette.accentInk" stroke-opacity="0.3" stroke-width="1.5">
                <path d="M 0 -8 C -22 -48, 22 -48, 0 -8 Z" transform="rotate(0)" />
                <path d="M 0 -8 C -22 -48, 22 -48, 0 -8 Z" transform="rotate(72)" />
                <path d="M 0 -8 C -22 -48, 22 -48, 0 -8 Z" transform="rotate(144)" />
                <path d="M 0 -8 C -22 -48, 22 -48, 0 -8 Z" transform="rotate(216)" />
                <path d="M 0 -8 C -22 -48, 22 -48, 0 -8 Z" transform="rotate(288)" />
            </g>
            <circle cx="0" cy="0" r="10" :fill="palette.flowerCenter" />
            <circle cx="-3" cy="-2" r="2" :fill="palette.petalLight" opacity="0.9" />
        </g>

        <!-- Sweeping Big Tulip Stem with Two Broad Leaves -->
        <g id="<?php echo e($defsId); ?>-tulip">
            <path d="M 0 0 Q -6 70 2 140" fill="none" :stroke="palette.leaf" stroke-width="7.5" stroke-linecap="round" />
            <!-- Broad botanical tulip leaves -->
            <path d="M 0 120 C -48 82, -52 24, -14 28 C -2 48, 2 90, 0 120 Z" :fill="palette.leaf" :stroke="palette.accentInk" stroke-opacity="0.28" stroke-width="1.5" />
            <path d="M 1 128 C 46 92, 50 38, 16 40 C 4 58, 0 96, 1 128 Z" :fill="palette.leafLight" :stroke="palette.accentInk" stroke-opacity="0.28" stroke-width="1.5" />
            <!-- Plump layered tulip bloom -->
            <path d="M -32 -28 C -36 14, -14 26, 0 26 C 14 26, 36 14, 32 -28 C 20 -12, 10 -18, 0 -34 C -10 -18, -20 -12, -32 -28 Z" :fill="palette.flower1" :stroke="palette.accentInk" stroke-opacity="0.32" stroke-width="1.8" stroke-linejoin="round" />
            <path d="M -15 -22 C -8 6, 8 6, 15 -22 C 8 -34, -8 -34, -15 -22 Z" :fill="palette.flower2" opacity="0.88" />
            <ellipse cx="-14" cy="-6" rx="4" ry="12" transform="rotate(-12 -14 -6)" :fill="palette.petalLight" opacity="0.45" />
        </g>

        <!-- Lush Eucalyptus / Botanical Foliage Branch -->
        <g id="<?php echo e($defsId); ?>-foliage">
            <path d="M 0 0 Q 28 -75 78 -135" fill="none" :stroke="palette.leaf" stroke-width="4.5" stroke-linecap="round" />
            <ellipse cx="14" cy="-32" rx="12" ry="22" transform="rotate(-48 14 -32)" :fill="palette.leafLight" />
            <ellipse cx="34" cy="-42" rx="12" ry="22" transform="rotate(42 34 -42)" :fill="palette.leaf" />
            <ellipse cx="32" cy="-72" rx="11" ry="20" transform="rotate(-40 32 -72)" :fill="palette.leaf" />
            <ellipse cx="56" cy="-78" rx="11" ry="20" transform="rotate(44 56 -78)" :fill="palette.leafLight" />
            <ellipse cx="52" cy="-106" rx="10" ry="18" transform="rotate(-35 52 -106)" :fill="palette.leafLight" />
            <ellipse cx="76" cy="-112" rx="9" ry="16" transform="rotate(38 76 -112)" :fill="palette.leaf" />
            <ellipse cx="82" cy="-140" rx="9" ry="17" transform="rotate(18 82 -140)" :fill="palette.leafLight" />
        </g>

        <!-- Soft Satin Silk Ribbon Bow -->
        <g id="<?php echo e($defsId); ?>-bow">
            <!-- Flowing ribbon tails -->
            <path d="M -8 6 Q -34 42 -58 58 Q -38 56 -32 42 Q -18 28 -6 10 Z" :fill="palette.flower1" opacity="0.92" />
            <path d="M 8 6 Q 34 42 58 58 Q 38 56 32 42 Q 18 28 6 10 Z" :fill="palette.flower1" opacity="0.92" />
            <!-- Left & Right Loops -->
            <path d="M -4 2 C -52 -32, -62 24, -4 8 Z" :fill="palette.flower1" :stroke="palette.accentInk" stroke-opacity="0.3" stroke-width="1.6" />
            <path d="M 4 2 C 52 -32, 62 24, 4 8 Z" :fill="palette.flower1" :stroke="palette.accentInk" stroke-opacity="0.3" stroke-width="1.6" />
            <path d="M -8 2 C -38 -16, -42 12, -8 6 Z" :fill="palette.flower2" opacity="0.7" />
            <path d="M 8 2 C 38 -16, 42 12, 8 6 Z" :fill="palette.flower2" opacity="0.7" />
            <circle cx="0" cy="4" r="9.5" :fill="palette.flower2" :stroke="palette.accentInk" stroke-opacity="0.35" stroke-width="1.6" />
        </g>

        <!-- Soft Sparkle & Heart -->
        <path id="<?php echo e($defsId); ?>-sparkle" d="M 0 -16 Q 2.5 -2.5 16 0 Q 2.5 2.5 0 16 Q -2.5 2.5 -16 0 Q -2.5 -2.5 0 -16 Z" :fill="palette.flowerCenter" />
        <path id="<?php echo e($defsId); ?>-heart" d="M 0 9 C -14 -2, -16 -14, -6 -16 C -1 -17, 0 -10, 0 -10 C 0 -10, 1 -17, 6 -16 C 16 -14, 14 -2, 0 9 Z" :fill="palette.flower1" opacity="0.82" />

        <!-- Luxury Diamond Starburst Crest (Royal Emerald & Maja Signature) -->
        <g id="<?php echo e($defsId); ?>-crest">
            <polygon points="0,-24 18,0 0,24 -18,0" fill="none" :stroke="palette.accentInk" stroke-width="2.5" />
            <polygon points="0,-15 11,0 0,15 -11,0" :fill="palette.flower1" opacity="0.85" />
            <circle cx="0" cy="0" r="4.5" :fill="palette.flower2" />
            <line x1="-58" y1="0" x2="-24" y2="0" :stroke="palette.accentInk" stroke-width="2" stroke-opacity="0.7" />
            <line x1="24" y1="0" x2="58" y2="0" :stroke="palette.accentInk" stroke-width="2" stroke-opacity="0.7" />
            <circle cx="-64" cy="0" r="3" :fill="palette.accentInk" opacity="0.8" />
            <circle cx="64" cy="0" r="3" :fill="palette.accentInk" opacity="0.8" />
        </g>

        <!-- Vintage Wax Seal Medallion -->
        <g id="<?php echo e($defsId); ?>-wax">
            <circle cx="0" cy="0" r="26" :fill="palette.flower1" opacity="0.92" />
            <circle cx="0" cy="0" r="20" fill="none" :stroke="palette.surface" stroke-width="2" stroke-dasharray="4 3" opacity="0.85" />
            <path d="M 0 7 C -9 -1, -10 -9, -4 -10 C -1 -10.5, 0 -6, 0 -6 C 0 -6, 1 -10.5, 4 -10 C 10 -9, 9 -1, 0 7 Z" :fill="palette.surface" opacity="0.9" />
        </g>

        <!-- Retro Washi Tape Strip -->
        <g id="<?php echo e($defsId); ?>-washi">
            <rect x="-78" y="-18" width="156" height="36" rx="4" :fill="palette.flower1" opacity="0.72" />
            <line x1="-74" y1="-12" x2="74" y2="-12" :stroke="palette.surface" stroke-width="1.8" stroke-dasharray="8 6" opacity="0.75" />
            <line x1="-74" y1="12" x2="74" y2="12" :stroke="palette.surface" stroke-width="1.8" stroke-dasharray="8 6" opacity="0.75" />
        </g>
    </defs>

    <!-- 1. Full Card Pastel/Custom Background -->
    <rect x="0" y="0" width="<?php echo e($isA6 ? 1050 : 900); ?>" height="<?php echo e($isA6 ? 1480 : 550); ?>" :fill="palette.bg" />

    <!-- Soft Watercolor Glow Blobs Behind Corners -->
    <?php if($isA6): ?>
        <circle cx="95" cy="95" r="240" :fill="palette.flower1" opacity="0.14" />
        <circle cx="955" cy="115" r="220" :fill="palette.flower2" opacity="0.14" />
        <circle cx="110" cy="1380" r="260" :fill="palette.leafLight" opacity="0.22" />
        <circle cx="950" cy="1380" r="250" :fill="palette.flower1" opacity="0.16" />
    <?php else: ?>
        <circle cx="55" cy="55" r="150" :fill="palette.flower1" opacity="0.15" />
        <circle cx="845" cy="495" r="160" :fill="palette.flower2" opacity="0.15" />
    <?php endif; ?>

    <!-- 2. BACKDROP LARGE FLORAL ORNAMENTS (Rendered behind the center text safe frame so they look huge & lush without disturbing text!) -->
    <!-- DESIGN 1: TAMAN BUNGA RIMBUN (BIG FLORAL KAWAII) -->
    <g x-show="selectedDesign === 'floral_kawaii'">
        <?php if($isA6): ?>
            <!-- Giant Top-Left Floral Burst -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(80, 220) rotate(-8) scale(1.9)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(220, 80) rotate(68) scale(1.7)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(108, 112) scale(2.1)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(265, 92) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(92, 275) scale(1.55)" />

            <!-- Giant Top-Right Floral Burst -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(970, 220) scale(-1.9, 1.9) rotate(-8)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(830, 80) scale(-1.7, 1.7) rotate(68)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(938, 114) scale(1.95)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(790, 92) scale(1.55)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(958, 275) scale(1.45)" />

            <!-- Giant Bottom-Left Floral Garden -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(90, 1240) rotate(22) scale(2.0)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(230, 1405) rotate(78) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(122, 1368) scale(2.25)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(295, 1388) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(88, 1190) scale(1.5)" />

            <!-- Giant Bottom-Right Floral Garden -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(960, 1240) scale(-2.0, 2.0) rotate(22)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(820, 1405) scale(-1.75, 1.75) rotate(78)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(924, 1366) scale(2.05)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(760, 1388) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(962, 1190) scale(1.45)" />

            <!-- Side Margin Blossoms -->
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(60, 740) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(990, 740) scale(1.45)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(40, 135) rotate(12) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(64, 72) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(185, 48) scale(1.15)" />

            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(860, 135) scale(-1.25, 1.25) rotate(12)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(836, 72) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(720, 46) scale(1.1)" />

            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(46, 420) rotate(24) scale(1.3)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(68, 482) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(186, 505) scale(1.15)" />

            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(854, 420) scale(-1.3, 1.3) rotate(24)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(834, 480) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(715, 505) scale(1.1)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 2: BUKET PITA MANIS (SWEET RIBBON BOUQUET) -->
    <g x-show="selectedDesign === 'sweet_bouquet'">
        <?php if($isA6): ?>
            <!-- Top Arch Garland + Giant Center Ribbon Crest -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(275, 118) rotate(-72) scale(1.85)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(775, 118) scale(-1.85, 1.85) rotate(-72)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(320, 88) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(730, 88) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(150, 110) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(900, 110) scale(1.65)" />

            <!-- Bottom Giant Sweeping Bouquet Corners -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(105, 1215) rotate(12) scale(2.1)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(285, 1395) rotate(68) scale(1.85)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(128, 1365) scale(2.3)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(275, 1385) scale(1.7)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(92, 1205) scale(1.6)" />

            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(945, 1215) scale(-2.1, 2.1) rotate(12)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(765, 1395) scale(-1.85, 1.85) rotate(68)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(922, 1365) scale(2.3)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(775, 1385) scale(1.7)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(958, 1205) scale(1.6)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(240, 60) rotate(-78) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(660, 60) scale(-1.2, 1.2) rotate(-78)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(62, 74) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(838, 74) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(64, 480) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(836, 480) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(182, 496) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(718, 496) scale(1.1)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 3: TANGKAI TULIP BESAR (CUTE TULIP GARDEN) -->
    <g x-show="selectedDesign === 'tulip_garden'">
        <?php if($isA6): ?>
            <!-- Giant Rising Tulips on Bottom-Left & Bottom-Right Margins -->
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(105, 1140) rotate(-14) scale(2.35)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(205, 1225) rotate(10) scale(1.9)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(295, 1390) scale(1.55)" />

            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(945, 1140) rotate(14) scale(2.35)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(845, 1225) rotate(-10) scale(1.9)" />
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(755, 1390) scale(1.55)" />

            <!-- Top Overhanging Tulip Swags & Blossoms -->
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(110, 210) rotate(-12) scale(1.85)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(940, 210) scale(-1.85, 1.85) rotate(-12)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(120, 120) rotate(140) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(930, 120) rotate(-140) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(260, 88) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(790, 88) scale(1.4)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(65, 345) rotate(-12) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(135, 388) rotate(10) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(835, 345) rotate(12) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(765, 388) rotate(-10) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(62, 62) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(838, 62) scale(1.25)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 4: ATELIER KLASIK (BOTANICAL FRAME ELEGAN) -->
    <g x-show="selectedDesign === 'atelier_classic'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(80, 260) rotate(-14) scale(2.1)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(970, 260) scale(-2.1, 2.1) rotate(-14)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(80, 1220) scale(2.1, -2.1) rotate(-14)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(970, 1220) scale(-2.1, -2.1) rotate(-14)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(115, 110) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(935, 110) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(115, 1370) scale(1.75)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(935, 1370) scale(1.75)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(42, 165) rotate(-10) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(858, 165) scale(-1.35, 1.35) rotate(-10)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(42, 385) scale(1.35, -1.35) rotate(-10)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(858, 385) scale(-1.35, -1.35) rotate(-10)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(65, 65) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(835, 65) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(65, 485) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(835, 485) scale(1.2)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 5: MAJA DARK BOTANICAL (SIGNATURE WEBSITE THEME) -->
    <g x-show="selectedDesign === 'maja_signature'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(65, 290) rotate(-18) scale(2.25)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(985, 290) scale(-2.25, 2.25) rotate(-18)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(65, 1190) scale(2.25, -2.25) rotate(-18)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(985, 1190) scale(-2.25, -2.25) rotate(-18)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(260, 70) rotate(74) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(790, 70) scale(-1.65, 1.65) rotate(74)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(260, 1410) scale(1.65, -1.65) rotate(74)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(790, 1410) scale(-1.65, -1.65) rotate(74)" />
            <rect x="44" y="54" width="962" height="1372" rx="52" fill="none" :stroke="palette.accentInk" stroke-opacity="0.35" stroke-width="3" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(32, 185) rotate(-15) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(868, 185) scale(-1.45, 1.45) rotate(-15)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(32, 365) scale(1.45, -1.45) rotate(-15)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(868, 365) scale(-1.45, -1.45) rotate(-15)" />
            <rect x="24" y="20" width="852" height="510" rx="34" fill="none" :stroke="palette.accentInk" stroke-opacity="0.35" stroke-width="2.5" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 6: MIDNIGHT ROSE (DARK OBSIDIAN LUXURY ROSE) -->
    <g x-show="selectedDesign === 'midnight_rose'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(85, 250) rotate(-10) scale(1.9)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(965, 250) scale(-1.9, 1.9) rotate(-10)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(105, 118) scale(2.35)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(945, 118) scale(2.05)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(105, 1365) scale(2.05)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(945, 1365) scale(2.35)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(265, 92) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(785, 1390) scale(1.4)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(66, 76) scale(1.55)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(834, 76) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(66, 474) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(834, 474) scale(1.55)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 7: ROYAL EMERALD & GOLD (LUXURY ARCHITECTURAL FRAME) -->
    <g x-show="selectedDesign === 'royal_emerald'">
        <?php if($isA6): ?>
            <rect x="38" y="48" width="974" height="1384" rx="18" fill="none" :stroke="palette.accentInk" stroke-width="4" stroke-opacity="0.7" />
            <rect x="54" y="64" width="942" height="1352" rx="12" fill="none" :stroke="palette.accentInk" stroke-width="1.8" stroke-opacity="0.45" />
            <!-- Gold Corner Filigree Brackets -->
            <path d="M 68 158 L 68 82 L 144 82" fill="none" :stroke="palette.accentInk" stroke-width="5" stroke-linecap="square" />
            <path d="M 982 158 L 982 82 L 906 82" fill="none" :stroke="palette.accentInk" stroke-width="5" stroke-linecap="square" />
            <path d="M 68 1322 L 68 1398 L 144 1398" fill="none" :stroke="palette.accentInk" stroke-width="5" stroke-linecap="square" />
            <path d="M 982 1322 L 982 1398 L 906 1398" fill="none" :stroke="palette.accentInk" stroke-width="5" stroke-linecap="square" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(82, 230) rotate(-14) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(968, 1250) scale(-1.65, -1.65) rotate(-14)" />
        <?php else: ?>
            <rect x="22" y="18" width="856" height="514" rx="14" fill="none" :stroke="palette.accentInk" stroke-width="3.2" stroke-opacity="0.7" />
            <rect x="34" y="30" width="832" height="490" rx="8" fill="none" :stroke="palette.accentInk" stroke-width="1.5" stroke-opacity="0.45" />
            <path d="M 46 92 L 46 42 L 96 42" fill="none" :stroke="palette.accentInk" stroke-width="4" />
            <path d="M 854 92 L 854 42 L 804 42" fill="none" :stroke="palette.accentInk" stroke-width="4" />
            <path d="M 46 458 L 46 508 L 96 508" fill="none" :stroke="palette.accentInk" stroke-width="4" />
            <path d="M 854 458 L 854 508 L 804 508" fill="none" :stroke="palette.accentInk" stroke-width="4" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 8: VINTAGE ENVELOPE (HERITAGE KRAFT & WAX SEAL) -->
    <g x-show="selectedDesign === 'vintage_wax'">
        <?php if($isA6): ?>
            <rect x="42" y="54" width="966" height="1372" rx="22" fill="none" :stroke="palette.accentInk" stroke-width="3" stroke-dasharray="16 10" stroke-opacity="0.55" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(86, 260) rotate(-12) scale(1.9)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(964, 260) scale(-1.9, 1.9) rotate(-12)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(86, 1220) scale(1.9, -1.9) rotate(-12)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(964, 1220) scale(-1.9, -1.9) rotate(-12)" />
            <line x1="90" y1="90" x2="960" y2="90" :stroke="palette.accentInk" stroke-width="1.8" stroke-opacity="0.4" />
            <line x1="90" y1="1390" x2="960" y2="1390" :stroke="palette.accentInk" stroke-width="1.8" stroke-opacity="0.4" />
        <?php else: ?>
            <rect x="24" y="20" width="852" height="510" rx="16" fill="none" :stroke="palette.accentInk" stroke-width="2.5" stroke-dasharray="12 8" stroke-opacity="0.55" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(38, 170) rotate(-10) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-foliage" transform="translate(862, 380) scale(-1.25, -1.25) rotate(-10)" />
        <?php endif; ?>
    </g>

    <!-- DESIGN 9: RETRO POLAROID (SCRAPBOOK WASHI TAPE) -->
    <g x-show="selectedDesign === 'retro_polaroid'">
        <?php if($isA6): ?>
            <!-- Diagonal Retro Corner Stripes & Scrapbook Accents -->
            <rect x="48" y="64" width="954" height="1352" rx="26" fill="none" :stroke="palette.flower1" stroke-width="4" stroke-opacity="0.45" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(110, 128) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(940, 1352) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(932, 124) scale(1.8)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(118, 1356) scale(1.8)" />
        <?php else: ?>
            <rect x="26" y="22" width="848" height="506" rx="18" fill="none" :stroke="palette.flower1" stroke-width="3" stroke-opacity="0.45" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(64, 72) scale(1.05)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(836, 478) scale(1.05)" />
        <?php endif; ?>
    </g>

    <!-- 3. CLEAN SAFE INNER PANEL (Keeps 100% of Text & QR Ultra-Readable while Big Flowers Frame Around & Behind!) -->
    <?php if($isA6): ?>
        <rect
            x="96" y="128" width="858" height="1224" rx="44"
            :fill="palette.surface" fill-opacity="0.93"
            :stroke="palette.border" stroke-width="4"
        />
        <rect
            x="114" y="146" width="822" height="1188" rx="34"
            fill="none"
            :stroke="palette.border" stroke-opacity="0.45" stroke-width="2"
            stroke-dasharray="10 8"
        />
    <?php else: ?>
        <rect
            x="64" y="44" width="772" height="462" rx="28"
            :fill="palette.surface" fill-opacity="0.94"
            :stroke="palette.border" stroke-width="3"
        />
    <?php endif; ?>

    <!-- 4. FOREGROUND CORNER ACCENTS (A few cute hero flowers overlapping just the outer frame edge — well outside text bounds!) -->
    <g x-show="selectedDesign === 'floral_kawaii'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(115, 146) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(935, 1335) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(112, 1320) scale(1.7)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(936, 148) scale(1.7)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(86, 740) scale(1.3)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(964, 740) scale(1.3)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-daisy" transform="translate(74, 68) scale(1.0)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(826, 482) scale(1.0)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(828, 66) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(74, 482) scale(1.15)" />
        <?php endif; ?>
    </g>

    <g x-show="selectedDesign === 'sweet_bouquet'">
        <?php if($isA6): ?>
            <!-- Hero Ribbon Bow crowning the top frame border -->
            <use href="#<?php echo e($defsId); ?>-bow" transform="translate(525, 118) scale(1.95)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(110, 1338) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(940, 1338) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(380, 122) scale(1.4)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(670, 122) scale(1.4)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-bow" transform="translate(450, 52) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(74, 482) scale(0.95)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(826, 482) scale(0.95)" />
        <?php endif; ?>
    </g>

    <g x-show="selectedDesign === 'tulip_garden'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(106, 1245) rotate(-10) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(944, 1245) rotate(10) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(115, 148) scale(1.6)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(935, 148) scale(1.6)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(72, 425) rotate(-10) scale(0.9)" />
            <use href="#<?php echo e($defsId); ?>-tulip" transform="translate(828, 425) rotate(10) scale(0.9)" />
        <?php endif; ?>
    </g>

    <g x-show="selectedDesign === 'atelier_classic'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(108, 142) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(942, 142) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(108, 1338) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(942, 1338) scale(1.1)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(74, 62) scale(0.8)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(826, 62) scale(0.8)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(74, 488) scale(0.8)" />
            <use href="#<?php echo e($defsId); ?>-blossom" transform="translate(826, 488) scale(0.8)" />
        <?php endif; ?>
    </g>

    <!-- FOREGROUND ACCENTS: MAJA DARK BOTANICAL -->
    <g x-show="selectedDesign === 'maja_signature'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(525, 128) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(525, 1352) scale(1.35)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(112, 146) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(938, 146) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(112, 1334) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(938, 1334) scale(1.45)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(450, 44) scale(0.85)" />
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(450, 506) scale(0.85)" />
        <?php endif; ?>
    </g>

    <!-- FOREGROUND ACCENTS: MIDNIGHT ROSE -->
    <g x-show="selectedDesign === 'midnight_rose'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(114, 148) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-peony" transform="translate(936, 1332) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(525, 128) scale(1.8)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(932, 154) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(118, 1326) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(525, 1352) scale(1.65)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(450, 44) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-heart" transform="translate(450, 506) scale(1.1)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(76, 484) scale(0.95)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(824, 66) scale(0.95)" />
        <?php endif; ?>
    </g>

    <!-- FOREGROUND ACCENTS: ROYAL EMERALD & GOLD -->
    <g x-show="selectedDesign === 'royal_emerald'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(525, 128) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(525, 1352) scale(1.65)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(106, 138) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(944, 138) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(106, 1342) scale(1.5)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(944, 1342) scale(1.5)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(450, 44) scale(1.0)" />
            <use href="#<?php echo e($defsId); ?>-crest" transform="translate(450, 506) scale(1.0)" />
        <?php endif; ?>
    </g>

    <!-- FOREGROUND ACCENTS: VINTAGE ENVELOPE & WAX SEAL -->
    <g x-show="selectedDesign === 'vintage_wax'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-wax" transform="translate(525, 128) scale(1.45)" />
            <use href="#<?php echo e($defsId); ?>-wax" transform="translate(525, 1352) scale(1.15)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(116, 148) scale(1.2)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(934, 148) scale(1.2)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-wax" transform="translate(450, 44) scale(0.95)" />
            <use href="#<?php echo e($defsId); ?>-wax" transform="translate(450, 506) scale(0.85)" />
        <?php endif; ?>
    </g>

    <!-- FOREGROUND ACCENTS: RETRO POLAROID WASHI TAPE -->
    <g x-show="selectedDesign === 'retro_polaroid'">
        <?php if($isA6): ?>
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(132, 138) rotate(-36) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(918, 138) rotate(36) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(132, 1342) rotate(36) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(918, 1342) rotate(-36) scale(1.25)" />
            <use href="#<?php echo e($defsId); ?>-sparkle" transform="translate(525, 126) scale(1.45)" />
        <?php else: ?>
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(88, 56) rotate(-32) scale(0.75)" />
            <use href="#<?php echo e($defsId); ?>-washi" transform="translate(812, 494) rotate(-32) scale(0.75)" />
        <?php endif; ?>
    </g>
</svg>
<?php /**PATH D:\ILHAM\All Project\all about my job\ALL MAJA FLOWER\SISTEM - UNDANGAN - SURAT\resources\views/components/story/qr-card-artwork.blade.php ENDPATH**/ ?>