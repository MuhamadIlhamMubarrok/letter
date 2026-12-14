<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Support;

use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Models\DigitalStory;

final class LetterCardConfig
{
    public const DEFAULT_FRAME = 'polaroid_tape';

    public const DEFAULT_ORNAMENT = 'hearts_petals';

    public const DEFAULT_STYLE = 'notebook_lined';

    /**
     * Available decorative frame styles for digital letter & polaroid cards.
     *
     * @return list<array{key: string, label: string, icon: string, description: string}>
     */
    public static function frames(): array
    {
        return [
            [
                'key' => 'polaroid_tape',
                'label' => 'Polaroid & Washi Tape',
                'icon' => '🎞️',
                'description' => 'Selotip washi tempel di atas kartu dengan garis putus-putus romantis.',
            ],
            [
                'key' => 'double_frame',
                'label' => 'Bingkai Ganda Klasik',
                'icon' => '🖼️',
                'description' => 'Garis bingkai ganda elegan dengan aksen siku sudut klasik.',
            ],
            [
                'key' => 'floral_corner',
                'label' => 'Bingkai Sudut Floral',
                'icon' => '🌿',
                'description' => 'Ornamen sulur botani & bunga halus pada keempat sudut kartu.',
            ],
            [
                'key' => 'scallop_lace',
                'label' => 'Bingkai Renda Manis',
                'icon' => '🎀',
                'description' => 'Pinggiran titik renda lembut ala kartu ucapan boutique.',
            ],
            [
                'key' => 'minimal_clean',
                'label' => 'Minimalis Presisi',
                'icon' => '◻️',
                'description' => 'Bingkai garis tipis bersih dengan sudut modern tanpa dekorasi berlebih.',
            ],
        ];
    }

    /**
     * Available ambient & decorative ornaments for digital letter pages.
     *
     * @return list<array{key: string, label: string, icon: string, description: string, particles: list<string>}>
     */
    public static function ornaments(): array
    {
        return [
            [
                'key' => 'hearts_petals',
                'label' => 'Hati & Kelopak Bunga',
                'icon' => '🌸',
                'description' => 'Kelopak bunga lembut, kilau hangat, dan simbol hati romantis.',
                'particles' => ['🌸', '💕', '✨', '🌷'],
            ],
            [
                'key' => 'botanical_leaves',
                'label' => 'Daun Botani Maja',
                'icon' => '🌿',
                'description' => 'Dedaunan botani khas Maja Flower dengan aksen bintang halus.',
                'particles' => ['🌿', '🍃', '✦', '🌱'],
            ],
            [
                'key' => 'sparkles_stars',
                'label' => 'Kilau Bintang & Emas',
                'icon' => '✨',
                'description' => 'Taburan kilau bintang mewah bernuansa elegan dan malam berbintang.',
                'particles' => ['✨', '✦', '⭐', '✧'],
            ],
            [
                'key' => 'butterflies_bloom',
                'label' => 'Kupu-Kupu & Mekar',
                'icon' => '🦋',
                'description' => 'Kupu-kupu ceria dan bunga mekar yang manis untuk momen spesial.',
                'particles' => ['🦋', '🌸', '✨', '🌼'],
            ],
            [
                'key' => 'minimal_none',
                'label' => 'Tenang (Tanpa Partikel)',
                'icon' => '🕊️',
                'description' => 'Tampilan bersih tanpa partikel melayang agar fokus penuh ke pesan.',
                'particles' => [],
            ],
        ];
    }

    /**
     * Available paper surface & typography card styles.
     *
     * @return list<array{key: string, label: string, icon: string, description: string}>
     */
    public static function styles(): array
    {
        return [
            [
                'key' => 'notebook_lined',
                'label' => 'Kertas Buku Bergaris',
                'icon' => '📓',
                'description' => 'Kertas catatan bergaris manis dengan tipografi tulisan tangan hangat.',
            ],
            [
                'key' => 'botanical_glass',
                'label' => 'Glassmorphism Mewah',
                'icon' => '💎',
                'description' => 'Permukaan kaca buram (frosted glass) modern dengan pendar cahaya halus.',
            ],
            [
                'key' => 'parchment_classic',
                'label' => 'Perkamen Serif Klasik',
                'icon' => '📜',
                'description' => 'Gaya surat kertas antik dengan tipografi serif elegan nan abadi.',
            ],
            [
                'key' => 'soft_ribbon',
                'label' => 'Kartu Pita Pastel',
                'icon' => '🎀',
                'description' => 'Permukaan halus lembut berbayang empuk dengan aksen pita manis.',
            ],
            [
                'key' => 'editorial_modern',
                'label' => 'Editorial Majalah Modern',
                'icon' => '🗞️',
                'description' => 'Tipografi bersih ala majalah modern dengan kontras baca yang tegas.',
            ],
        ];
    }

    /**
     * @return list<string>
     */
    public static function frameKeys(): array
    {
        return array_column(self::frames(), 'key');
    }

    /**
     * @return list<string>
     */
    public static function ornamentKeys(): array
    {
        return array_column(self::ornaments(), 'key');
    }

    /**
     * @return list<string>
     */
    public static function styleKeys(): array
    {
        return array_column(self::styles(), 'key');
    }

    /**
     * Harmonious default frame/ornament/style preset for a given template key.
     *
     * @return array{frame: string, ornament: string, style: string}
     */
    public static function defaultForTemplate(?StoryTemplateKey $template): array
    {
        return match ($template) {
            StoryTemplateKey::MAJA_BOTANICAL => [
                'frame' => 'floral_corner',
                'ornament' => 'botanical_leaves',
                'style' => 'botanical_glass',
            ],
            StoryTemplateKey::ROYAL_EMERALD_LETTER => [
                'frame' => 'double_frame',
                'ornament' => 'sparkles_stars',
                'style' => 'botanical_glass',
            ],
            StoryTemplateKey::VINTAGE_ENVELOPE => [
                'frame' => 'double_frame',
                'ornament' => 'botanical_leaves',
                'style' => 'parchment_classic',
            ],
            StoryTemplateKey::MIDNIGHT_ROSE => [
                'frame' => 'floral_corner',
                'ornament' => 'sparkles_stars',
                'style' => 'botanical_glass',
            ],
            StoryTemplateKey::RETRO_POLAROID => [
                'frame' => 'polaroid_tape',
                'ornament' => 'butterflies_bloom',
                'style' => 'notebook_lined',
            ],
            StoryTemplateKey::MINIMALIST_AESTHETIC => [
                'frame' => 'minimal_clean',
                'ornament' => 'botanical_leaves',
                'style' => 'editorial_modern',
            ],
            default => [
                'frame' => self::DEFAULT_FRAME,
                'ornament' => self::DEFAULT_ORNAMENT,
                'style' => self::DEFAULT_STYLE,
            ],
        };
    }

    /**
     * Resolve effective letter card customization for a story (with optional query overrides for previewing).
     *
     * @param array<string, mixed> $queryOverrides
     * @return array{frame: string, ornament: string, style: string, particles: list<string>}
     */
    public static function resolveForStory(
        DigitalStory $story,
        ?StoryTemplateKey $activeTemplate = null,
        array $queryOverrides = [],
    ): array {
        $template = $activeTemplate ?? $story->template_key;
        $defaults = self::defaultForTemplate($template);

        $meta = is_array($story->metadata) ? $story->metadata : [];
        $saved = is_array($meta['letter_card'] ?? null) ? $meta['letter_card'] : [];

        $candidateFrame = $queryOverrides['card_frame'] ?? ($saved['frame'] ?? null);
        $candidateOrnament = $queryOverrides['card_ornament'] ?? ($saved['ornament'] ?? null);
        $candidateStyle = $queryOverrides['card_style'] ?? ($saved['style'] ?? null);

        $frame = is_string($candidateFrame) && in_array($candidateFrame, self::frameKeys(), true)
            ? $candidateFrame
            : $defaults['frame'];

        $ornament = is_string($candidateOrnament) && in_array($candidateOrnament, self::ornamentKeys(), true)
            ? $candidateOrnament
            : $defaults['ornament'];

        $style = is_string($candidateStyle) && in_array($candidateStyle, self::styleKeys(), true)
            ? $candidateStyle
            : $defaults['style'];

        $ornamentMap = [];
        foreach (self::ornaments() as $item) {
            $ornamentMap[$item['key']] = $item['particles'];
        }

        return [
            'frame' => $frame,
            'ornament' => $ornament,
            'style' => $style,
            'particles' => $ornamentMap[$ornament] ?? [],
        ];
    }

    /**
     * Map of default configurations keyed by template key string for AlpineJS forms.
     *
     * @return array<string, array{frame: string, ornament: string, style: string}>
     */
    public static function defaultsByTemplateMap(): array
    {
        $map = [];
        foreach (StoryTemplateKey::cases() as $template) {
            $map[$template->value] = self::defaultForTemplate($template);
        }

        return $map;
    }
}
