<?php
require_once 'includes/helpers.php';
require_once 'includes/components.php';
require_once 'includes/auth.php';

requireLogin();

$pageTitle  = 'Halaman Kosong';
$activeMenu = 'blank';


$error = "";

if (isset($_POST['simpan'])) {
    $kode = trim($_POST['kode_mk']);
    $nama = trim($_POST['nama_mk']);
    $dosen = trim($_POST['nama_dosen']);
    $sks = (int) $_POST['sks'];
    $semester = (int) $_POST['semester'];

    if ($kode == "" || $nama == "" || $dosen == "" ||
        $sks <= 0 || $semester <= 0) {
        $error = "Semua kolom wajib diisi dengan benar!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO mata_kuliah (kode_mk, nama_mk, nama_dosen, sks, semester) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssii", $kode, $nama, $dosen, $sks, $semester);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data. Pastikan kode mata kuliah belum digunakan.";
        }
    }
}

include 'partials/header.php';
?>

<?= pageHeader('Judul Halaman', 'Deskripsi singkat halaman baru kamu.') ?>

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

<?php include 'partials/footer.php'; ?>
