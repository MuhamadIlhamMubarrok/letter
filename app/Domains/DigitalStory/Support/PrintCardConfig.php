<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Support;

use App\Domains\DigitalStory\Models\DigitalStory;

final class PrintCardConfig
{
    public const DEFAULT_DESIGN = 'floral_kawaii';

    public const DEFAULT_PRESET = 'blush_sakura';

    /**
     * Available floral card artwork designs.
     *
     * @return list<array{key: string, label: string, icon: string}>
     */
    public static function designs(): array
    {
        return [
            ['key' => 'floral_kawaii', 'label' => 'Taman Bunga Rimbun', 'icon' => '🌼'],
            ['key' => 'sweet_bouquet', 'label' => 'Buket Pita Manis', 'icon' => '💐'],
            ['key' => 'tulip_garden', 'label' => 'Tangkai Tulip Besar', 'icon' => '🌷'],
            ['key' => 'atelier_classic', 'label' => 'Botanical Elegan', 'icon' => '🌿'],
        ];
    }

    /**
     * Built-in color palette presets for bouquet QR cards.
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
     * Resolve saved print card style for a story with safe defaults.
     *
     * @return array{design: string, preset: string, colors: array{bg: string, surface: string, accentInk: string, flower1: string, flower2: string, leaf: string}}
     */
    public static function resolveStyleForStory(DigitalStory $story): array
    {
        $presets = self::presets();
        $defaultPreset = $presets[self::DEFAULT_PRESET];

        $meta = is_array($story->metadata) ? $story->metadata : [];
        $saved = is_array($meta['print_card'] ?? null) ? $meta['print_card'] : [];

        $design = is_string($saved['design'] ?? null) && in_array($saved['design'], self::designKeys(), true)
            ? $saved['design']
            : self::DEFAULT_DESIGN;

        $presetKey = is_string($saved['preset'] ?? null) ? $saved['preset'] : self::DEFAULT_PRESET;
        $baseColors = $presets[$presetKey] ?? $defaultPreset;

        $savedColors = is_array($saved['colors'] ?? null) ? $saved['colors'] : [];

        return [
            'design' => $design,
            'preset' => array_key_exists($presetKey, $presets) || $presetKey === 'custom' ? $presetKey : self::DEFAULT_PRESET,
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
