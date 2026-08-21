<?php
session_start();
require_once '../config/database.php';

// Proteksi: Pastikan hanya admin yang login yang bisa akses proses ini
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 1. PROSES TAMBAH KATEGORI
if (isset($_POST['tambah'])) {
    $nama_kategori = trim($_POST['nama_kategori']);

    if (!empty($nama_kategori)) {
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (:nama_kategori)");
        $stmt->execute(['nama_kategori' => $nama_kategori]);
        header("Location: ../views/master/kategori.php?msg=Kategori berhasil ditambahkan");
        exit;
    } else {
        header("Location: ../views/master/kategori.php?err=Nama kategori tidak boleh kosong");
        exit;
    }
}

// 2. PROSES EDIT KATEGORI
if (isset($_POST['edit'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = trim($_POST['nama_kategori']);

    if (!empty($id_kategori) && !empty($nama_kategori)) {
        $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = :nama_kategori WHERE id_kategori = :id_kategori");
        $stmt->execute([
            'nama_kategori' => $nama_kategori,
            'id_kategori' => $id_kategori
        ]);
        header("Location: ../views/master/kategori.php?msg=Kategori berhasil diubah");
        exit;
    } else {
        header("Location: ../views/master/kategori.php?err=Data tidak valid");
        exit;
    }
}

// 3. PROSES HAPUS KATEGORI
if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $id_kategori = $_GET['id'];

    if (!empty($id_kategori)) {
        try {
            $stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = :id_kategori");
            $stmt->execute(['id_kategori' => $id_kategori]);
            header("Location: ../views/master/kategori.php?msg=Kategori berhasil dihapus");
            exit;
        } catch (PDOException $e) {
            // Antisipasi jika kategori gagal dihapus karena masih terikat dengan produk (Foreign Key constraint)
            header("Location: ../views/master/kategori.php?err=Kategori gagal dihapus karena masih digunakan oleh produk!");
            exit;
        }
    }
}

// Jika nyasar ke file ini tanpa aksi, kembalikan ke halaman utama kategori
header("Location: ../views/master/kategori.php");
exit;
?>