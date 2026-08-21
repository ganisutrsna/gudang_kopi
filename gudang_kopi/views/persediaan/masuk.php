<?php
require_once '../../config/database.php';
include_once '../../includes/header.php';
include_once '../../includes/sidebar.php';

// Ambil riwayat khusus transaksi 'Masuk'
$query_history = "SELECT t.*, p.nama_produk, u.nama_lengkap 
                  FROM transaction t
                  JOIN product p ON t.id_product = p.id_product
                  LEFT JOIN user u ON t.id_user = u.id_user
                  WHERE t.jenis_transaksi = 'Masuk'
                  ORDER BY t.id_transaksi DESC";
$riwayat_masuk = $pdo->query($query_history)->fetchAll();

// Ambil semua produk untuk pilihan di form dropdown
$produk_list = $pdo->query("SELECT id_product, nama_produk, stok FROM product ORDER BY nama_produk ASC")->fetchAll();
?>

<script>document.getElementById('menu-masuk').classList.add('active');</script>

<h2>Transaksi Biji Kopi Masuk (Restock)</h2>
<p style="margin-bottom: 20px; color: #666;">Catat pasokan biji kopi mentah (green beans) atau roasted beans yang baru masuk ke gudang.</p>

<?php if (isset($_GET['msg'])): ?>
    <div style="background: #d1e7dd; color: #0f5132; padding: 12px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #badbcc;">
        <?= htmlspecialchars($_GET['msg']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_GET['err'])): ?>
    <div style="background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
        <?= htmlspecialchars($_GET['err']); ?>
    </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 20px; align-items: start;">
    
    <div class="table-container" style="border-top: 4px solid #2a9d8f;">
        <h2>Form Barang Masuk</h2>
        <form action="../../proses/p_transaksi.php" method="POST" style="margin-top: 15px;">
            <input type="hidden" name="jenis_transaksi" value="Masuk">
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Pilih Produk Kopi</label>
                <select name="id_product" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                    <option value="">-- Pilih Biji Kopi --</option>
                    <?php foreach ($produk_list as $prod): ?>
                        <option value="<?= $prod['id_product']; ?>"><?= htmlspecialchars($prod['nama_produk']); ?> (Stok saat ini: <?= $prod['stok']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Jumlah Masuk (Qty)</label>
                <input type="number" name="jumlah" min="1" required placeholder="Contoh: 50" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Tanggal Masuk</label>
                <input type="date" name="tanggal_transaksi" value="<?= date('Y-m-d'); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold;">Keterangan / Sumber</label>
                <textarea name="keterangan" rows="3" placeholder="Contoh: Kiriman Petani Kintamani" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; resize:none;"></textarea>
            </div>

            <button type="submit" style="background:#2a9d8f; color:white; padding:10px 15px; border:none; border-radius:4px; cursor:pointer; font-weight:bold; width:100%;">Simpan Barang Masuk</button>
        </form>
    </div>

    <div class="table-container">
        <h2>Riwayat Pasokan Masuk Terakhir</h2>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Oleh</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat_masuk) > 0): ?>
                    <?php foreach ($riwayat_masuk as $row): ?>
                    <tr>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])); ?></td>
                        <td><strong><?= htmlspecialchars($row['nama_produk']); ?></strong></td>
                        <td style="color:#2a9d8f; font-weight:bold;">+<?= $row['jumlah']; ?></td>
                        <td style="font-size:13px; color:#555;"><?= htmlspecialchars($row['keterangan'] ?: '-'); ?></td>
                        <td style="font-size:12px; color:#777;"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; color:#999;">Belum ada log barang masuk.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>