<?php
require_once '../../config/database.php';
include_once '../../includes/header.php';
include_once '../../includes/sidebar.php';

// Ambil semua data kategori untuk ditampilkan di tabel
$stmt = $pdo->query("SELECT * FROM kategori ORDER BY id_kategori DESC");
$semua_kategori = $stmt->fetchAll();

// Inisialisasi variabel untuk mode Edit atau Detail
$mode_kategori = null;
if (isset($_GET['page']) && ($_GET['page'] === 'edit' || $_GET['page'] === 'detail')) {
    $id = $_GET['id'];
    $stmt_select = $pdo->prepare("SELECT * FROM kategori WHERE id_kategori = :id");
    $stmt_select->execute(['id' => $id]);
    $mode_kategori = $stmt_select->fetch();
}
?>

<script>document.getElementById('menu-kategori').classList.add('active');</script>

<h2>Kelola Kategori Biji Kopi</h2>
<p style="margin-bottom: 20px; color: #666;">Tambahkan rumpun pemrosesan atau varietas kopi (Contoh: Arabika, Robusta, Pasca-Panen Full Wash, dll).</p>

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
        <h2>Daftar Kategori Saat Ini</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Nama Kategori</th>
                    <th style="text-align: center; width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($semua_kategori) > 0): ?>
                    <?php $no = 1; foreach ($semua_kategori as $kat): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($kat['nama_kategori']); ?></strong></td>
                        <td style="text-align: center;">
                            <a href="kategori.php?page=detail&id=<?= $kat['id_kategori']; ?>" style="background:#457b9d; color:white; padding:4px 8px; text-decoration:none; border-radius:4px; font-size:12px;">Detail</a> | 
                            <a href="kategori.php?page=edit&id=<?= $kat['id_kategori']; ?>" style="background:#e9c46a; color:#333; padding:4px 8px; text-decoration:none; border-radius:4px; font-size:12px;">Edit</a> | 
                            <a href="../../proses/p_kategori.php?action=hapus&id=<?= $kat['id_kategori']; ?>" onclick="return confirm('Hapus kategori ini? Produk dengan kategori terkait mungkin terdampak.')" style="background:#e63946; color:white; padding:4px 8px; text-decoration:none; border-radius:4px; font-size:12px;">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" style="text-align:center; color:#999;">Belum ada kategori. Silakan tambah di form kanan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="table-container" style="border-top: 4px solid #d4a373;">
        
        <?php if (isset($_GET['page']) && $_GET['page'] === 'edit' && $mode_kategori): ?>
            <h2>Edit Kategori</h2>
            <form action="../../proses/p_kategori.php" method="POST" style="margin-top:15px;">
                <input type="hidden" name="id_kategori" value="<?= $mode_kategori['id_kategori']; ?>">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="<?= htmlspecialchars($mode_kategori['nama_kategori']); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <button type="submit" name="edit" style="background:#e9c46a; color:#333; padding:8px 12px; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">Simpan Perubahan</button>
                <a href="kategori.php" style="display:inline-block; margin-left:10px; color:#666; text-decoration:none;">Batal</a>
            </form>

        <?php elseif (isset($_GET['page']) && $_GET['page'] === 'detail' && $mode_kategori): ?>
            <h2>Detail Informasi Kategori</h2>
            <div style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                <p style="margin-bottom: 8px;"><strong>ID Kategori:</strong> <?= $mode_kategori['id_kategori']; ?></p>
                <p><strong>Nama Kategori:</strong> <?= htmlspecialchars($mode_kategori['nama_kategori']); ?></p>
            </div>
            <div style="margin-top:15px;">
                <a href="kategori.php" style="background:#5c3c13; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:14px;">Kembali</a>
            </div>

        <?php else: ?>
            <h2>Tambah Kategori Baru</h2>
            <form action="../../proses/p_kategori.php" method="POST" style="margin-top:15px;">
                <div style="margin-bottom: 15px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Kategori</label>
                    <input type="text" name="nama_kategori" placeholder="Contoh: Arabika" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <button type="submit" name="tambah" style="background:#5c3c13; color:white; padding:8px 12px; border:none; border-radius:4px; cursor:pointer;">Tambah</button>
            </form>
        <?php endif; ?>

    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>