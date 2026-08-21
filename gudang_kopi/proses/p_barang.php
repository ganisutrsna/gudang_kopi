<?php
session_start();
require_once '../config/database.php';

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 1. PROSES TAMBAH BARANG
if (isset($_POST['tambah'])) {
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = trim($_POST['nama_produk']);
    // Stok awal diset 0 saat barang baru didaftarkan, perubahan stok wajib lewat modul transaksi masuk/keluar

    if (!empty($id_kategori) && !empty($nama_produk)) {
        $stmt = $pdo->prepare("INSERT INTO product (id_kategori, nama_produk, stok) VALUES (:id_kategori, :nama_produk, 0)");
        $stmt->execute([
            'id_kategori' => $id_kategori,
            'nama_produk' => $nama_produk
        ]);
        header("Location: ../views/master/barang.php?msg=Barang berhasil didaftarkan");
        exit;
    } else {
        header("Location: ../views/master/barang.php?err=Semua data wajib diisi");
        exit;
    }
}

// 2. PROSES EDIT BARANG
if (isset($_POST['edit'])) {
    $id_product = $_POST['id_product'];
    $id_kategori = $_POST['id_kategori'];
    $nama_produk = trim($_POST['nama_produk']);

    if (!empty($id_product) && !empty($id_kategori) && !empty($nama_produk)) {
        $stmt = $pdo->prepare("UPDATE product SET id_kategori = :id_kategori, nama_produk = :nama_produk WHERE id_product = :id_product");
        $stmt->execute([
            'id_kategori' => $id_kategori,
            'nama_produk' => $nama_produk,
            'id_product' => $id_product
        ]);
        header("Location: ../views/master/barang.php?msg=Data barang berhasil diperbarui");
        exit;
    } else {
        header("Location: ../views/master/barang.php?err=Data tidak valid");
        exit;
    }
}

// 3. PROSES HAPUS BARANG
if (isset($_GET['action']) && $_GET['action'] === 'hapus') {
    $id_product = $_GET['id'];

    if (!empty($id_product)) {
        $stmt = $pdo->prepare("DELETE FROM product WHERE id_product = :id_product");
        $stmt->execute(['id_product' => $id_product]);
        header("Location: ../views/master/barang.php?msg=Barang berhasil dihapus");
        exit;
    }
}

header("Location: ../views/master/barang.php");
exit;
?>