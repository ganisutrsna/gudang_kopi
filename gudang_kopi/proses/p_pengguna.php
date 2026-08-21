<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 1. PROSES TAMBAH PENGGUNA
if (isset($_POST['tambah'])) {
    $username     = trim($_POST['username']);
    $password     = trim($_POST['password']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email        = trim($_POST['email']);

    if (!empty($username) && !empty($password) && !empty($nama_lengkap) && !empty($email)) {
        // MENGGUNAKAN MD5 UNTUK ENKRIPSI
        $password_md5 = md5($password);

        try {
            $stmt = $pdo->prepare("INSERT INTO user (username, password, nama_lengkap, email) VALUES (:username, :password, :nama_lengkap, :email)");
            $stmt->execute([
                'username'     => $username,
                'password'     => $password_md5,
                'nama_lengkap' => $nama_lengkap,
                'email'        => $email
            ]);
            header("Location: ../views/master/pengguna.php?msg=Pengguna baru berhasil ditambahkan.");
            exit;
        } catch (PDOException $e) {
            header("Location: ../views/master/pengguna.php?err=Username sudah digunakan! Gunakan username lain.");
            exit;
        }
    } else {
        header("Location: ../views/master/pengguna.php?err=Semua field wajib diisi.");
        exit;
    }
}

// 2. PROSES EDIT PENGGUNA
if (isset($_POST['edit'])) {
    $id_user      = $_POST['id_user'];
    $username     = trim($_POST['username']);
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email        = trim($_POST['email']);
    $password_baru= trim($_POST['password_baru']);

    if (!empty($id_user) && !empty($username) && !empty($nama_lengkap) && !empty($email)) {
        try {
            if (!empty($password_baru)) {
                // Jika password baru diisi, ikut diupdate dengan enkripsi MD5
                $password_md5 = md5($password_baru);
                $stmt = $pdo->prepare("UPDATE user SET username = :username, password = :password, nama_lengkap = :nama_lengkap, email = :email WHERE id_user = :id_user");
                $stmt->execute([
                    'username'     => $username,
                    'password'     => $password_md5,
                    'nama_lengkap' => $nama_lengkap,
                    'email'        => $email,
                    'id_user'      => $id_user
                ]);
            } else {
                // Jika password baru dikosongkan, update data lainnya saja
                $stmt = $pdo->prepare("UPDATE user SET username = :username, nama_lengkap = :nama_lengkap, email = :email WHERE id_user = :id_user");
                $stmt->execute([
                    'username'     => $username,
                    'nama_lengkap' => $nama_lengkap,
                    'email'        => $email,
                    'id_user'      => $id_user
                ]);
            }
            
            // Jika mengedit akun diri sendiri, update juga sessionnya agar nama di topbar berubah otomatis
            if ($id_user == $_SESSION['id_user']) {
                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $_SESSION['username'] = $username;
            }

            header("Location: ../views/master/pengguna.php?msg=Data pengguna berhasil diperbarui.");
            exit;
        } catch (PDOException $e) {
            header("Location: ../views/master/pengguna.php?err=Username sudah terpakai.");
            exit;
        }
    }
}

// 3. PROSES HAPUS PENGGUNA
if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $id_user = $_GET['id'];

    // Validasi: Cegah admin menghapus akunnya sendiri yang sedang login
    if ($id_user == $_SESSION['id_user']) {
        header("Location: ../views/master/pengguna.php?err=Ditolak! Anda tidak bisa menghapus akun Anda sendiri yang sedang aktif.");
        exit;
    }

    if (!empty($id_user)) {
        $stmt = $pdo->prepare("DELETE FROM user WHERE id_user = :id_user");
        $stmt->execute(['id_user' => $id_user]);
        header("Location: ../views/master/pengguna.php?msg=Pengguna berhasil dihapus.");
        exit;
    }
}

header("Location: ../views/master/pengguna.php");
exit;
?>