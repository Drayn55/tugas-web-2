<?php
require_once __DIR__ . "/../config/koneksi.php";

if (!isset($_GET['nim'])) {
    header("Location: index.php");
    exit;
}

$nim = $_GET['nim'];

$stmt = mysqli_prepare($conn, "SELECT * FROM mahasiswa WHERE nim = ?");
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}

$error = "";

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama_mahasiswa']);
    $jurusan = trim($_POST['jurusan']);
    $angkatan = trim($_POST['angkatan']);

    if ($nama == "" || $jurusan == "" || $angkatan == "") {
        $error = "Semua kolom wajib diisi!";
    } else {
        $update = mysqli_prepare($conn, "UPDATE mahasiswa SET nama_mahasiswa = ?, jurusan = ?, angkatan = ? WHERE nim = ?");
        mysqli_stmt_bind_param($update, "ssss", $nama, $jurusan, $angkatan, $nim);

        if (mysqli_stmt_execute($update)) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data mahasiswa.";
        }
    }

    $data['nama_mahasiswa'] = $nama;
    $data['jurusan'] = $jurusan;
    $data['angkatan'] = $angkatan;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa | Akademik</title>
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
                <h1>Edit Mahasiswa</h1>
                <p>Perbarui informasi mahasiswa.</p>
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
                    <input type="text"
                           value="<?= htmlspecialchars($data['nim']); ?>"
                           disabled>
                </div>

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa"
                           value="<?= htmlspecialchars($data['nama_mahasiswa']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Jurusan</label>
                    <input type="text" name="jurusan"
                           value="<?= htmlspecialchars($data['jurusan']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Angkatan</label>
                    <input type="number" name="angkatan"
                           min="1901" max="2155"
                           value="<?= htmlspecialchars($data['angkatan']); ?>"
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" name="update"
                            class="btn btn-save">
                        Update Mahasiswa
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