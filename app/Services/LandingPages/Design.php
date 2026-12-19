<?php

namespace App\Services\LandingPages;

use App\Models\LandingBuilderSetting;

/** The global design system shared by every landing page. */
class Design
{
    public static function defaults(): array
    {
        return [
            'colors' => [
                ['key' => 'primary', 'name' => 'Primary', 'value' => '#dc2626'],
                ['key' => 'secondary', 'name' => 'Secondary', 'value' => '#171717'],
                ['key' => 'accent', 'name' => 'Accent', 'value' => '#ef4444'],
                ['key' => 'text', 'name' => 'Text', 'value' => '#171717'],
                ['key' => 'muted', 'name' => 'Muted text', 'value' => '#737373'],
                ['key' => 'surface', 'name' => 'Surface', 'value' => '#f7f7f7'],
                ['key' => 'white', 'name' => 'White', 'value' => '#ffffff'],
                ['key' => 'danger', 'name' => 'Sale / danger', 'value' => '#dc2626'],
            ],
            'fonts' => ['heading' => 'Hind Siliguri', 'body' => 'Hind Siliguri'],
            'typography' => [
                'baseSize' => '16px', 'lineHeight' => '1.6',
                'h1' => '48px', 'h2' => '36px', 'h3' => '28px', 'h4' => '22px', 'h5' => '18px', 'h6' => '16px',
                'headingWeight' => '700',
            ],
            'button' => [
                'bg' => '#dc2626', 'color' => '#ffffff', 'hoverBg' => '#b91c1c', 'radius' => '8px',
                'paddingY' => '14px', 'paddingX' => '28px', 'fontSize' => '16px', 'fontWeight' => '700',
            ],
            'spacing' => ['section' => '72px', 'gap' => '24px'],
            'radius' => ['sm' => '6px', 'md' => '12px', 'lg' => '20px'],
            'shadows' => [
                'sm' => '0 1px 3px rgba(23,23,23,.08)',
                'md' => '0 10px 30px rgba(23,23,23,.10)',
                'lg' => '0 24px 60px rgba(23,23,23,.16)',
            ],
            'container' => ['width' => '1200px', 'padding' => '20px'],
        ];
    }

    public static function current(): array
    {
        $design = array_replace_recursive(self::defaults(), LandingBuilderSetting::get('design'));
        $brandColors = [
            '#16745b' => '#dc2626',
            '#0f5a46' => '#b91c1c',
            '#123b2b' => '#dc2626',
            '#800020' => '#dc2626',
            '#650d25' => '#b91c1c',
            '#b54b65' => '#ef4444',
            '#44212d' => '#171717',
            '#21181c' => '#171717',
            '#f7edf0' => '#f5f5f5',
            '#fff3f6' => '#fef2f2',
            '#fff0f4' => '#fef2f2',
        ];
        array_walk_recursive($design, static function (&$value) use ($brandColors): void {
            if (is_string($value)) {
                $value = $brandColors[strtolower($value)] ?? $value;
            }
        });

        return $design;
    }

    public static function sanitize(mixed $design): array
    {
        $design = is_array($design) ? $design : [];
        $sanitizer = app(Sanitizer::class);
        $defaults = self::defaults();
        $value = fn ($input, $fallback) => is_scalar($input) && $sanitizer->safeCssValue((string) $input) && (string) $input !== '' ? (string) $input : $fallback;
        $group = function (string $name) use ($design, $defaults, $value) {
            $result = [];
            foreach ($defaults[$name] as $key => $fallback) {
                $result[$key] = $value($design[$name][$key] ?? null, $fallback);
            }

            return $result;
        };
        $colors = collect(is_array($design['colors'] ?? null) ? $design['colors'] : $defaults['colors'])
            ->filter(fn ($color) => is_array($color) && preg_match('/^[a-z][a-z0-9-]{0,30}$/', (string) ($color['key'] ?? '')))
            ->map(fn ($color) => ['key' => $color['key'], 'name' => mb_substr(strip_tags((string) ($color['name'] ?? $color['key'])), 0, 40), 'value' => $value($color['value'] ?? null, '#000000')])
            ->unique('key')->take(24)->values()->all();
        $fonts = [];
        foreach (['heading', 'body'] as $key) {
            $font = (string) ($design['fonts'][$key] ?? $defaults['fonts'][$key]);
            $fonts[$key] = preg_match('/^[A-Za-z0-9 ]{2,60}$/', $font) ? $font : $defaults['fonts'][$key];
        }

        return [
            'colors' => $colors ?: $defaults['colors'],
            'fonts' => $fonts,
            'typography' => $group('typography'),
            'button' => $group('button'),
            'spacing' => $group('spacing'),
            'radius' => $group('radius'),
            'shadows' => $group('shadows'),
            'container' => $group('container'),
        ];
    }
}
