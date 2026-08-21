<?php
require_once '../../config/database.php';
include_once '../../includes/header.php';
include_once '../../includes/sidebar.php';

// Ambil data barang gabung (JOIN) dengan kategori untuk nama kategorinya
$query_barang = "SELECT product.*, kategori.nama_kategori 
                 FROM product 
                 LEFT JOIN kategori ON product.id_kategori = kategori.id_kategori 
                 ORDER BY product.id_product DESC";
$stmt_barang = $pdo->query($query_barang);
$semua_barang = $stmt_barang->fetchAll();

// Ambil semua kategori untuk pilihan di Dropdown Form
$kategori_list = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori ASC")->fetchAll();

// Inisialisasi variabel untuk mode Edit atau Detail
$mode_barang = null;
if (isset($_GET['page']) && ($_GET['page'] === 'edit' || $_GET['page'] === 'detail')) {
    $id = $_GET['id'];
    $stmt_select = $pdo->prepare("SELECT product.*, kategori.nama_kategori FROM product LEFT JOIN kategori ON product.id_kategori = kategori.id_kategori WHERE id_product = :id");
    $stmt_select->execute(['id' => $id]);
    $mode_barang = $stmt_select->fetch();
}
?>

<script>
    document.getElementById('menu-barang').classList.add('active');
</script>

<h2>Kelola Daftar Biji Kopi (Barang)</h2>
<p style="margin-bottom: 20px; color: #666;">Daftarkan nama varietas atau produk biji kopi baru sebelum mencatat transaksi keluar masuk.</p>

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

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start;">

    <div class="table-container">
        <h2>Daftar Stok Produk Gudang</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th style="text-align: center; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($semua_barang) > 0): ?>
                    <?php foreach ($semua_barang as $brg): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($brg['nama_produk']); ?></strong></td>
                            <td><?= htmlspecialchars($brg['nama_kategori'] ?? 'Tanpa Kategori'); ?></td>
                            <td>
                                <?php if ($brg['stok'] == 0): ?>
                                    <!-- <span style="color: #842029; font-weight: bold; background: #f8d7da; padding: 2px 6px; border-radius: 4px;"> -->
                                    <?= $brg['stok']; ?>
                                    </span>

                                <?php elseif ($brg['stok'] <= 5): ?>
                                    <!-- <span style="color: #7c2d12; font-weight: bold; background: #fed7aa; padding: 2px 6px; border-radius: 4px;"> -->
                                    <?= $brg['stok']; ?>
                                    </span>

                                <?php elseif ($brg['stok'] < 10): ?>
                                    <!-- <span style="color: #854d0e; font-weight: bold; background: #fef08a; padding: 2px 6px; border-radius: 4px;"> -->
                                    <?= $brg['stok']; ?>
                                    </span>

                                <?php else: ?>
                                    <!-- <span style="color: #166534; font-weight: bold; background: #dcfce7; padding: 2px 6px; border-radius: 4px;"> -->
                                    <?= $brg['stok']; ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                if ($brg['stok'] > 5) {
                                    $status = 'Tersedia';
                                    $badge = 'success';
                                } elseif ($brg['stok'] < 5) {
                                    $status = 'Tidak Tersedia';
                                    $badge = 'danger';
                                } else { // stok == 5
                                    $status = 'Warning';
                                    $badge = 'warning';
                                }
                                ?>

                                <span class="badge <?= $badge; ?>">
                                    <?= $status; ?>
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <a href="barang.php?page=detail&id=<?= $brg['id_product']; ?>" style="background:#457b9d; color:white; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Detail</a> |
                                <a href="barang.php?page=edit&id=<?= $brg['id_product']; ?>" style="background:#e9c46a; color:#333; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Edit</a> |
                                <a href="../../proses/p_barang.php?action=hapus&id=<?= $brg['id_product']; ?>" onclick="return confirm('Hapus produk ini? Seluruh riwayat transaksi terkait produk ini akan ikut terhapus.')" style="background:#e63946; color:white; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#999;">Belum ada produk terdaftar. Silakan tambah di form kanan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-container" style="border-top: 4px solid #d4a373;">

        <?php if (isset($_GET['page']) && $_GET['page'] === 'edit' && $mode_barang): ?>
            <h2>Edit Produk</h2>
            <form action="../../proses/p_barang.php" method="POST" style="margin-top:15px;">
                <input type="hidden" name="id_product" value="<?= $mode_barang['id_product']; ?>">

                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Produk</label>
                    <input type="text" name="nama_produk" value="<?= htmlspecialchars($mode_barang['nama_produk']); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Kategori</label>
                    <select name="id_kategori" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                        <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?= $kat['id_kategori']; ?>" <?= $kat['id_kategori'] == $mode_barang['id_kategori'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($kat['nama_kategori']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" name="edit" style="background:#e9c46a; color:#333; padding:8px 12px; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">Simpan Perubahan</button>
                <a href="barang.php" style="display:inline-block; margin-left:10px; color:#666; text-decoration:none;">Batal</a>
            </form>

        <?php elseif (isset($_GET['page']) && $_GET['page'] === 'detail' && $mode_barang): ?>
            <h2>Detail Informasi Produk</h2>
            <div style="margin-top: 15px; padding: 12px; background: #f8f9fa; border-radius: 4px; line-height: 1.8;">
                <p><strong>ID Produk:</strong> P-<?= $mode_barang['id_product']; ?></p>
                <p><strong>Nama Produk:</strong> <?= htmlspecialchars($mode_barang['nama_produk']); ?></p>
                <p><strong>Kategori:</strong> <?= htmlspecialchars($mode_barang['nama_kategori'] ?? 'Tanpa Kategori'); ?></p>
                <p><strong>Stok Saat Ini:</strong> <?= $mode_barang['stok']; ?> Qty</p>
                <?php
                if ($mode_barang['stok'] == 0) {
                    $status = 'Tidak Tersedia';
                    $badge = 'danger';
                } elseif ($mode_barang['stok'] >= 1 && $mode_barang['stok'] <= 5) {
                    $status = 'Terbatas';
                    $badge = 'danger';
                } elseif ($mode_barang['stok'] < 10) {
                    $status = 'Menipis';
                    $badge = 'warning';
                } else {
                    $status = 'Tersedia';
                    $badge = 'success';
                }
                ?>

                <p><strong>Status Ketersediaan:</strong>
                    <span class="badge <?= $badge; ?>">
                        <?= $status; ?>
                    </span>
                </p>
            </div>
            <div style="margin-top:15px;">
                <a href="barang.php" style="background:#5c3c13; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:14px;">Kembali</a>
            </div>

        <?php else: ?>
            <h2>Daftarkan Biji Kopi Baru</h2>
            <form action="../../proses/p_barang.php" method="POST" style="margin-top:15px;">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Produk</label>
                    <input type="text" name="nama_produk" placeholder="Contoh: Aceh Gayo Wine Process" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Kategori</label>
                    <select name="id_kategori" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori_list as $kat): ?>
                            <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <p style="font-size: 11px; color: #777; margin-bottom: 15px;">*Produk baru didaftarkan dengan nilai stok awal default 0. Silakan input stok melalui menu Persediaan Barang Masuk.</p>

                <button type="submit" name="tambah" style="background:#5c3c13; color:white; padding:8px 12px; border:none; border-radius:4px; cursor:pointer;">Daftarkan</button>
            </form>
        <?php endif; ?>

    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>