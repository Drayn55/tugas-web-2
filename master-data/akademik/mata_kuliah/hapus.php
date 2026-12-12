<?php
require_once __DIR__ . "/../config/koneksi.php";

if (isset($_POST['hapus']) && isset($_POST['kode_mk'])) {

    $kode_mk = $_POST['kode_mk'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM mata_kuliah WHERE kode_mk = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $kode_mk);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menghapus data mata kuliah.";
    }

} else {
    header("Location: index.php");
    exit;
}
?>