<?php
// Contoh data awal dengan nilai acak (60 - 100)
$data_nilai = [
    ["nim" => "24010001", "nama" => "Mahasiswa 1", "matkul" => "Pemrograman Web", "nilai" => rand(60, 100)],
    ["nim" => "24010002", "nama" => "Mahasiswa 2", "matkul" => "Basis Data", "nilai" => rand(60, 100)],
    ["nim" => "24010003", "nama" => "Mahasiswa 3", "matkul" => "Jaringan Komputer", "nilai" => rand(60, 100)],
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim    = htmlspecialchars($_POST["nim"] ?? "");
    $nama   = htmlspecialchars($_POST["nama"] ?? "");
    $matkul = htmlspecialchars($_POST["matkul"] ?? "");
    $nilai  = $_POST["nilai"] !== "" ? (int) $_POST["nilai"] : rand(60, 100);

    if ($nim !== "" && $nama !== "" && $matkul !== "") {
        $data_nilai[] = [
            "nim"    => $nim,
            "nama"   => $nama,
            "matkul" => $matkul,
            "nilai"  => max(0, min(100, $nilai)),
        ];
    }
}

function hitungGrade($n) {
    if ($n >= 85) return "A";
    if ($n >= 75) return "B";
    if ($n >= 65) return "C";
    if ($n >= 50) return "D";
    return "E";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Inputan Nilai</title>
</head>
<body>
    <h2>Transaksi Inputan Nilai</h2>

    <form method="POST">
        <input type="text" name="nim" placeholder="NIM" required>
        <input type="text" name="nama" placeholder="Nama Mahasiswa" required>
        <input type="text" name="matkul" placeholder="Mata Kuliah" required>
        <input type="number" name="nilai" min="0" max="100" placeholder="Nilai (kosongkan = acak)">
        <button type="submit">Simpan Transaksi Nilai</button>
    </form>

    <br>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Mata Kuliah</th>
                <th>Nilai</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data_nilai as $i => $row): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= $row["nim"] ?></td>
                <td><?= $row["nama"] ?></td>
                <td><?= $row["matkul"] ?></td>
                <td><?= $row["nilai"] ?></td>
                <td><?= hitungGrade($row["nilai"]) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>