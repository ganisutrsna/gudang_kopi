<div class="sidebar">
    <div class="brand">Gudang Kopi</div>
    <ul>
        <li><a href="/gudang_kopi/views/dashboard.php" id="menu-dashboard"><i class="fas fa-tachometer-alt" style="margin-right: 10px;"></i> Dashboard</a></li>
        
        <li><a href="/gudang_kopi/views/master/kategori.php" id="menu-kategori"><i class="fas fa-folder" style="margin-right: 10px;"></i> Kategori Barang</a></li>
        <li><a href="/gudang_kopi/views/master/barang.php" id="menu-barang"><i class="fas fa-coffee" style="margin-right: 10px;"></i> Daftar Barang</a></li>
        
        <li><a href="/gudang_kopi/views/persediaan/masuk.php" id="menu-masuk"><i class="fas fa-box-open" style="margin-right: 10px;"></i> Barang Masuk</a></li>
        <li><a href="/gudang_kopi/views/persediaan/keluar.php" id="menu-keluar"><i class="fas fa-truck" style="margin-right: 10px;"></i> Barang Keluar</a></li>
        
        <li><a href="/gudang_kopi/views/master/pengguna.php" id="menu-pengguna"><i class="fas fa-users" style="margin-right: 10px;"></i> Manajemen Pengguna</a></li>
        <li><a href="/gudang_kopi/views/laporan/index.php" id="menu-laporan"><i class="fas fa-file-alt" style="margin-right: 10px;"></i> Laporan Mutasi</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="user-info">Sistem Aktif: <strong><?= htmlspecialchars($_SESSION['nama_lengkap']); ?></strong> (Admin)</div>
        
        <div class="user-dropdown">
            <button class="dropdown-toggle" onclick="toggleDropdown()">
                <i class="fas fa-user-circle"></i> Akun Saya <span class="arrow">▼</span>
            </button>
            <div class="dropdown-menu" id="myDropdown">
                <a href="/gudang_kopi/views/profil.php"><i class="fas fa-user-cog" style="margin-right: 8px;"></i> Profil & Password</a>
                <hr style="border: 0; border-top: 1px solid #e2e8f0; margin: 5px 0;">
                <a href="/gudang_kopi/auth/logout.php" class="dropdown-logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt" style="margin-right: 8px;"></i> Sign Out
                </a>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById("myDropdown").classList.toggle("show");
        }

        window.onclick = function(event) {
            if (!event.target.matches('.dropdown-toggle') && !event.target.matches('.dropdown-toggle *')) {
                var dropdowns = document.getElementsByClassName("dropdown-menu");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>