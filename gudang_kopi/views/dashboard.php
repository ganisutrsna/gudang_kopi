<?php
require_once '../config/database.php';
include_once '../includes/header.php';
include_once '../includes/sidebar.php';

// 1. Hitung Total Jenis Barang
$stmt = $pdo->query("SELECT COUNT(*) AS total_barang FROM product");
$total_barang = $stmt->fetch()['total_barang'];

// 2. Hitung Total Stok Masuk
$stmt = $pdo->query("SELECT SUM(jumlah) AS total_masuk FROM transaction WHERE jenis_transaksi = 'Masuk'");
$total_masuk = $stmt->fetch()['total_masuk'] ?? 0;

// 3. Hitung Total Stok Keluar
$stmt = $pdo->query("SELECT SUM(jumlah) AS total_keluar FROM transaction WHERE jenis_transaksi = 'Keluar'");
$total_keluar = $stmt->fetch()['total_keluar'] ?? 0;

// 4. Hitung Jumlah Produk dengan Stok Terendah (< 10)
$stmt = $pdo->query("SELECT COUNT(*) AS stok_kritis FROM product WHERE stok < 10");
$stok_kritis = $stmt->fetch()['stok_kritis'];

// 5. Ambil Nilai Stok Tertinggi Saat Ini
$stmt = $pdo->query("
    SELECT nama_produk, stok
    FROM product
    ORDER BY stok DESC
    LIMIT 1
");

$data_stok_tertinggi = $stmt->fetch();

$nama_produk_tertinggi = $data_stok_tertinggi['nama_produk'] ?? '-';
$stok_tertinggi = $data_stok_tertinggi['stok'] ?? 0;

// 6. Ambil 5 Produk dengan Stok Terendah
$stmt_low = $pdo->query("SELECT nama_produk, stok FROM product ORDER BY stok ASC LIMIT 5");
$low_stock_products = $stmt_low->fetchAll();

// 7. Ambil 5 Produk dengan Stok Tertinggi
$stmt_high = $pdo->query("SELECT nama_produk, stok FROM product ORDER BY stok DESC LIMIT 5");
$high_stock_products = $stmt_high->fetchAll();
?>

<link rel="stylesheet" href="/gudang_kopi/assets/css/dashboard.css">
<link rel="stylesheet" href="/gudang_kopi/assets/css/dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<script>
    document.getElementById('menu-dashboard').classList.add('active');
</script>

<h2>Dashboard Analisis Gudang</h2>
<p style="margin-bottom: 20px; color: var(--text-muted); font-size: 14px;">Ringkasan dan indikator persediaan barang masuk serta distribusi keluar gudang biji kopi.</p>

<div class="grid-cards">
    <div class="card">
        <h3>Total Ragam Produk</h3>
        <div class="value"><?= $total_barang; ?> <span>Item</span></div>
    </div>
    <div class="card stok-masuk">
        <h3>Total Stok Masuk</h3>
        <div class="value" style="color: var(--success);"><?= $total_masuk; ?> <span>Qty</span></div>
    </div>
    <div class="card stok-keluar">
        <h3>Total Stok Keluar</h3>
        <div class="value" style="color: var(--warning);"><?= $total_keluar; ?> <span>Qty</span></div>
    </div>
    <div class="card stok-kritis">
        <h3>Stok Terbatas (&lt; 10)</h3>
        <div class="value" style="color: var(--danger);"><?= $stok_kritis; ?> <span>Item</span></div>
    </div>
    <!-- OUTPUT fungsi tampil nama produk & stok tertinggi -->
    <div class="card stok-tertinggi">
        <h3>Stok Biji Tertinggi</h3>

        <div style="font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">
            <?= htmlspecialchars($nama_produk_tertinggi); ?>
        </div>

        <div class="value" style="color: #8e44ad;">
            <?= $stok_tertinggi; ?> <span>Qty</span>
        </div>
    </div>
</div>

<div class="dashboard-tables-layout">

    <div class="table-container">
        <h2><i class="fa-solid fa-circle-exclamation"></i> 5 Stok Biji Kopi Terendah</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Sisa Stok</th>
                    <th style="width: 120px; text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($low_stock_products) > 0): ?>
                    <?php foreach ($low_stock_products as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['nama_produk']); ?></strong></td>
                            <td><?= $row['stok']; ?> Qty</td>
                            <td style="text-align: center;">
                                <span class="badge <?= $row['stok'] < 10 ? 'danger' : 'success'; ?>">
                                    <?= $row['stok'] < 10 ? 'Perlu Restock' : 'Aman'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center; color: var(--text-muted);">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-container">
        <h2><i class="fa-solid fa-cubes"></i> 5 Stok Biji Kopi Tertinggi</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Jumlah Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($high_stock_products) > 0): ?>
                    <?php foreach ($high_stock_products as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['nama_produk']); ?></strong></td>
                            <td><span style="color: #8e44ad; font-weight: bold;"><?= $row['stok']; ?></span> Qty</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2" style="text-align:center; color: var(--text-muted);">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?php include_once '../includes/footer.php'; ?>