<?php
session_start();
require 'functions.php';

$message = "";

if (isset($_POST["register"])) {
    if (registrasi($_POST) > 0) {
        // Simpan pesan sukses ke session
        $_SESSION['success_message'] = "Registrasi berhasil! Silakan login.";
        header("Location: login.php");
        exit;
    } else {
        $message = "Registrasi akun gagal: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
    <div class="header">
        <a href="index.php" class="back-btn">&larr;</a>
        <h1>Registrasi</h1>
    </div>


        <?php if ($message): ?>
            <p style="color: red; text-align:center; margin-bottom: 15px;">
                <?= htmlspecialchars($message); ?>
            </p>
        <?php endif; ?>

        <form action="" method="post">
            <ul>
                <li>
                    <label for="username">Username :</label>
                    <input type="text" name="username" id="username" required>
                </li>
                <li>
                    <label for="password">Password :</label>
                    <input type="password" name="password" id="password" required>
                </li>
                <li>
                    <label for="password2">Konfirmasi Password :</label>
                    <input type="password" name="password2" id="password2" required>
                </li>
                <li>
                    <input type="submit" name="register" value="Daftar">
                </li>
            </ul>
        </form>

        <p class="register-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</body>

</html>