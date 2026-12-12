<?php
require_once __DIR__ . "/../config/koneksi.php";

$error = "";

if (isset($_POST['simpan'])) {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama_mahasiswa']);
    $jurusan = trim($_POST['jurusan']);
    $angkatan = trim($_POST['angkatan']);

    if ($nim == "" || $nama == "" || $jurusan == "" || $angkatan == "") {
        $error = "Semua kolom wajib diisi!";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO mahasiswa (nim, nama_mahasiswa, jurusan, angkatan) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nim, $nama, $jurusan, $angkatan);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal menyimpan data. Pastikan NIM belum digunakan.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa | Akademik</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <aside class="sidebar">
        <h2>🎓 Akademik</h2>
        <p class="subtitle">Sistem Informasi Akademik</p>
        <a href="index.php" class="active">👨‍🎓 Data Mahasiswa</a>
        <a href="../mata_kuliah/index.php">📚 Data Mata Kuliah</a>
    </aside>

    <main class="main-content">

        <div class="header">
            <div>
                <h1>Tambah Mahasiswa</h1>
                <p>Masukkan informasi mahasiswa baru.</p>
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
                    <label>NIM</label>
                    <input type="text" name="nim"
                           placeholder="Masukkan NIM"
                           value="<?= htmlspecialchars($_POST['nim'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa"
                           placeholder="Masukkan nama mahasiswa"
                           value="<?= htmlspecialchars($_POST['nama_mahasiswa'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan"
                           placeholder="Masukkan jurusan"
                           value="<?= htmlspecialchars($_POST['jurusan'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan"
                           placeholder="Contoh: 2026"
                           min="1901" max="2155"
                           value="<?= htmlspecialchars($_POST['angkatan'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan"
                            class="btn btn-save">
                        Simpan Mahasiswa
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