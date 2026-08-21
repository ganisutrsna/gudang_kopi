<?php
require_once '../../config/database.php';
include_once '../../includes/header.php';
include_once '../../includes/sidebar.php';

// Ambil tanggal hari ini sebagai default filter
$tgl_mulai = $_GET['tgl_mulai'] ?? date('Y-m-01'); // Awal bulan ini
$tgl_selesai = $_GET['tgl_selesai'] ?? date('Y-m-d'); // Hari ini

// Query dasar mengambil data mutasi barang
$query = "SELECT t.*, p.nama_produk, k.nama_kategori, u.nama_lengkap 
          FROM transaction t
          JOIN product p ON t.id_product = p.id_product
          LEFT JOIN kategori k ON p.id_kategori = k.id_kategori
          LEFT JOIN user u ON t.id_user = u.id_user
          WHERE t.tanggal_transaksi BETWEEN :tgl_mulai AND :tgl_selesai
          ORDER BY t.tanggal_transaksi DESC, t.id_transaksi DESC";

$stmt = $pdo->prepare($query);
$stmt->execute([
    'tgl_mulai' => $tgl_mulai,
    'tgl_selesai' => $tgl_selesai
]);
$data_laporan = $stmt->fetchAll();

// Hitung akumulasi ringkasan untuk periode yang difilter
$total_masuk = 0;
$total_keluar = 0;
foreach ($data_laporan as $row) {
    if ($row['jenis_transaksi'] === 'Masuk') {
        $total_masuk += $row['jumlah'];
    } else {
        $total_keluar += $row['jumlah'];
    }
}
?>

<script>document.getElementById('menu-laporan').classList.add('active');</script>

<style>
    @media print {
        body { background: #fff; color: #000; }
        .sidebar, .topbar, .filter-box, .btn-print-action, script { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
        .table-container { box-shadow: none !important; padding: 0 !important; }
        table { width: 100% !important; border: 1px solid #000; }
        table th, table td { border: 1px solid #000 !important; padding: 8px !important; }
    }
</style>

<div class="filter-box table-container" style="border-top: 4px solid #5c3c13;">
    <h2>Filter Periode Laporan Mutasi</h2>
    <form method="GET" action="" style="margin-top: 15px; display: flex; gap: 15px; align-items: flex-end;">
        <div style="flex: 1;">
            <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px;">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" value="<?= htmlspecialchars($tgl_mulai); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
        </div>
        <div style="flex: 1;">
            <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px;">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" value="<?= htmlspecialchars($tgl_selesai); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
        </div>
        <div>
            <button type="submit" style="background:#5c3c13; color:white; padding:9px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">Tampilkan</button>
            <a href="index.php" style="background:#6c757d; color:white; padding:9px 15px; text-decoration:none; border-radius:4px; font-size:14px; font-weight:bold; display:inline-block;">Reset</a>
        </div>
    </form>
</div>

<div class="table-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
        <div>
            <h1 style="color: #2c1d11; font-size: 24px;">LAPORAN MUTASI BARANG GUDANG KOPI</h1>
            <p style="color: #666; margin-top: 5px;">Periode: <strong><?= date('d/m/Y', strtotime($tgl_mulai)); ?></strong> s.d <strong><?= date('d/m/Y', strtotime($tgl_selesai)); ?></strong></p>
        </div>
        <div class="btn-print-action">
            <button onclick="window.print()" style="background:#457b9d; color:white; padding:10px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:bold; font-size:14px; display:flex; align-items:center; gap:8px;">
                 Cetak Laporan
            </button>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="background: #f8f9fa; padding: 10px 20px; border-radius: 4px; border-left: 4px solid #2a9d8f;">
            <span style="font-size: 12px; color: #666; text-transform: uppercase;">Total Biji Kopi Masuk</span>
            <div style="font-size: 18px; font-weight: bold; color: #2a9d8f;"><?= $total_masuk; ?> Qty</div>
        </div>
        <div style="background: #f8f9fa; padding: 10px 20px; border-radius: 4px; border-left: 4px solid #e76f51;">
            <span style="font-size: 12px; color: #666; text-transform: uppercase;">Total Biji Kopi Keluar</span>
            <div style="font-size: 18px; font-weight: bold; color: #e76f51;"><?= $total_keluar; ?> Qty</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">No</th>
                <th>Tanggal</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Pencatat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($data_laporan) > 0): ?>
                <?php $no = 1; foreach ($data_laporan as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_produk']); ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori'); ?></td>
                    <td>
                        <span class="badge <?= $row['jenis_transaksi'] === 'Masuk' ? 'success' : 'danger'; ?>" style="padding: 2px 6px;">
                            <?= $row['jenis_transaksi']; ?>
                        </span>
                    </td>
                    <td style="font-weight: bold; color: <?= $row['jenis_transaksi'] === 'Masuk' ? '#2a9d8f' : '#e76f51'; ?>;">
                        <?= $row['jenis_transaksi'] === 'Masuk' ? '+' : '-'; ?><?= $row['jumlah']; ?>
                    </td>
                    <td style="font-size: 13px; color: #444;"><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></td>
                    <td style="font-size: 12px; color: #666;"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center; color:#999; padding: 20px;">Tidak ada riwayat mutasi barang pada periode tanggal ini.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include_once '../../includes/footer.php'; ?>