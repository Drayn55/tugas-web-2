<?php
require_once 'includes/helpers.php';
require_once 'includes/components.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle  = 'Komponen UI';
$activeMenu = 'komponen';

include 'partials/header.php';
?>

<?= pageHeader(
    'Komponen Siap Pakai',
    'Kumpulan komponen dasar untuk dirangkai sesuai logika PHP kamu.',
    '<button type="button" class="btn btn-primary" data-drawer-open="#demoDrawer">Buka Drawer</button>'
) ?>

<!-- 1. STAT CARDS -->
<div class="stats">
    <?= statCard('Statistik 1', '128') ?>
    <?= statCard('Statistik 2', '24') ?>
    <?= statCard('Statistik 3', '92%') ?>
    <?= statCard('Statistik 4', '3.75') ?>
</div>

<!-- 2. BUTTONS & BADGES -->
<div class="form-row" style="margin-bottom: 18px;">
    <div class="card">
        <div class="card-title">Buttons</div>
        <div class="actions" style="flex-wrap: wrap;">
            <button type="button" class="btn">Default</button>
            <button type="button" class="btn btn-primary">Primary</button>
            <button type="button" class="btn btn-blue">Blue</button>
            <button type="button" class="btn btn-danger">Danger</button>
            <button type="button" class="btn btn-sm">Small</button>
        </div>
    </div>

    <div class="card">
        <div class="card-title">Badges</div>
        <div class="actions" style="flex-wrap: wrap;">
            <?= badge('Default') ?>
            <?= badge('Info', 'blue') ?>
            <?= badge('Sukses', 'green') ?>
            <?= badge('Peringatan', 'yellow') ?>
            <?= badge('Error', 'red') ?>
        </div>
    </div>
</div>

<!-- 3. ALERTS -->
<div class="card" style="margin-bottom: 18px;">
    <div class="card-title">Alert Box</div>
    <?= alertBox('Ini adalah pesan informasi (info).', 'info') ?>
    <?= alertBox('Ini adalah pesan berhasil (success).', 'success') ?>
    <?= alertBox('Ini adalah pesan peringatan (warning).', 'warning') ?>
    <?= alertBox('Ini adalah pesan error (danger).', 'danger') ?>
</div>

<!-- 4. FORM INPUTS -->
<div class="card" style="margin-bottom: 18px;">
    <div class="card-title">Form Inputs</div>
    <div class="form-row">
        <div class="form-group">
            <label for="ex_text">Input Teks</label>
            <input id="ex_text" type="text" placeholder="Ketik sesuatu...">
        </div>
        <div class="form-group">
            <label for="ex_select">Select Option</label>
            <select id="ex_select">
                <option>Pilihan 1</option>
                <option>Pilihan 2</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label for="ex_area">Textarea</label>
        <textarea id="ex_area" rows="2" placeholder="Catatan..."></textarea>
    </div>
    <div class="form-error">Contoh teks error validasi (.form-error)</div>
</div>

<!-- 5. LIST ITEM & CARD GRID -->
<div class="card" style="margin-bottom: 18px;">
    <div class="card-title">List Item</div>
    <div class="list">
        <div class="list-item">
            <div class="avatar"><?= e(initials('Nama Contoh')) ?></div>
            <div>
                <div class="item-title">Judul Item Utama</div>
                <div class="item-sub">Subjudul atau keterangan singkat</div>
            </div>
            <div class="hide-mobile">
                <?= badge('Label', 'blue') ?>
            </div>
            <div class="hide-mobile item-sub">Kolom informasi tambahan</div>
            <div class="actions">
                <button type="button" class="btn btn-sm">Edit</button>
                <button type="button" class="btn btn-sm btn-danger" data-confirm="Yakin ingin menghapus?">Hapus</button>
            </div>
        </div>
    </div>
</div>

<div class="grid" style="margin-bottom: 18px;">
    <div class="card card-item">
        <div class="card-top">
            <?= badge('KODE', 'blue') ?>
            <?= badge('Info') ?>
        </div>
        <h3>Judul Card Grid</h3>
        <div class="card-desc">Deskripsi singkat di dalam card grid responsif.</div>
        <div class="actions">
            <button type="button" class="btn btn-sm">Aksi 1</button>
            <button type="button" class="btn btn-sm btn-danger">Aksi 2</button>
        </div>
    </div>
</div>

<!-- 6. EMPTY STATE -->
<?= emptyBox('Contoh Empty State — tampilkan saat data masih kosong.') ?>

<!-- 7. DRAWER PANEL (Slide-over kanan) -->
<div class="drawer-backdrop" id="demoDrawer">
    <div class="drawer" role="dialog" aria-modal="true">
        <div class="drawer-head">
            <h3>Judul Drawer</h3>
            <button type="button" class="btn btn-sm" data-drawer-close>Tutup</button>
        </div>
        <p class="item-sub" style="margin-bottom: 16px;">Panel ini bisa diisi form tambah/edit atau detail data.</p>
        <div class="form-group">
            <label for="dr_in">Contoh Input</label>
            <input id="dr_in" type="text" placeholder="Isi data...">
        </div>
        <div class="actions">
            <button type="button" class="btn" data-drawer-close>Batal</button>
            <button type="button" class="btn btn-primary" data-drawer-close>Simpan</button>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
