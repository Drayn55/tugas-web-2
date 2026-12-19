<?php
// Daftar menu sidebar: tambah, ubah, atau hapus menu langsung dari array ini.
$menus = [
    [
        'key'   => 'komponen',
        'label' => 'Komponen UI',
        'href'  => 'komponen.php',
        'icon'  => '<path d="M3 3h7v9H3zM14 3h7v5h-7zM14 12h7v9h-7zM3 16h7v5H3z"/>',
    ],
    [
        'key'   => 'blank',
        'label' => 'Halaman Kosong',
        'href'  => 'blank.php',
        'icon'  => '<path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9zM14 3v6h6M8 13h8M8 17h5"/>',
    ],
    [
        'key'   => 'halaman-baru',
        'label' => 'Halaman Baru',
        'href'  => 'halaman-baru.php',
        'icon'  => '<path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9zM14 3v6h6M8 13h8M8 17h5"/>',
    ],
    [
        'key'   => 'data-mata-kuliah',
        'label' => 'Data Mata Kuliah',
        'href'  => 'data-mata-kuliah.php',
        'icon'  => '<path d="M14 3H6a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2V9zM14 3v6h6M8 13h8M8 17h5"/>',
    ],
];

$activeMenu = $activeMenu ?? '';
$appName    = $appName ?? 'STARKIT';
$appSub     = $appSub ?? 'Starter Native PHP';
$adminData  = function_exists('currentAdmin') ? currentAdmin() : [];
$userName   = $userName ?? ($adminData['nama_lengkap'] ?? 'Developer');
$userHandle = $userHandle ?? ('@' . ($adminData['username'] ?? 'user'));
?>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<aside class="sidebar" id="sidebar">
    <div class="brand">
        <div class="logo"><?= e(substr($appName, 0, 1)) ?></div>
        <div>
            <?= e($appName) ?>
            <small><?= e($appSub) ?></small>
        </div>
    </div>

    <nav class="nav">
        <?php foreach ($menus as $item): ?>
            <a href="<?= e($item['href']) ?>" class="<?= isActive($item['key'], $activeMenu) ?>">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <?= $item['icon'] ?>
                </svg>
                <?= e($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-user">
        <b><?= e($userName) ?></b>
        <span><?= e($userHandle) ?></span>
        <a href="logout.php" class="btn btn-sm btn-danger" style="margin-top: 10px; width: 100%; text-align: center; display: block;">Logout</a>
    </div>
</aside>
