<?php
session_start();

if (isset($_SESSION['id_login'], $_SESSION['username'])) {
    header('Location: index.php');
    exit;
}

require 'koneksi.php';

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $username = is_string($usernameInput) ? trim($usernameInput) : '';

    if ($username === '' || !is_string($password) || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = mysqli_prepare(
            $koneksi,
            'SELECT id_login, username, password_hash
             FROM login
             WHERE username = ?
             LIMIT 1'
        );
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $hasil = mysqli_stmt_get_result($stmt);
        $akun = mysqli_fetch_assoc($hasil);
        mysqli_stmt_close($stmt);

        if ($akun && password_verify($password, $akun['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['id_login'] = (int) $akun['id_login'];
            $_SESSION['username'] = $akun['username'];
            header('Location: index.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}
?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login</title>
        <style>
            * { box-sizing: border-box; }
            body {
                display: grid;
                min-height: 100vh;
                margin: 0;
                padding: 24px;
                place-items: center;
                background: #f3f5f9;
                color: #242424;
                font-family: Arial, Helvetica, sans-serif;
            }
            .login-card {
                width: min(100%, 560px);
                padding: 36px;
                border-radius: 12px;
                background: #fff;
                box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
            }
            h1 { margin: 0 0 28px; font-size: 32px; }
            label { display: block; margin: 0 0 8px; font-weight: 700; }
            input {
                width: 100%;
                margin: 0 0 22px;
                padding: 12px;
                border: 1px solid #ccc;
                border-radius: 6px;
                font: inherit;
            }
            input:focus { border-color: #3498db; outline: 2px solid #d8efff; }
            button {
                width: 100%;
                padding: 13px;
                border: 0;
                border-radius: 5px;
                background: #3498db;
                color: #fff;
                font: inherit;
                cursor: pointer;
            }
            button:hover { background: #2787c5; }
            .error {
                margin: 0 0 16px;
                padding: 12px;
                border-radius: 6px;
                background: #fef2f2;
                color: #b91c1c;
            }
            @media (max-width: 480px) { .login-card { padding: 26px 20px; } }
        </style>
    </head>
    <body>
        <main class="login-card">
            <h1>Login</h1>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= e($error) ?></p>
            <?php endif; ?>
            <form method="post">
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    type="text"
                    maxlength="50"
                    autocomplete="username"
                    value="<?= e($username) ?>"
                    required
                    autofocus
                >

                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit">Masuk</button>
            </form>
        </main>
    </body>
</html>
