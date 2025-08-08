<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: admin.php"); // Redirect ke halaman admin jika sudah login
    exit;
}

if (isset($_POST['login'])) {
    // Lakukan validasi login di sini, misalnya dengan menghubungkan ke database dan memeriksa username dan password
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Contoh validasi sederhana
    if ($username == 'admin' && $password == 'password') {
        $_SESSION['username'] = $username;
        header("Location: admin.php"); // Redirect ke halaman admin jika login berhasil
        exit;
    } else {
        $error = "Username atau password salah"; // Tampilkan pesan error jika login gagal
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <!-- Tambahkan link CSS atau Bootstrap jika diperlukan -->
</head>

<body>
    <div class="container">
        <h1>Login</h1>
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary" name="login">Login</button>
        </form>
    </div>
</body>

</html>
