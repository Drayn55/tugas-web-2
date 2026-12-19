<?php
require_once 'includes/helpers.php';
require_once 'includes/components.php';
require_once 'includes/auth.php';

requireLogin();

// =========================================================================
// 1. LOGIKA PHP KAMU DI SINI
// =========================================================================
$pageTitle  = 'Halaman Kosong';
$activeMenu = 'blank';

// =========================================================================
// 2. TAMPILAN TEMPLATE (Copy file ini untuk bikin halaman baru)
// =========================================================================
include 'partials/header.php';
?>

<?= pageHeader('Judul Halaman', 'Deskripsi singkat halaman baru kamu.') ?>

<div class="card">
    <p>Silakan isi konten dan logika PHP kamu di sini.</p>
</div>

<?php include 'partials/footer.php'; ?>
