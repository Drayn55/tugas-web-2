<?php
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/components.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error    = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username      = trim((string) ($_POST['username'] ?? ''));
    $inputPassword = (string) ($_POST['password'] ?? '');

    try {
        require_once __DIR__ . '/config/koneksi.php';
        $result = loginAdmin($conn, $username, $inputPassword);
        if ($result['ok']) {
            header('Location: index.php');
            exit;
        }
        $error = $result['error'];
    } catch (Throwable $e) {
        $error = 'Koneksi database gagal: ' . $e->getMessage();
    }
}

$loggedOut = isset($_GET['logged_out']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin – STARKIT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/variables.css">
    <link rel="stylesheet" href="assets/css/layout.css">
    <link rel="stylesheet" href="assets/css/components.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <style>
        .login-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: var(--bg);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
        }
        .login-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .login-brand .logo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--accent);
            color: #fff;
            font-weight: 700;
            display: grid;
            place-items: center;
            font-size: 18px;
        }
        .login-brand h1 {
            font-size: 18px;
            margin: 0;
        }
        .login-brand p {
            font-size: 13px;
            color: var(--muted);
            margin: 2px 0 0;
        }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="card login-card">
        <div class="login-brand">
            <div class="logo">S</div>
            <div>
                <h1>Login Admin</h1>
                <p>Masuk untuk melanjutkan ke aplikasi</p>
            </div>
        </div>

        <?php if ($loggedOut): ?>
            <?= alertBox('Anda berhasil logout.', 'success') ?>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <?= alertBox($error, 'danger') ?>
        <?php endif; ?>

        <form method="POST" action="login.php" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    value="<?= e($username) ?>"
                    placeholder="Masukkan username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>
    </div>
</div>

</body>
</html>
