<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['update_profil'])) {
    $id_user        = $_SESSION['id_user']; // Ambil ID dari session user yang sedang aktif
    $nama_lengkap   = trim($_POST['nama_lengkap']);
    $email          = trim($_POST['email']);
    $password_baru  = trim($_POST['password_baru']);

    if (!empty($nama_lengkap) && !empty($email)) {
        try {
            if (!empty($password_baru)) {
                // Jika password baru diisi, enkripsi dengan MD5 dan update semua data
                $password_md5 = md5($password_baru);
                $stmt = $pdo->prepare("UPDATE user SET nama_lengkap = :nama_lengkap, email = :email, password = :password WHERE id_user = :id_user");
                $stmt->execute([
                    'nama_lengkap' => $nama_lengkap,
                    'email'        => $email,
                    'password'     => $password_md5,
                    'id_user'      => $id_user
                ]);
            } else {
                // Jika password baru kosong, update nama dan email saja
                $stmt = $pdo->prepare("UPDATE user SET nama_lengkap = :nama_lengkap, email = :email WHERE id_user = :id_user");
                $stmt->execute([
                    'nama_lengkap' => $nama_lengkap,
                    'email'        => $email,
                    'id_user'      => $id_user
                ]);
            }

            // PERBARUI DATA SESSION AKTIF agar perubahan langsung terlihat di Topbar Header secara realtime
            $_SESSION['nama_lengkap'] = $nama_lengkap;

            header("Location: ../views/profil.php?msg=Profil dan password Anda berhasil diperbarui.");
            exit;
        } catch (PDOException $e) {
            header("Location: ../views/profil.php?err=Gagal memperbarui profil. Email mungkin sudah terdaftar.");
            exit;
        }
    } else {
        header("Location: ../views/profil.php?err=Nama Lengkap dan Email tidak boleh kosong.");
        exit;
    }
}

header("Location: ../views/profil.php");
exit;
?>