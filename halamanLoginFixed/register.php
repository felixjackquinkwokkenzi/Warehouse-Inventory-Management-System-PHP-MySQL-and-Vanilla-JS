<?php
session_start();
include '../koneksi.php';

if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        if (strlen($password) >= 6) {
            $query = "SELECT COUNT(*) FROM users WHERE username = :username";
            $stmt = $pdo->prepare($query);
            $stmt->execute(['username' => $username]);

            if ($stmt->fetchColumn() == 0) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $query = "INSERT INTO users (username, password) VALUES (:username, :password)";
                $stmt = $pdo->prepare($query);
                $stmt->execute(['username' => $username, 'password' => $hashed_password]);

                $_SESSION['username'] = $username;

                header("Location: index.php");
                exit();
            } else {
                $error = "Username sudah terdaftar.";
            }
        } else {
            $error = "Password harus minimal 6 karakter.";
        }
    } else {
        $error = "Harap isi semua field.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Gudang Kelompok 1</title>
    <link rel="stylesheet" href="Assets/style.css">
</head>
<body>

<div class="header">
    <h1>GK1</h1>
    <h3>Gudang Kelompok 1</h3>
</div>

<div class="container">
    <h2>Daftar Akun</h2>

    <?php if (isset($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" name="register">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="index.php">Login Sekarang</a></p>
</div>

</body>
</html>
