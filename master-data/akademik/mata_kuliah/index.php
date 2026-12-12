<?php
require_once __DIR__ . "/../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM mata_kuliah");
$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah | Akademik</title>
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
                <h1>Data Mata Kuliah</h1>
                <p>Kelola informasi mata kuliah dan dosen pengampu</p>
            </div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <h3>Total Mata Kuliah</h3>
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
                <h2>Daftar Mata Kuliah</h2>

                <a href="tambah.php" class="btn btn-primary">
                    + Tambah Mata Kuliah
                </a>
            </div>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode MK</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Nama Dosen</th>
                            <th>SKS</th>
                            <th>Semester</th>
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
                                    <?= htmlspecialchars($data['kode_mk']); ?>
                                </span>
                            </td>

                            <td><?= htmlspecialchars($data['nama_mk']); ?></td>

                            <td><?= htmlspecialchars($data['nama_dosen'] ?? ''); ?></td>

                            <td><?= htmlspecialchars($data['sks']); ?></td>

                            <td><?= htmlspecialchars($data['semester']); ?></td>

                            <td>
                                <a class="btn btn-edit"
                                   href="edit.php?kode_mk=<?= urlencode($data['kode_mk']); ?>">
                                    Edit
                                </a>

                                <form action="hapus.php" method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?');">

                                    <input type="hidden" name="kode_mk"
                                           value="<?= htmlspecialchars($data['kode_mk']); ?>">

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
                            <td colspan="7" style="text-align:center;padding:30px;">
                                Belum ada data mata kuliah.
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