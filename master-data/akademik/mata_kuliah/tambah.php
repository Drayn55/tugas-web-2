<?php
require_once __DIR__ . "/../config/koneksi.php";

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
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah | Akademik</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>🎓 Akademik</h2>
        <p class="subtitle">Sistem Informasi Akademik</p>
        <a href="../mahasiswa/index.php">👨‍🎓 Data Mahasiswa</a>
        <a href="index.php" class="active">📚 Data Mata Kuliah</a>
    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h1>Tambah Mata Kuliah</h1>
                <p>Masukkan informasi mata kuliah baru.</p>
            </div>
        </div>

        <div class="form-card">

            <?php if ($error != "") { ?>
                <div class="alert">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Kode Mata Kuliah</label>
                    <input type="text" name="kode_mk"
                           placeholder="Contoh: IF101"
                           value="<?= htmlspecialchars($_POST['kode_mk'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk"
                           placeholder="Masukkan nama mata kuliah"
                           value="<?= htmlspecialchars($_POST['nama_mk'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Dosen</label>
                    <input type="text" name="nama_dosen"
                           placeholder="Masukkan nama dosen"
                           value="<?= htmlspecialchars($_POST['nama_dosen'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Jumlah SKS</label>
                    <input type="number" name="sks"
                           placeholder="Contoh: 3"
                           min="1" max="100"
                           value="<?= htmlspecialchars($_POST['sks'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <input type="number" name="semester"
                           placeholder="Contoh: 1"
                           min="1" max="14"
                           value="<?= htmlspecialchars($_POST['semester'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan"
                            class="btn btn-save">
                        Simpan Mata Kuliah
                    </button>

                    <a href="index.php" class="btn btn-back">
                        Kembali
                    </a>
                </div>

            </form>

        </div>

    </main>
</div>

</body>
</html>