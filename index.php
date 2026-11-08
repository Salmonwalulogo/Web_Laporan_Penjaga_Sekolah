<?php
require_once 'config/security.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard/");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b1220">
    <meta name="description" content="Sistem Penjaga Sekolah untuk pencatatan patroli, kejadian, tamu, fasilitas, jadwal, dan laporan.">
    <title>Penjaga Sekolah | Sistem Penjagaan Sekolah</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/logo-penjaga.svg">
    
<link rel='stylesheet' href='assets/css/pages/index.css?v=<?= filemtime(__DIR__ . '/assets/css/pages/index.css') ?>'>
    <link rel="stylesheet" href="assets/css/mobile.css?v=<?= filemtime(__DIR__ . '/assets/css/mobile.css') ?>">
</head>
<body>

    <!-- Animated Stars Background -->
    <div class="stars" id="stars"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-icon">
                <img src="assets/images/logo-penjaga.svg" alt="" width="40" height="40">
            </div>
            <span>Penjaga Sekolah</span>
        </div>
        <div class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#stats">Statistik</a>
            <a href="auth/login.php" class="btn btn-primary">🔐 Masuk Sistem</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">Satu aplikasi untuk penjagaan sekolah</div>
            <h1>Penjagaan Sekolah Lebih Tertata, Setiap Hari</h1>
            <p>
                Kelola patroli, kejadian, tamu, fasilitas, jadwal, dan laporan dari satu tempat.
                Catatan tersusun rapi, mudah dibuka lewat web maupun aplikasi Android.
            </p>
            <div class="hero-buttons">
                <a href="auth/login.php" class="btn btn-primary">
                    🔐 Masuk ke Dashboard
                </a>
                <a href="#features" class="btn btn-outline">
                    📖 Pelajari Fitur
                </a>
            </div>
        </div>
        <div class="hero-visual" aria-hidden="true">
            <div class="hero-glow"></div>
            <div class="hero-orbit hero-orbit-outer"></div>
            <div class="hero-orbit hero-orbit-inner"></div>
            <div class="hero-emblem">
                <img src="assets/images/logo-penjaga.svg" alt="">
            </div>
            <div class="hero-float-card hero-float-top">
                <span class="hero-float-icon">📍</span>
                <span><strong>Patroli</strong><small>Catatan lapangan</small></span>
            </div>
            <div class="hero-float-card hero-float-left">
                <span class="hero-float-icon">📋</span>
                <span><strong>Laporan</strong><small>Rapi dan siap cetak</small></span>
            </div>
            <div class="hero-float-card hero-float-right">
                <span class="hero-float-icon">🗓️</span>
                <span><strong>Jadwal</strong><small>Tugas lebih teratur</small></span>
            </div>
            <div class="hero-visual-caption">
                <span class="hero-caption-dot"></span>
                Satu sistem, enam modul penjagaan
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-title">
            <h2>Semua kebutuhan penjagaan, dalam satu tempat</h2>
            <p>Alur kerja harian yang lebih tertata dan mudah diakses</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🚓</div>
                <h3>Pencatatan Patroli</h3>
                <p>Catat seluruh kegiatan patroli harian dengan detail waktu, lokasi, dan temuan. Dilengkapi upload foto dokumentasi.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Data Kejadian</h3>
                <p>Dokumentasi lengkap setiap kejadian keamanan dengan kronologi, bukti foto, dan status penanganan.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">👤</div>
                <h3>Buku Tamu Digital</h3>
                <p>Pencatatan tamu yang berkunjung secara digital. Data tersimpan rapi dan mudah dicari kapan saja.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🏫</div>
                <h3>Cek Fasilitas</h3>
                <p>Pantau kondisi seluruh fasilitas sekolah. Deteksi kerusakan dini dengan laporan kondisi berkala.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📑</div>
                <h3>Laporan Otomatis</h3>
                <p>Generate laporan harian dan bulanan secara otomatis dengan format profesional siap cetak.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📅</div>
                <h3>Manajemen Jadwal</h3>
                <p>Atur jadwal shift dan tugas penjaga dengan mudah. Tidak ada lagi kebingungan jadwal piket.</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats" id="stats">
        <div class="section-title">
            <h2>Keandalan Sistem</h2>
            <p>Dipercaya untuk monitoring keamanan sekolah</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="number">Web</div>
                <div class="label">Bisa dibuka lewat browser</div>
            </div>
            <div class="stat-card">
                <div class="number">APK</div>
                <div class="label">Akses dari ponsel Android</div>
            </div>
            <div class="stat-card">
                <div class="number">6</div>
                <div class="label">Modul Terintegrasi</div>
            </div>
            <div class="stat-card">
                <div class="number">1</div>
                <div class="label">Tempat untuk mengelola catatan</div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>
            © <?= date('Y') ?> <strong>Sistem Penjaga Sekolah</strong> — 
            Dibuat dengan ❤️ untuk keamanan sekolah yang lebih baik.
            <br>
            <small>Version 1.0 | <a href="auth/login.php">Login Admin</a></small>
        </p>
    </footer>

    <script src='assets/js/pages/index.js'></script>

</body>
</html>