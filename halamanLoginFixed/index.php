<?php
session_start();
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM users WHERE username = :username";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['username' => $username]);

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $username;
                $_SESSION['user_id'] = $user['id'];

                if (!empty($_POST['remember'])) {
                    setcookie('username', $username, time() + (30 * 24 * 60 * 60), '/');
                }

                header("Location: ../halamanHomepageFixed/index.php");
                exit();
            } else {
                $error_message = "Password salah. Silakan coba lagi.";
            }
        } else {
            $error_message = "Username tidak ditemukan. <a href='register.php'>Daftar sekarang</a>";
        }
    } else {
        $error_message = "Harap isi semua field.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>

<div class="header">
    <h1>GK1</h1>
    <h3>Gudang Kelompok 1</h3>
</div>

<div class="container">
    <h2>Login ke Gudang Kelompok 1</h2>

    <?php if (isset($error_message)): ?>
        <div class="error-message"><?= $error_message; ?></div>
    <?php endif; ?>

    <div class="login">
        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="remember"> Remember Me
                </label>
            </div>

            <div class="form-group">
                <button type="submit" class="login-button">Login</button>
            </div>
        </form>
    </div>

    <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
</div>

</body>
</html>
