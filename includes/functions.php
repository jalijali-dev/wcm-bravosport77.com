<?php
declare(strict_types=1);

/**
 * Small shared helpers for the public frontend. Kept intentionally
 * separate from cms-admin/includes/functions.php (that one is
 * admin-only and not reused here per CLAUDE.md).
 */

if (!defined('FE_BASE')) {
    /**
     * Auto-detected base path so links/assets work whether the site is
     * served at domain root (production) or under a subfolder (dev,
     * e.g. http://localhost:8008/wcm1_version2/). Derived from the
     * entrypoint script's own location — same value whether the request
     * hit index.php directly or was rewritten from berita.php/kategori.php
     * by .htaccess, since dirname(SCRIPT_NAME) is the same either way.
     */
    $fe_scriptDir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '')));
    define('FE_BASE', $fe_scriptDir === '/' ? '' : rtrim($fe_scriptDir, '/'));
}

if (!function_exists('fe_url')) {
    /** Prefix any root-relative path with the detected base path. */
    function fe_url(string $path): string
    {
        return FE_BASE . $path;
    }
}

if (!function_exists('fe_h')) {
    /** Shorthand HTML-escape for output. */
    function fe_h(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('fe_excerpt')) {
    /** Plain-text excerpt from HTML content, capped at $limit chars. */
    function fe_excerpt(string $html, int $limit = 140): string
    {
        $text = trim(strip_tags($html));
        $text = preg_replace('/\s+/u', ' ', $text) ?? $text;
        if (mb_strlen($text, 'UTF-8') <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit, 'UTF-8') . '…';
    }
}

if (!function_exists('fe_date_id')) {
    /** Format a MySQL datetime as "15 Agu 2026" (Indonesian short month). */
    function fe_date_id(?string $datetime): string
    {
        if ($datetime === null || $datetime === '') {
            return '';
        }
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $ts = strtotime($datetime);
        if ($ts === false) {
            return '';
        }

        return (int) date('j', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    }
}

if (!function_exists('fe_reading_time')) {
    /** Rough reading time estimate in minutes (200 wpm), min 1. */
    function fe_reading_time(string $html): int
    {
        $words = str_word_count(strip_tags($html));

        return max(1, (int) ceil($words / 200));
    }
}

if (!function_exists('fe_article_url')) {
    function fe_article_url(string $slug): string
    {
        return fe_url('/berita/' . rawurlencode($slug));
    }
}

if (!function_exists('fe_category_url')) {
    function fe_category_url(string $slug): string
    {
        return fe_url('/kategori/' . rawurlencode($slug));
    }
}

if (!function_exists('fe_thumb_or_placeholder')) {
    /** Featured image path, or null if empty (template falls back to a CSS gradient block). */
    function fe_thumb_or_placeholder(?string $path): ?string
    {
        $path = trim((string) $path);

        return $path === '' ? null : $path;
    }
}
