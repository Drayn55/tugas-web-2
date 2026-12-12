<?php
require_once __DIR__ . "/../config/koneksi.php";

if (isset($_POST['hapus']) && isset($_POST['nim'])) {

    $nim = $_POST['nim'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM mahasiswa WHERE nim = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $nim);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data mahasiswa.";
    }

} else {
    header("Location: index.php");
    exit;
}
?>