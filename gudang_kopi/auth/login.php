<?php
session_start();
// Jika sudah login, tendang langsung ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: ../views/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gudang Biji Kopi JeWePe</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

<div class="login-wrapper">
    
    <div class="login-left">
        <div class="login-box">
            
            <div class="brand-header">
                <i class="fas fa-th-large"></i> Inventori Gudang Kopi JWP
            </div>
            
            <h2>Login Admin</h2>
            <div class="subtitle">
                Masuk untuk mengelola pencatatan stok barang keluar masuk Gudang Kopi JWP.
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <form action="../proses/p_login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username / Email</label>
                    <input type="text" name="username" id="username" required placeholder="Masukkan username admin" autocomplete="off">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" required placeholder="Masukkan password">
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="login-footer">
                Sistem Pencatatan Keluar Masuk Barang
            </div>
            
        </div>
    </div>

    <div class="login-right">
        </div>

</div>

</body>
</html>