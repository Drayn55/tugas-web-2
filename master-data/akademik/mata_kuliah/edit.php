<?php
require_once __DIR__ . "/../config/koneksi.php";

if (!isset($_GET['kode_mk'])) {
    header("Location: index.php");
    exit;
}

$kode = $_GET['kode_mk'];

$stmt = mysqli_prepare($conn, "SELECT * FROM mata_kuliah WHERE kode_mk = ?");
mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data mata kuliah tidak ditemukan.");
}

$error = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_mk']);
    $dosen = trim($_POST['nama_dosen']);
    $sks = (int) $_POST['sks'];
    $semester = (int) $_POST['semester'];

    if ($nama == "" || $dosen == "" || $sks <= 0 || $semester <= 0) {
        $error = "Semua kolom wajib diisi dengan benar!";
    } else {
        $update = mysqli_prepare($conn, "UPDATE mata_kuliah SET nama_mk = ?, nama_dosen = ?, sks = ?, semester = ? WHERE kode_mk = ?");
        mysqli_stmt_bind_param($update, "ssiis", $nama, $dosen, $sks, $semester, $kode);

        if (mysqli_stmt_execute($update)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data mata kuliah.";
        }
    }

    $data['nama_mk'] = $nama;
    $data['nama_dosen'] = $dosen;
    $data['sks'] = $sks;
    $data['semester'] = $semester;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah | Akademik</title>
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
                <h1>Edit Mata Kuliah</h1>
                <p>Perbarui informasi mata kuliah dan dosen.</p>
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
                    <input type="text"
                           value="<?= htmlspecialchars($data['kode_mk']); ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="nama_mk"
                           value="<?= htmlspecialchars($data['nama_mk']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Dosen</label>
                    <input type="text" name="nama_dosen"
                           value="<?= htmlspecialchars($data['nama_dosen'] ?? ''); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Jumlah SKS</label>
                    <input type="number" name="sks"
                           min="1" max="100"
                           value="<?= htmlspecialchars($data['sks']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <input type="number" name="semester"
                           min="1" max="14"
                           value="<?= htmlspecialchars($data['semester']); ?>"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update"
                            class="btn btn-save">
                        Update Mata Kuliah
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