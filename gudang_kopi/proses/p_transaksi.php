<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis_transaksi    = $_POST['jenis_transaksi']; // 'Masuk' atau 'Keluar'
    $id_product         = $_POST['id_product'];
    $jumlah             = intval($_POST['jumlah']);
    $tanggal_transaksi  = $_POST['tanggal_transaksi'];
    $keterangan         = trim($_POST['keterangan']);
    $id_user            = $_SESSION['id_user'];

    // Validasi input dasar
    if (empty($id_product) || $jumlah <= 0 || empty($tanggal_transaksi)) {
        header("Location: ../views/persediaan/" . ($jenis_transaksi == 'Masuk' ? 'masuk.php' : 'keluar.php') . "?err=Data transaksi tidak valid!");
        exit;
    }

    try {
        // Mulai database transaction
        $pdo->beginTransaction();

        // Ambil stok barang saat ini untuk pengecekan
        $stmt_check = $pdo->prepare("SELECT stok FROM product WHERE id_product = :id_product FOR UPDATE");
        $stmt_check->execute(['id_product' => $id_product]);
        $product = $stmt_check->fetch();

        if (!$product) {
            throw new Exception("Produk tidak ditemukan!");
        }

        $stok_sekarang = $product['stok'];

        if ($jenis_transaksi === 'Masuk') {
            // Hitung stok baru (Kebutuhan Fungsional No 6)
            $stok_baru = $stok_sekarang + $jumlah;
        } else if ($jenis_transaksi === 'Keluar') {
            // Kebutuhan Fungsional No 8: Sistem menolak jika jumlah melebihi stok tersedia
            if ($jumlah > $stok_sekarang) {
                throw new Exception("Transaksi ditolak! Jumlah pengeluaran ({$jumlah}) melebihi stok tersedia ({$stok_sekarang}).");
            }
            // Hitung stok baru (Kebutuhan Fungsional No 7)
            $stok_baru = $stok_sekarang - $jumlah;
        }

        // 1. Update stok di tabel product
        $stmt_update = $pdo->prepare("UPDATE product SET stok = :stok_baru WHERE id_product = :id_product");
        $stmt_update->execute([
            'stok_baru' => $stok_baru,
            'id_product' => $id_product
        ]);

        // 2. Simpan log ke tabel transaction
        $stmt_insert = $pdo->prepare("INSERT INTO transaction (id_product, id_user, jenis_transaksi, jumlah, tanggal_transaksi, keterangan) VALUES (:id_product, :id_user, :jenis_transaksi, :jumlah, :tanggal_transaksi, :keterangan)");
        $stmt_insert->execute([
            'id_product'        => $id_product,
            'id_user'           => $id_user,
            'jenis_transaksi'   => $jenis_transaksi,
            'jumlah'            => $jumlah,
            'tanggal_transaksi' => $tanggal_transaksi,
            'keterangan'        => $keterangan
        ]);

        // Jika semua query sukses, commit perubahan ke database
        $pdo->commit();

        header("Location: ../views/persediaan/" . ($jenis_transaksi == 'Masuk' ? 'masuk.php' : 'keluar.php') . "?msg=Transaksi Barang " . $jenis_transaksi . " berhasil dicatat.");
        exit;

    } catch (Exception $e) {
        // Jika ada error/gagalan, batalkan semua perubahan di database
        $pdo->rollBack();
        header("Location: ../views/persediaan/" . ($jenis_transaksi == 'Masuk' ? 'masuk.php' : 'keluar.php') . "?err=" . urlencode($e->getMessage()));
        exit;
    }
}

header("Location: ../views/dashboard.php");
exit;
?>