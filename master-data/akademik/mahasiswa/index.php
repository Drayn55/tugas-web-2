<?php
require_once __DIR__ . "/../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM mahasiswa");
$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa | Akademik</title>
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
                <h1>Data Mahasiswa</h1>
                <p>Kelola informasi mahasiswa dengan mudah</p>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Mahasiswa</h3>
                <div class="number">
                    <?= $total; ?>
                </div>
            </div>

            <div class="stat-card">
                <h3>Status Sistem</h3>
                <div class="number" style="font-size:20px;color:#16a34a;">
                    ● Aktif
                </div>
            </div>

        </div>

        <section class="panel">

            <div class="panel-header">
                <h2>Daftar Mahasiswa</h2>

                <a href="tambah.php" class="btn btn-primary">
                    + Tambah Mahasiswa
                </a>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($query)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <span class="badge">
                                    <?= htmlspecialchars($data['nim']); ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($data['nama_mahasiswa']); ?></td>

                            <td><?= htmlspecialchars($data['jurusan']); ?></td>

                            <td><?= htmlspecialchars($data['angkatan']); ?></td>

                            <td>
                                <a class="btn btn-edit"
                                   href="edit.php?nim=<?= urlencode($data['nim']); ?>">
                                    Edit
                                </a>

                                <form action="hapus.php" method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?');">

                                    <input type="hidden" name="nim"
                                           value="<?= htmlspecialchars($data['nim']); ?>">

                                    <button type="submit" name="hapus"
                                            class="btn btn-delete">
                                        Hapus
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php } ?>

                    <?php if ($total == 0) { ?>
                        <tr>
                            <td colspan="6" style="text-align:center;padding:30px;">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    <?php } ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>