<?php
/**
 * Helper dasar untuk keamanan & utilitas tampilan.
 */

/**
 * Escape teks agar aman dari serangan XSS saat dicetak ke HTML.
 */
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * Ambil 2 huruf inisial dari nama (contoh: "Aulia Rahma" -> "AR").
 */
function initials(string $name): string
{
    $words = preg_split('/\s+/', trim($name));
    $out = '';
    foreach (array_slice($words, 0, 2) as $word) {
        if ($word !== '') {
            $out .= strtoupper(substr($word, 0, 1));
        }
    }
    return $out !== '' ? $out : '?';
}

/**
 * Cek apakah menu sedang aktif.
 */
function isActive(string $menuKey, string $activeMenu): string
{
    return $menuKey === $activeMenu ? 'active' : '';
}
