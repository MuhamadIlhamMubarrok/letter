@props([
    'initialFrame' => null,
    'initialOrnament' => null,
    'initialStyle' => null,
    'templateModel' => 'selectedTemplate',
])

@php
    $frames = \App\Domains\DigitalStory\Support\LetterCardConfig::frames();
    $ornaments = \App\Domains\DigitalStory\Support\LetterCardConfig::ornaments();
    $styles = \App\Domains\DigitalStory\Support\LetterCardConfig::styles();
    $defaultsByTemplate = \App\Domains\DigitalStory\Support\LetterCardConfig::defaultsByTemplateMap();

    $resolvedFrame = $initialFrame ?: \App\Domains\DigitalStory\Support\LetterCardConfig::DEFAULT_FRAME;
    $resolvedOrnament = $initialOrnament ?: \App\Domains\DigitalStory\Support\LetterCardConfig::DEFAULT_ORNAMENT;
    $resolvedStyle = $initialStyle ?: \App\Domains\DigitalStory\Support\LetterCardConfig::DEFAULT_STYLE;
@endphp

<div
    x-data="{
        cardFrame: @js($resolvedFrame),
        cardOrnament: @js($resolvedOrnament),
        cardStyle: @js($resolvedStyle),
        templateDefaults: @js($defaultsByTemplate),
        applyTemplatePreset(tplKey) {
            const preset = this.templateDefaults[tplKey];
            if (!preset) return;
            this.cardFrame = preset.frame;
            this.cardOrnament = preset.ornament;
            this.cardStyle = preset.style;
        },
        framePreviewStyle() {
            if (this.cardFrame === 'double_frame') return 'border: 4px double #9FCB98;';
            if (this.cardFrame === 'floral_corner') return 'border: 1.5px solid #9FCB98;';
            if (this.cardFrame === 'scallop_lace') return 'border: 3px dotted #9FCB98;';
            if (this.cardFrame === 'minimal_clean') return 'border: 1px solid #364636;';
            return 'border: 2px dashed rgba(159, 203, 152, 0.45);';
        },
        ornamentBadge() {
            const map = {
                hearts_petals: '🌸 💕 ✨',
                botanical_leaves: '🌿 🍃 ✦',
                sparkles_stars: '✨ ✦ ⭐',
                butterflies_bloom: '🦋 🌸 🌼',
                minimal_none: '🕊️ Tanpa Partikel',
            };
            return map[this.cardOrnament] || '🌸 ✨';
        },
        styleLabel() {
            const map = {
                notebook_lined: 'Kertas Bergaris • Tulisan Tangan',
                botanical_glass: 'Glassmorphism Mewah • Serif',
                parchment_classic: 'Perkamen Klasik • Serif Elegan',
                soft_ribbon: 'Kartu Pita Pastel • Lembut',
                editorial_modern: 'Editorial Modern • Kontras Tegas',
            };
            return map[this.cardStyle] || 'Kertas Bergaris';
        }
    }"
    class="pt-5 mt-5 border-t border-border-subtle space-y-5"
>
    <div class="flex flex-col xs:flex-row xs:items-center justify-between gap-2">
        <div>
            <span class="font-mono text-[10px] tracking-widest uppercase text-accent font-semibold block">
                Kustomisasi Kartu Surat Digital
            </span>
            <h3 class="font-heading text-base font-bold text-cream">
                Pilih Bingkai, Ornamen &amp; Gaya Kartu
            </h3>
            <p class="text-xs text-neutral-400 mt-0.5">
                Atur bingkai, dekorasi ornamen, dan gaya kertas surat sesuai selera atau samakan otomatis dengan tema pilihan.
            </p>
        </div>
        <button
            type="button"
            @click="applyTemplatePreset({{ $templateModel }})"
            class="px-3 py-1.5 rounded-xl bg-night-bg hover:bg-surface-hover border border-border-subtle text-accent font-mono text-[11px] font-semibold flex items-center gap-1.5 cursor-pointer transition self-start xs:self-auto shrink-0"
        >
            <i class="fa-solid fa-wand-magic-sparkles text-[10px]"></i>
            <span>Cocokkan Tema</span>
        </button>
    </div>

    <input type="hidden" name="card_frame" :value="cardFrame">
    <input type="hidden" name="card_ornament" :value="cardOrnament">
    <input type="hidden" name="card_style" :value="cardStyle">

    <!-- 1. BINGKAI (FRAME) -->
    <div class="space-y-2">
        <label class="block font-mono text-xs text-neutral-300 font-semibold">
            1. Pilih Bingkai Kartu
        </label>
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-5 gap-2.5">
            @foreach($frames as $frame)
                <button
                    type="button"
                    @click="cardFrame = '{{ $frame['key'] }}'"
                    class="p-3 rounded-xl border-2 text-left transition cursor-pointer flex flex-col justify-between gap-1.5"
                    :class="cardFrame === '{{ $frame['key'] }}'
                        ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40'
                        : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                >
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-base leading-none">{{ $frame['icon'] }}</span>
                        <span
                            class="w-3.5 h-3.5 rounded-full border-2 flex items-center justify-center shrink-0"
                            :class="cardFrame === '{{ $frame['key'] }}' ? 'border-accent bg-accent' : 'border-neutral-500'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-dark" x-show="cardFrame === '{{ $frame['key'] }}'"></span>
                        </span>
                    </div>
                    <div>
                        <p class="font-heading font-bold text-xs text-cream leading-snug">{{ $frame['label'] }}</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5 leading-snug">{{ $frame['description'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- 2. ORNAMEN (ORNAMENT) -->
    <div class="space-y-2">
        <label class="block font-mono text-xs text-neutral-300 font-semibold">
            2. Pilih Ornamen &amp; Partikel
        </label>
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-5 gap-2.5">
            @foreach($ornaments as $ornament)
                <button
                    type="button"
                    @click="cardOrnament = '{{ $ornament['key'] }}'"
                    class="p-3 rounded-xl border-2 text-left transition cursor-pointer flex flex-col justify-between gap-1.5"
                    :class="cardOrnament === '{{ $ornament['key'] }}'
                        ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40'
                        : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                >
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-base leading-none">{{ $ornament['icon'] }}</span>
                        <span
                            class="w-3.5 h-3.5 rounded-full border-2 flex items-center justify-center shrink-0"
                            :class="cardOrnament === '{{ $ornament['key'] }}' ? 'border-accent bg-accent' : 'border-neutral-500'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-dark" x-show="cardOrnament === '{{ $ornament['key'] }}'"></span>
                        </span>
                    </div>
                    <div>
                        <p class="font-heading font-bold text-xs text-cream leading-snug">{{ $ornament['label'] }}</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5 leading-snug">{{ $ornament['description'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- 3. GAYA KARTU (STYLE) -->
    <div class="space-y-2">
        <label class="block font-mono text-xs text-neutral-300 font-semibold">
            3. Pilih Gaya Kertas &amp; Tipografi
        </label>
        <div class="grid grid-cols-1 xs:grid-cols-2 lg:grid-cols-5 gap-2.5">
            @foreach($styles as $style)
                <button
                    type="button"
                    @click="cardStyle = '{{ $style['key'] }}'"
                    class="p-3 rounded-xl border-2 text-left transition cursor-pointer flex flex-col justify-between gap-1.5"
                    :class="cardStyle === '{{ $style['key'] }}'
                        ? 'border-primary bg-primary/20 shadow-md ring-1 ring-primary/40'
                        : 'border-border-subtle hover:border-primary/40 bg-night-bg'"
                >
                    <div class="flex items-center justify-between gap-1">
                        <span class="text-base leading-none">{{ $style['icon'] }}</span>
                        <span
                            class="w-3.5 h-3.5 rounded-full border-2 flex items-center justify-center shrink-0"
                            :class="cardStyle === '{{ $style['key'] }}' ? 'border-accent bg-accent' : 'border-neutral-500'"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-dark" x-show="cardStyle === '{{ $style['key'] }}'"></span>
                        </span>
                    </div>
                    <div>
                        <p class="font-heading font-bold text-xs text-cream leading-snug">{{ $style['label'] }}</p>
                        <p class="text-[10px] text-neutral-400 mt-0.5 leading-snug">{{ $style['description'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Compact Live Preview Summary -->
    <div
        class="rounded-2xl p-4 bg-night-bg flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition-all"
        :style="framePreviewStyle()"
    >
        <div class="space-y-1">
            <span class="font-mono text-[10px] uppercase tracking-wider text-accent font-semibold block">
                Pratinjau Ringkas Gaya Kartu
            </span>
            <p class="font-heading text-sm text-cream font-bold" x-text="styleLabel()"></p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <span class="px-2.5 py-1 rounded-full bg-night-surface border border-border-subtle font-mono text-[10px] text-cream" x-text="ornamentBadge()"></span>
            <span class="px-2.5 py-1 rounded-full bg-primary/25 border border-primary/40 font-mono text-[10px] text-accent" x-text="'Bingkai: ' + cardFrame.replace('_', ' ')"></span>
        </div>
    </div>
</div>
