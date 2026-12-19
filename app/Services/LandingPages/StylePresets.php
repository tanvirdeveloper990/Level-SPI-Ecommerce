<?php

namespace App\Services\LandingPages;

/** One-click visual styles: they change the page theme only (colours, fonts, buttons), never content or layout. */
class StylePresets
{
    public static function all(): array
    {
        $p = fn ($name, $primary, $secondary, $accent, $text, $muted, $surface, $heading, $body, $radius, $weight = '700', $buttonColor = '#ffffff') => [
            'name' => $name,
            'theme' => [
                'colors' => compact('primary', 'secondary', 'accent', 'text', 'muted', 'surface') + ['white' => '#ffffff', 'danger' => '#dc2626'],
                'fonts' => ['heading' => $heading, 'body' => $body],
                'buttonRadius' => $radius, 'buttonColor' => $buttonColor, 'headingWeight' => $weight,
            ],
        ];

        return [
            'luxury' => $p('Luxury Premium', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Noto Serif Bengali', 'Hind Siliguri', '2px', '600'),
            'minimal' => $p('Minimal Modern', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Anek Bangla', 'Hind Siliguri', '6px', '700'),
            'classic' => $p('Elegant Classic', '#dc2626', '#171717', '#b91c1c', '#171717', '#737373', '#ffffff', 'Tiro Bangla', 'Hind Siliguri', '0px', '600'),
            'scandinavian' => $p('Scandinavian', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Anek Bangla', 'Hind Siliguri', '999px', '600'),
            'corporate' => $p('Corporate Professional', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Noto Sans Bengali', 'Hind Siliguri', '8px', '800'),
            'bold' => $p('Bold Marketing', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Anek Bangla', 'Hind Siliguri', '10px', '800'),
            'ecommerce' => $p('Modern Ecommerce', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Hind Siliguri', 'Hind Siliguri', '12px', '700'),
            'wooden' => $p('Natural Wooden', '#dc2626', '#171717', '#b91c1c', '#171717', '#737373', '#ffffff', 'Noto Serif Bengali', 'Hind Siliguri', '4px', '600'),
            'dark' => $p('Dark Luxury', '#dc2626', '#171717', '#b91c1c', '#171717', '#737373', '#ffffff', 'Noto Serif Bengali', 'Hind Siliguri', '0px', '600'),
            'clean' => $p('Clean Minimal', '#dc2626', '#171717', '#ef4444', '#171717', '#737373', '#ffffff', 'Noto Sans Bengali', 'Hind Siliguri', '14px', '700'),
        ];
    }
}
