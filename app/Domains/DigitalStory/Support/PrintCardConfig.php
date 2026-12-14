<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Support;

use App\Domains\DigitalStory\Enums\StoryTemplateKey;
use App\Domains\DigitalStory\Models\DigitalStory;

final class PrintCardConfig
{
    public const DEFAULT_DESIGN = 'floral_kawaii';

    public const DEFAULT_PRESET = 'blush_sakura';

    /**
     * Available floral & website-theme card artwork designs.
     *
     * @return list<array{key: string, label: string, icon: string, recommendedPreset: ?string}>
     */
    public static function designs(): array
    {
        return [
            ['key' => 'floral_kawaii', 'label' => 'Taman Bunga Rimbun', 'icon' => '🌼', 'recommendedPreset' => null],
            ['key' => 'sweet_bouquet', 'label' => 'Buket Pita Manis', 'icon' => '💐', 'recommendedPreset' => null],
            ['key' => 'tulip_garden', 'label' => 'Tangkai Tulip Besar', 'icon' => '🌷', 'recommendedPreset' => null],
            ['key' => 'atelier_classic', 'label' => 'Botanical Elegan', 'icon' => '🌿', 'recommendedPreset' => null],
            ['key' => 'maja_signature', 'label' => 'Maja Dark Botanical', 'icon' => '🌲', 'recommendedPreset' => 'maja_night'],
            ['key' => 'midnight_rose', 'label' => 'Midnight Rose', 'icon' => '🌹', 'recommendedPreset' => 'midnight_rose'],
            ['key' => 'royal_emerald', 'label' => 'Royal Emerald Gold', 'icon' => '✨', 'recommendedPreset' => 'royal_emerald'],
            ['key' => 'vintage_wax', 'label' => 'Vintage Envelope', 'icon' => '📜', 'recommendedPreset' => 'vintage_kraft'],
            ['key' => 'retro_polaroid', 'label' => 'Retro Polaroid', 'icon' => '🎞️', 'recommendedPreset' => 'retro_amber'],
        ];
    }

    /**
     * Built-in color palette presets for bouquet QR cards (pastel + website themes).
     *
     * @return array<string, array{key: string, label: string, swatch: string, bg: string, surface: string, accentInk: string, flower1: string, flower2: string, leaf: string}>
     */
    public static function presets(): array
    {
        return [
            'blush_sakura' => [
                'key' => 'blush_sakura',
                'label' => 'Blush Sakura',
                'swatch' => '#F9A8D4',
                'bg' => '#FFE4EC',
                'surface' => '#FFF8FA',
                'accentInk' => '#BE185D',
                'flower1' => '#F472B6',
                'flower2' => '#FB7185',
                'leaf' => '#34D399',
            ],
            'sage_botanical' => [
                'key' => 'sage_botanical',
                'label' => 'Sage Maja',
                'swatch' => '#79AE6F',
                'bg' => '#E8F0E3',
                'surface' => '#FAF8E8',
                'accentInk' => '#346739',
                'flower1' => '#F28482',
                'flower2' => '#F6BD60',
                'leaf' => '#5C9052',
            ],
            'buttercream_daisy' => [
                'key' => 'buttercream_daisy',
                'label' => 'Buttercream',
                'swatch' => '#FBBF24',
                'bg' => '#FEF3C7',
                'surface' => '#FFFDF5',
                'accentInk' => '#92400E',
                'flower1' => '#FB923C',
                'flower2' => '#F472B6',
                'leaf' => '#65A30D',
            ],
            'lilac_dream' => [
                'key' => 'lilac_dream',
                'label' => 'Lilac Dream',
                'swatch' => '#C4B5FD',
                'bg' => '#EDE9FE',
                'surface' => '#FAF8FF',
                'accentInk' => '#6D28D9',
                'flower1' => '#A78BFA',
                'flower2' => '#F472B6',
                'leaf' => '#34D399',
            ],
            'clean_white' => [
                'key' => 'clean_white',
                'label' => 'Putih Hemat',
                'swatch' => '#FFFFFF',
                'bg' => '#FFFFFF',
                'surface' => '#FFFFFF',
                'accentInk' => '#346739',
                'flower1' => '#F472B6',
                'flower2' => '#FBBF24',
                'leaf' => '#639659',
            ],
            'maja_night' => [
                'key' => 'maja_night',
                'label' => 'Maja Dark Botanical',
                'swatch' => '#346739',
                'bg' => '#111711',
                'surface' => '#182218',
                'accentInk' => '#9FCB98',
                'flower1' => '#79AE6F',
                'flower2' => '#F2EDC2',
                'leaf' => '#346739',
            ],
            'midnight_rose' => [
                'key' => 'midnight_rose',
                'label' => 'Midnight Rose',
                'swatch' => '#E11D48',
                'bg' => '#141114',
                'surface' => '#1C171A',
                'accentInk' => '#FB7185',
                'flower1' => '#E11D48',
                'flower2' => '#FDA4AF',
                'leaf' => '#881337',
            ],
            'royal_emerald' => [
                'key' => 'royal_emerald',
                'label' => 'Royal Emerald Gold',
                'swatch' => '#D4AF37',
                'bg' => '#091510',
                'surface' => '#13221B',
                'accentInk' => '#D4AF37',
                'flower1' => '#E5C158',
                'flower2' => '#F5E6BE',
                'leaf' => '#1F4E3D',
            ],
            'vintage_kraft' => [
                'key' => 'vintage_kraft',
                'label' => 'Vintage Kraft',
                'swatch' => '#8C6D46',
                'bg' => '#EFE7DA',
                'surface' => '#FAF6F0',
                'accentInk' => '#8C6D46',
                'flower1' => '#A88B64',
                'flower2' => '#D97706',
                'leaf' => '#346739',
            ],
            'retro_amber' => [
                'key' => 'retro_amber',
                'label' => 'Retro Scrapbook',
                'swatch' => '#D97706',
                'bg' => '#F5EBE1',
                'surface' => '#FFFDF9',
                'accentInk' => '#B45309',
                'flower1' => '#D97706',
                'flower2' => '#F59E0B',
                'leaf' => '#65A30D',
            ],
        ];
    }

    /**
     * Valid design keys.
     *
     * @return list<string>
     */
    public static function designKeys(): array
    {
        return array_column(self::designs(), 'key');
    }

    /**
     * Resolve default print design & preset matching the story's website template.
     *
     * @return array{design: string, preset: string}
     */
    public static function defaultForTemplate(?StoryTemplateKey $template): array
    {
        return match ($template) {
            StoryTemplateKey::MAJA_BOTANICAL => [
                'design' => 'maja_signature',
                'preset' => 'maja_night',
            ],
            StoryTemplateKey::MIDNIGHT_ROSE => [
                'design' => 'midnight_rose',
                'preset' => 'midnight_rose',
            ],
            StoryTemplateKey::ROYAL_EMERALD_LETTER,
            StoryTemplateKey::WEDDING_ELEGANT_LUXURY => [
                'design' => 'royal_emerald',
                'preset' => 'royal_emerald',
            ],
            StoryTemplateKey::VINTAGE_ENVELOPE,
            StoryTemplateKey::WEDDING_CLASSIC_HERITAGE => [
                'design' => 'vintage_wax',
                'preset' => 'vintage_kraft',
            ],
            StoryTemplateKey::RETRO_POLAROID => [
                'design' => 'retro_polaroid',
                'preset' => 'retro_amber',
            ],
            StoryTemplateKey::MINIMALIST_AESTHETIC => [
                'design' => 'atelier_classic',
                'preset' => 'sage_botanical',
            ],
            StoryTemplateKey::ONLINE_WEDDING => [
                'design' => 'atelier_classic',
                'preset' => 'vintage_kraft',
            ],
            default => [
                'design' => self::DEFAULT_DESIGN,
                'preset' => self::DEFAULT_PRESET,
            ],
        };
    }

    /**
     * Resolve saved print card style for a story with safe template-aware defaults.
     *
     * @return array{design: string, preset: string, colors: array{bg: string, surface: string, accentInk: string, flower1: string, flower2: string, leaf: string}}
     */
    public static function resolveStyleForStory(DigitalStory $story): array
    {
        $presets = self::presets();
        $templateDefaults = self::defaultForTemplate($story->template_key);
        $defaultDesign = $templateDefaults['design'];
        $defaultPresetKey = $templateDefaults['preset'];
        $defaultPreset = $presets[$defaultPresetKey] ?? $presets[self::DEFAULT_PRESET];

        $meta = is_array($story->metadata) ? $story->metadata : [];
        $saved = is_array($meta['print_card'] ?? null) ? $meta['print_card'] : [];

        $design = is_string($saved['design'] ?? null) && in_array($saved['design'], self::designKeys(), true)
            ? $saved['design']
            : $defaultDesign;

        $presetKey = is_string($saved['preset'] ?? null) ? $saved['preset'] : $defaultPresetKey;
        $baseColors = $presets[$presetKey] ?? $defaultPreset;

        $savedColors = is_array($saved['colors'] ?? null) ? $saved['colors'] : [];

        return [
            'design' => $design,
            'preset' => array_key_exists($presetKey, $presets) || $presetKey === 'custom' ? $presetKey : $defaultPresetKey,
            'colors' => [
                'bg' => self::normalizeHex($savedColors['bg'] ?? null, $baseColors['bg']),
                'surface' => self::normalizeHex($savedColors['surface'] ?? null, $baseColors['surface']),
                'accentInk' => self::normalizeHex($savedColors['accentInk'] ?? null, $baseColors['accentInk']),
                'flower1' => self::normalizeHex($savedColors['flower1'] ?? null, $baseColors['flower1']),
                'flower2' => self::normalizeHex($savedColors['flower2'] ?? null, $baseColors['flower2']),
                'leaf' => self::normalizeHex($savedColors['leaf'] ?? null, $baseColors['leaf']),
            ],
        ];
    }

    /**
     * Normalize 3-digit or 6-digit hex color string.
     */
    public static function normalizeHex(mixed $input, string $fallback): string
    {
        if (! is_string($input)) {
            return $fallback;
        }

        $raw = ltrim(trim($input), '#');
        if (preg_match('/^[0-9a-fA-F]{3}$/', $raw) === 1) {
            $raw = $raw[0] . $raw[0] . $raw[1] . $raw[1] . $raw[2] . $raw[2];
        }

        if (preg_match('/^[0-9a-fA-F]{6}$/', $raw) === 1) {
            return '#' . strtoupper($raw);
        }

        return $fallback;
    }
}
