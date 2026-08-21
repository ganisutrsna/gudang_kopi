<?php
require_once '../config/database.php';
include_once '../includes/header.php';
include_once '../includes/sidebar.php';

// Ambil data terbaru user dari database berdasarkan session ID yang aktif
$stmt = $pdo->prepare("SELECT * FROM user WHERE id_user = :id_user");
$stmt->execute(['id_user' => $_SESSION['id_user']]);
$user_sekarang = $stmt->fetch();
?>

<script>document.getElementById('menu-profil').classList.add('active');</script>

<h2>Pengaturan Profil & Keamanan</h2>
<p style="margin-bottom: 20px; color: #666;">Perbarui informasi biodata akun Anda atau ganti sandi/password secara berkala di sini.</p>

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

<link rel="stylesheet" href="/gudang_kopi/assets/css/dashboard.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<div style="max-width: 600px;">
    <div class="table-container" style="border-top: 4px solid #5c3c13;">
        <h2>Form Perbarui Profil</h2>
        
        <form action="../proses/p_profil.php" method="POST" style="margin-top: 20px;">
            
            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px; color:#333;">Username (Tidak dapat diubah)</label>
                <input type="text" value="<?= htmlspecialchars($user_sekarang['username']); ?>" disabled style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px; background:#e9ecef; color:#495057; cursor:not-allowed;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px; color:#333;">Nama Lengkap Anda</label>
                <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user_sekarang['nama_lengkap']); ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px; color:#333;">Alamat Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user_sekarang['email']); ?>" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
            </div>

            <hr style="border:0; border-top:1px solid #eee; margin:20px 0;">

            <div style="margin-bottom: 5px;">
                <label style="display:block; margin-bottom:5px; font-weight:bold; font-size:14px; color:#333;">Ganti Password Baru</label>
                <input type="password" name="password_baru" placeholder="Masukkan password baru jika ingin diganti" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
            </div>
            <p style="font-size: 12px; color: #777; margin-bottom: 20px;">*Biarkan kolom password kosong jika Anda tidak berniat mengubah kata sandi lama Anda.</p>

            <button type="submit" name="update_profil" style="background:#5c3c13; color:white; padding:12px 20px; border:none; border-radius:4px; cursor:pointer; font-weight:bold; width:100%; font-size:15px;">
                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Profil
            </button>

        </form>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>