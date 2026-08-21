<?php
require_once '../../config/database.php';
include_once '../../includes/header.php';
include_once '../../includes/sidebar.php';

// Ambil semua daftar pengguna
$stmt = $pdo->query("SELECT id_user, username, nama_lengkap, email FROM user ORDER BY id_user DESC");
$semua_user = $stmt->fetchAll();

// Inisialisasi variabel untuk mode Edit atau Detail
$mode_user = null;
if (isset($_GET['page']) && ($_GET['page'] === 'edit' || $_GET['page'] === 'detail')) {
    $id = $_GET['id'];
    $stmt_select = $pdo->prepare("SELECT * FROM user WHERE id_user = :id");
    $stmt_select->execute(['id' => $id]);
    $mode_user = $stmt_select->fetch();
}
?>

<script>document.getElementById('menu-pengguna').classList.add('active');</script>

<h2>Manajemen Pengguna (Admin)</h2>
<p style="margin-bottom: 20px; color: #666;">Kelola hak akses pengguna sistem. Pimpinan atau pembaca laporan dapat dibuatkan akun di halaman ini.</p>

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
        <h2>Daftar Pengguna Sistem</h2>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th style="text-align: center; width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($semua_user as $usr): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($usr['username']); ?></strong></td>
                    <td><?= htmlspecialchars($usr['nama_lengkap']); ?></td>
                    <td><?= htmlspecialchars($usr['email']); ?></td>
                    <td style="text-align: center;">
                        <a href="pengguna.php?page=detail&id=<?= $usr['id_user']; ?>" style="background:#457b9d; color:white; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Detail</a> | 
                        <a href="pengguna.php?page=edit&id=<?= $usr['id_user']; ?>" style="background:#e9c46a; color:#333; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Edit</a> | 
                        <a href="../../proses/p_pengguna.php?action=hapus&id=<?= $usr['id_user']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')" style="background:#e63946; color:white; padding:4px 6px; text-decoration:none; border-radius:4px; font-size:12px;">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="table-container" style="border-top: 4px solid #d4a373;">
        
        <?php if (isset($_GET['page']) && $_GET['page'] === 'edit' && $mode_user): ?>
            <h2>Edit Akun</h2>
            <form action="../../proses/p_pengguna.php" method="POST" style="margin-top:15px;">
                <input type="hidden" name="id_user" value="<?= $mode_user['id_user']; ?>">
                
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Username</label>
                    <input type="text" name="username" value="<?= htmlspecialchars($mode_user['username']); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($mode_user['nama_lengkap']); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($mode_user['email']); ?>" required style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Password Baru</label>
                    <input type="password" name="password_baru" placeholder="Kosongkan jika tak diubah" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                
                <button type="submit" name="edit" style="background:#e9c46a; color:#333; padding:8px 12px; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">Simpan</button>
                <a href="pengguna.php" style="display:inline-block; margin-left:10px; color:#666; text-decoration:none;">Batal</a>
            </form>

        <?php elseif (isset($_GET['page']) && $_GET['page'] === 'detail' && $mode_user): ?>
            <h2>Detail Pengguna</h2>
            <div style="margin-top: 15px; padding: 12px; background: #f8f9fa; border-radius: 4px; line-height: 1.8;">
                <p><strong>ID User:</strong> U-<?= $mode_user['id_user']; ?></p>
                <p><strong>Username:</strong> <?= htmlspecialchars($mode_user['username']); ?></p>
                <p><strong>Nama Lengkap:</strong> <?= htmlspecialchars($mode_user['nama_lengkap']); ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($mode_user['email']); ?></p>
            </div>
            <div style="margin-top:15px;">
                <a href="pengguna.php" style="background:#5c3c13; color:white; padding:6px 12px; text-decoration:none; border-radius:4px; font-size:14px;">Kembali</a>
            </div>

        <?php else: ?>
            <h2>Tambah Pengguna Baru</h2>
            <form action="../../proses/p_pengguna.php" method="POST" style="margin-top:15px;">
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Username</label>
                    <input type="text" name="username" required placeholder="Contoh: pimpinan" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Password</label>
                    <input type="password" name="password" required placeholder="Masukkan password" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required placeholder="Contoh: Pak Budi Wijaya" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                <div style="margin-bottom: 12px;">
                    <label style="display:block; margin-bottom:5px; font-weight:bold;">Email</label>
                    <input type="email" name="email" required placeholder="Contoh: budi@jewepe.com" style="width:100%; padding:8px; border:1px solid #ccc; border-radius:4px;">
                </div>
                
                <button type="submit" name="tambah" style="background:#5c3c13; color:white; padding:8px 12px; border:none; border-radius:4px; cursor:pointer;">Tambah User</button>
            </form>
        <?php endif; ?>

    </div>
</div>

<?php include_once '../../includes/footer.php'; ?>