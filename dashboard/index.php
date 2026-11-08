<?php
require_once '../config/require_login.php';

include '../config/koneksi.php';
$pageStylesheet = '../assets/css/pages/dashboard/index.css';
include '../layouts/header.php';
include '../layouts/sidebar.php';

/* Statistik */
$kejadian = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kejadian"));
$patroli = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM patroli"));
$tamu = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM tamu"));
$jadwal = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM jadwal"));
$laporan_harian = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan_harian"));
$laporan_bulanan = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM laporan_bulanan"));

// TAMBAHAN: Statistik Fasilitas
$fasilitas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM fasilitas"));

/* Aktivitas Terbaru */
$aktivitas = mysqli_query($conn, "SELECT * FROM kejadian ORDER BY id DESC LIMIT 5");

/* Jadwal Hari Ini */
$jadwalHariIni = mysqli_query($conn, "SELECT * FROM jadwal WHERE tanggal = CURDATE() ORDER BY jam ASC LIMIT 5");
?>

<div class="content fade">
    <div class="topbar">
        <div>
            <div class="dashboard-brand">
                <img src="../assets/images/logo-penjaga.svg" alt="Logo Penjaga Sekolah">
                <h1>Dashboard Penjaga Sekolah</h1>
            </div>
            <p class="subtitle">Monitoring Keamanan & Aktivitas Sekolah</p>
        </div>
        <div class="welcome">
            👋 Selamat Datang, <b><?= htmlspecialchars($_SESSION['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?></b>
        </div>
    </div>

    <!-- Statistik -->
    <div class="cards">
        <div class="card">
            <div class="icon">📋</div>
            <h2><?= (int)$kejadian ?></h2>
            <p>Total Kejadian</p>
        </div>
        <div class="card">
            <div class="icon">🚓</div>
            <h2><?= (int)$patroli ?></h2>
            <p>Total Patroli</p>
        </div>
        <div class="card">
            <div class="icon">👤</div>
            <h2><?= (int)$tamu ?></h2>
            <p>Total Tamu</p>
        </div>
        <div class="card">
            <div class="icon">📅</div>
            <h2><?= (int)$jadwal ?></h2>
            <p>Total Jadwal</p>
        </div>
        <!-- TAMBAHAN: Card Fasilitas -->
        <div class="card extracted-style-1">
            <div class="icon">🏫</div>
            <h2><?= (int)$fasilitas ?></h2>
            <p>Cek Fasilitas</p>
        </div>
    </div>

    <!-- Grafik -->
    <div class="dashboard-grid">
        <div class="chart-box">
            <h3>Grafik Statistik Sistem</h3>
            <canvas
                id="myChart"
                data-statistics="<?= htmlspecialchars(json_encode([
                    $kejadian,
                    $patroli,
                    $tamu,
                    $jadwal,
                    $fasilitas,
                    $laporan_harian,
                    $laporan_bulanan,
                ]), ENT_QUOTES, 'UTF-8'); ?>">
            </canvas>
        </div>
        <div class="info-box">
            <h3>Informasi Hari Ini</h3>
            <p>📅 <?= date('d F Y'); ?></p>
            <p id="jam"></p>
            <hr>
            <p>🟢 Sistem Aktif</p>
            <p>🛡️ Monitoring Berjalan Normal</p>
        </div>
    </div>

    <!-- Jadwal & Aktivitas -->
    <div class="dashboard-grid">
        <div class="chart-box">
            <h3>Jadwal Hari Ini</h3>
            <?php if(mysqli_num_rows($jadwalHariIni) > 0): ?>
                <?php while($j = mysqli_fetch_assoc($jadwalHariIni)): ?>
                    <div class="activity-item">🕒 <?= e($j['jam']) ?> - <?= e($j['kegiatan']) ?></div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="activity-item">Tidak ada jadwal hari ini</div>
            <?php endif; ?>
        </div>

        <div class="info-box">
            <h3>Aktivitas Terbaru</h3>
            <?php while($a = mysqli_fetch_assoc($aktivitas)): ?>
                <div class="activity-item">
                    📋 <?= e($a['judul']) ?><br>
                    <small><?= e($a['tanggal']) ?></small>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Ringkasan Laporan -->
    <div class="cards">
        <div class="card">
            <div class="icon">📝</div>
            <h2><?= (int)$laporan_harian ?></h2>
            <p>Laporan Harian</p>
        </div>
        <div class="card">
            <div class="icon">📑</div>
            <h2><?= (int)$laporan_bulanan ?></h2>
            <p>Laporan Bulanan</p>
        </div>
        <div class="card">
            <div class="icon">⭐</div>
            <h2><?= (int)$kejadian + (int)$patroli + (int)$fasilitas ?></h2>
            <p>Total Aktivitas</p>
        </div>
        <div class="card">
            <div class="icon">🛡️</div>
            <h2>100%</h2>
            <p>Status Keamanan</p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/js/pages/dashboard/index.js"></script>

<?php include '../layouts/footer.php'; ?>