<?php

declare(strict_types=1);

namespace App\Domains\DigitalStory\Actions;

use App\Domains\DigitalStory\Models\DigitalStory;
use App\Domains\DigitalStory\Support\PrintCardConfig;
use Illuminate\Support\Facades\DB;

class SaveStoryPrintStyleAction
{
    /**
     * Persist customized bouquet card design & hex palette into story metadata.
     *
     * @param array<string, mixed> $payload
     * @return array{design: string, preset: string, colors: array{bg: string, surface: string, accentInk: string, flower1: string, flower2: string, leaf: string}}
     */
    public function execute(DigitalStory $story, array $payload): array
    {
        return DB::transaction(function () use ($story, $payload): array {
            $presets = PrintCardConfig::presets();
            $defaultColors = $presets[PrintCardConfig::DEFAULT_PRESET];

            $design = in_array($payload['design'] ?? '', PrintCardConfig::designKeys(), true)
                ? (string) $payload['design']
                : PrintCardConfig::DEFAULT_DESIGN;

            $preset = (string) ($payload['preset'] ?? PrintCardConfig::DEFAULT_PRESET);
            if (! array_key_exists($preset, $presets) && $preset !== 'custom') {
                $preset = PrintCardConfig::DEFAULT_PRESET;
            }

            $rawColors = is_array($payload['colors'] ?? null) ? $payload['colors'] : [];
            $style = [
                'design' => $design,
                'preset' => $preset,
                'colors' => [
                    'bg' => PrintCardConfig::normalizeHex($rawColors['bg'] ?? null, $defaultColors['bg']),
                    'surface' => PrintCardConfig::normalizeHex($rawColors['surface'] ?? null, $defaultColors['surface']),
                    'accentInk' => PrintCardConfig::normalizeHex($rawColors['accentInk'] ?? null, $defaultColors['accentInk']),
                    'flower1' => PrintCardConfig::normalizeHex($rawColors['flower1'] ?? null, $defaultColors['flower1']),
                    'flower2' => PrintCardConfig::normalizeHex($rawColors['flower2'] ?? null, $defaultColors['flower2']),
                    'leaf' => PrintCardConfig::normalizeHex($rawColors['leaf'] ?? null, $defaultColors['leaf']),
                ],
            ];

            $metadata = is_array($story->metadata) ? $story->metadata : [];
            $metadata['print_card'] = $style;
            $story->update(['metadata' => $metadata]);

            return $style;
        });
    }
}
