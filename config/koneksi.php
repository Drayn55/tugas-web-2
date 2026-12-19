<?php
/**
 * Koneksi database global aplikasi (tanpa mengubah file koneksi lama di master-data).
 * Menggunakan fungsi agar variabel kredensial tidak menimpa variabel form global (seperti $password).
 */
function getDbConnection(): mysqli
{
    static $connection = null;

    if ($connection instanceof mysqli) {
        return $connection;
    }

    $host     = 'localhost';
    $user     = 'root';
    $pass     = '';
    $database = 'db_akademik';

    $connection = mysqli_connect($host, $user, $pass, $database);
    mysqli_set_charset($connection, 'utf8mb4');

    return $connection;
}

$conn = getDbConnection();
