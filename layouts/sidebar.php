<?php
require_once '../config/security.php';

include_once '../config/koneksi.php';

$user = null;
if (isset($_SESSION['id'])) {
    $id = positive_id($_SESSION['id'] ?? null);
    $query = db_query($conn, 'SELECT * FROM users WHERE id = ? LIMIT 1', 'i', [$id]);
    $user = mysqli_fetch_assoc($query);
}
?>



<div class="sidebar" id="app-sidebar">

    <div class="sidebar-header">
        <?php if (is_stored_image_name($user['foto'] ?? null)): ?>
            <img src="<?= e(uploaded_image_url($user['foto'])) ?>" class="sidebar-avatar" alt="Foto Profil">
        <?php else: ?>
            <div class="avatar-default">
                <img src="../assets/images/logo-penjaga.svg" alt="Logo Penjaga Sekolah">
            </div>
        <?php endif; ?>
        
        <h3><?= htmlspecialchars($user['nama'] ?? 'Penjaga Sekolah'); ?></h3>
        <span class="online-status">🟢 Online</span>
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="../dashboard/" class="menu-link">
        <span class="icon">🏠</span> Dashboard
    </a>

    <button class="dropdown-btn">
        <span class="btn-text"><span class="icon">📋</span> Aktivitas</span>
        <span class="arrow">▼</span>
    </button>

    <div class="dropdown-container">
        <a href="../kejadian/">📄 Data Kejadian</a>
        <a href="../patroli/">🚓 Data Patroli</a>
        <a href="../tamu/">👤 Buku Tamu</a>
        <a href="../fasilitas/">🏫 Cek Fasilitas</a>
    </div>

    <button class="dropdown-btn">
        <span class="btn-text"><span class="icon">📑</span> Laporan</span>
        <span class="arrow">▼</span>
    </button>

    <div class="dropdown-container">
        <a href="../laporan/harian.php">📝 Laporan Harian</a>
        <a href="../laporan/bulanan.php">📚 Laporan Bulanan</a>
    </div>

    <a href="../jadwal/" class="menu-link">
        <span class="icon">📅</span> Jadwal
    </a>

    <a href="../profil/" class="menu-link">
        <span class="icon">⚙️</span> Profil Penjaga
    </a>

    <form method="POST" action="../auth/logout.php" class="logout-form">
            <?= csrf_input() ?>
            <button type="submit" class="menu-link logout">
                <span class="icon">🚪</span> Logout
            </button>
        </form>

    <div class="sidebar-footer">
        <hr>
        <p>Sistem Penjaga Sekolah</p>
        <small>Version 1.0</small>
    </div>

</div>

<script src='../assets/js/pages/layouts/sidebar.js'></script>