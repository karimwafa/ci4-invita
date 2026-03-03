<?php

namespace App\Libraries;

/**
 * Theme Color Service - 10 color themes
 */
class ThemeColorService
{
    public static function getAll(): array
    {
        return self::$themes;
    }

    public static function get(string $key): ?array
    {
        return self::$themes[$key] ?? self::$themes['stone'];
    }

    public static function getCssVariables(string $key): string
    {
        $theme = self::get($key);
        return "
            --theme-primary: {$theme['primary']};
            --theme-secondary: {$theme['secondary']};
            --theme-accent: {$theme['accent']};
            --theme-bg: {$theme['bg']};
            --theme-text: {$theme['text']};
            --theme-muted: {$theme['muted']};
        ";
    }

    private static array $themes = [
        'original' => [
            'name' => 'Original (Sesuai Konsep)',
            'primary' => 'default',
            'secondary' => '#9ca3af',
            'accent' => '#4b5563',
            'bg' => '#f3f4f6',
            'text' => '#1f2937',
            'muted' => '#6b7280',
        ],
        'stone' => [
            'name' => 'Warm Stone',
            'primary' => '#78716c',
            'secondary' => '#a8a29e',
            'accent' => '#57534e',
            'bg' => '#fafaf9',
            'text' => '#1c1917',
            'muted' => '#78716c',
        ],
        'rose' => [
            'name' => 'Blush Rose',
            'primary' => '#e11d48',
            'secondary' => '#fb7185',
            'accent' => '#be123c',
            'bg' => '#fff1f2',
            'text' => '#1c1917',
            'muted' => '#9f1239',
        ],
        'sage' => [
            'name' => 'Sage Green',
            'primary' => '#65a30d',
            'secondary' => '#84cc16',
            'accent' => '#4d7c0f',
            'bg' => '#f7fee7',
            'text' => '#1a2e05',
            'muted' => '#4d7c0f',
        ],
        'navy' => [
            'name' => 'Navy Blue',
            'primary' => '#1e40af',
            'secondary' => '#3b82f6',
            'accent' => '#1e3a8a',
            'bg' => '#eff6ff',
            'text' => '#1e3a8a',
            'muted' => '#1d4ed8',
        ],
        'burgundy' => [
            'name' => 'Burgundy Wine',
            'primary' => '#881337',
            'secondary' => '#be123c',
            'accent' => '#4c0519',
            'bg' => '#fff1f2',
            'text' => '#4c0519',
            'muted' => '#9f1239',
        ],
        'gold' => [
            'name' => 'Golden Champagne',
            'primary' => '#b45309',
            'secondary' => '#f59e0b',
            'accent' => '#92400e',
            'bg' => '#fffbeb',
            'text' => '#78350f',
            'muted' => '#d97706',
        ],
        'lavender' => [
            'name' => 'Lavender Dreams',
            'primary' => '#7c3aed',
            'secondary' => '#a78bfa',
            'accent' => '#6d28d9',
            'bg' => '#faf5ff',
            'text' => '#4c1d95',
            'muted' => '#7c3aed',
        ],
        'terracotta' => [
            'name' => 'Terracotta Earth',
            'primary' => '#c2410c',
            'secondary' => '#f97316',
            'accent' => '#9a3412',
            'bg' => '#fff7ed',
            'text' => '#7c2d12',
            'muted' => '#ea580c',
        ],
        'teal' => [
            'name' => 'Teal Ocean',
            'primary' => '#0d9488',
            'secondary' => '#14b8a6',
            'accent' => '#0f766e',
            'bg' => '#f0fdfa',
            'text' => '#134e4a',
            'muted' => '#0d9488',
        ],
        'midnight' => [
            'name' => 'Midnight Dark',
            'primary' => '#6366f1',
            'secondary' => '#818cf8',
            'accent' => '#4f46e5',
            'bg' => '#1e1b4b',
            'text' => '#e0e7ff',
            'muted' => '#a5b4fc',
        ],
    ];
}
