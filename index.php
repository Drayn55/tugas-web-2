<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

// Arahkan halaman utama langsung ke katalog komponen siap pakai
header('Location: komponen.php');
exit;
