<?php
/**
 * Helper autentikasi sederhana berbasis session untuk tabel `admin`.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah admin sudah login.
 */
function isLoggedIn(): bool
{
    return !empty($_SESSION['admin_id']);
}

/**
 * Wajibkan login sebelum mengakses halaman.
 */
function requireLogin(string $loginUrl = 'login.php'): void
{
    if (!isLoggedIn()) {
        header('Location: ' . $loginUrl);
        exit;
    }
}

/**
 * Ambil data admin yang sedang login dari session.
 */
function currentAdmin(): array
{
    return [
        'id_admin'     => $_SESSION['admin_id'] ?? null,
        'username'     => $_SESSION['admin_username'] ?? 'admin',
        'nama_lengkap' => $_SESSION['admin_nama'] ?? 'Administrator',
    ];
}

/**
 * Proses login admin menggunakan koneksi $conn dari master-data/akademik/config/koneksi.php.
 * Mendukung password ter-hash (password_hash) maupun plain text agar fleksibel.
 */
function loginAdmin(mysqli $conn, string $username, string $password): array
{
    $username = trim($username);

    if ($username === '' || $password === '') {
        return ['ok' => false, 'error' => 'Username dan password wajib diisi.'];
    }

    $stmt = mysqli_prepare($conn, 'SELECT id_admin, username, password, nama_lengkap FROM admin WHERE username = ? LIMIT 1');
    if (!$stmt) {
        return ['ok' => false, 'error' => 'Gagal menyiapkan query login.'];
    }

    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin  = $result ? mysqli_fetch_assoc($result) : null;
    mysqli_stmt_close($stmt);

    if (!$admin) {
        return ['ok' => false, 'error' => 'Username atau password salah.'];
    }

    $storedPassword = (string) $admin['password'];
    $isValid = password_verify($password, $storedPassword) || hash_equals($storedPassword, $password);

    if (!$isValid) {
        return ['ok' => false, 'error' => 'Username atau password salah.'];
    }

    session_regenerate_id(true);
    $_SESSION['admin_id']       = (int) $admin['id_admin'];
    $_SESSION['admin_username'] = (string) $admin['username'];
    $_SESSION['admin_nama']     = (string) $admin['nama_lengkap'];

    return ['ok' => true];
}

/**
 * Hapus session admin (logout).
 */
function logoutAdmin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}
