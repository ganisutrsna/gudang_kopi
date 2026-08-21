<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        // Cari user berdasarkan username
        $stmt = $pdo->prepare("SELECT * FROM user WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        // Validasi user dan password (menggunakan password_verify)
        // MENJADI SEPERTI INI:
        if ($user && md5($password) === $user['password']) {            // Login sukses, simpan data ke session
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

            header("Location: ../views/dashboard.php");
            exit;
        } else {
            // Gagal login: username atau password salah
            header("Location: ../auth/login.php?error=Username atau password salah!");
            exit;
        }
    } else {
        header("Location: ../auth/login.php?error=Semua data harus diisi!");
        exit;
    }
} else {
    header("Location: ../auth/login.php");
    exit;
}
