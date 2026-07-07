<?php
session_start();
require_once 'config/koneksi.php';

if(isset($_SESSION['admin_id'])) {
    header("Location: admin/index.php");
    exit;
}

$error = '';

if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username'");
    
    if(mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if(password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_nama'] = $row['nama_lengkap'];
            header("Location: admin/index.php");
            exit;
        } else {
            $error = 'Password salah!';
        }
    } else {
        $error = 'Username tidak ditemukan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - DarahPeduli</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            display: flex;
            align-items: center;
            padding-top: 40px;
            padding-bottom: 40px;
            background-color: var(--bg-gray);
            height: 100vh;
        }
        .form-signin {
            width: 100%;
            max-width: 400px;
            padding: 15px;
            margin: auto;
        }
    </style>
</head>
<body class="text-center">

<main class="form-signin">
    <div class="clay-card">
        <a href="index.php" class="text-decoration-none text-dark d-block mb-4">
            <i class="fa-solid fa-droplet text-red fa-3x mb-3"></i>
            <h3 class="h3 mb-3 fw-bold text-red">DarahPeduli</h3>
        </a>
        
        <?php if($error != '') { ?>
            <div class="alert alert-danger" role="alert">
                <?= $error; ?>
            </div>
        <?php } ?>

        <form action="" method="POST">
            <h5 class="h5 mb-4 fw-normal">Silakan Login Admin</h5>

            <div class="mb-3 text-start">
                <label for="username" class="form-label fw-bold small">Username</label>
                <input type="text" class="clay-input" id="username" name="username" required autofocus>
            </div>

            <div class="mb-4 text-start">
                <label for="password" class="form-label fw-bold small">Password</label>
                <input type="password" class="clay-input" id="password" name="password" required>
            </div>

            <button class="w-100 btn clay-btn-primary mb-3" type="submit" name="login">Login</button>
            <a href="index.php" class="w-100 btn clay-btn-green text-decoration-none">Kembali ke Beranda</a>
            <p class="mt-4 mb-0 text-muted">&copy; <?= date('Y'); ?></p>
        </form>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
