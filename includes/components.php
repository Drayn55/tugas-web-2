<?php
/**
 * Komponen UI dasar siap pakai.
 * Semua fungsi mengembalikan string HTML dan otomatis meng-escape teks
 * dengan e() agar aman dipakai di mana saja tanpa tabrakan variabel.
 *
 * Cara pakai di halaman: <?= namaFungsi(...) ?>
 */

/**
 * Header halaman (judul, subjudul, dan slot tombol di kanan).
 * Catatan: $actionHtml sengaja tidak di-escape agar bisa diisi tombol HTML.
 */
function pageHeader(string $title, string $subtitle = '', string $actionHtml = '', string $class = ''): string
{
    $sub = $subtitle !== '' ? '<p>' . e($subtitle) . '</p>' : '';
    return '<div class="page-head ' . e($class) . '">'
        . '<div><h2>' . e($title) . '</h2>' . $sub . '</div>'
        . $actionHtml
        . '</div>';
}

/**
 * Kartu statistik KPI (biasanya ditaruh di dalam <div class="stats">).
 */
function statCard(string $label, $value, string $class = ''): string
{
    return '<div class="card stat ' . e($class) . '">'
        . '<span>' . e($label) . '</span>'
        . '<b>' . e($value) . '</b>'
        . '</div>';
}

/**
 * Badge / Pill status.
 * $variant: 'default' | 'blue' | 'green' | 'yellow' | 'red'
 */
function badge(string $text, string $variant = 'default', string $class = ''): string
{
    $map = [
        'default' => '',
        'blue'    => 'badge-blue',
        'green'   => 'badge-green',
        'yellow'  => 'badge-yellow',
        'red'     => 'badge-red',
    ];
    $variantClass = $map[$variant] ?? '';
    return '<span class="badge ' . $variantClass . ' ' . e($class) . '">' . e($text) . '</span>';
}

/**
 * Kotak alert pesan (info, success, warning, danger).
 */
function alertBox(string $message, string $variant = 'info', string $class = ''): string
{
    $map = [
        'info'    => 'alert-info',
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'danger'  => 'alert-danger',
    ];
    $variantClass = $map[$variant] ?? 'alert-info';
    return '<div class="alert ' . $variantClass . ' ' . e($class) . '">' . e($message) . '</div>';
}

/**
 * Tampilan saat data masih kosong.
 */
function emptyBox(string $message = 'Belum ada data.', string $class = ''): string
{
    return '<div class="empty ' . e($class) . '">' . e($message) . '</div>';
}
