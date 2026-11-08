<?php
require_once '../config/require_login.php';
require_once '../config/patroli.php';

include '../config/koneksi.php';
$pageStylesheet = '../assets/css/pages/patroli/index.css';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data = mysqli_query($conn, "SELECT * FROM patroli ORDER BY tanggal DESC");
?>



<div class="content">

    <div class="page-header">
        <h1>📋 Data Laporan Patroli</h1>
        <div class="btn-group">
            <a href="cetak_harian.php" target="_blank" class="btn btn-success">📄 Cetak Harian</a>
            <a href="cetak_bulanan.php" target="_blank" class="btn btn-info">📑 Cetak Bulanan</a>
            <a href="tambah.php" class="btn btn-primary">➕ Tambah Patroli</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($data) > 0): ?>
        <?php
        $no = 1;
        while ($d = mysqli_fetch_assoc($data)):
            $status_text = patrol_status_from_notes((string)($d['catatan'] ?? ''));
            $badge_classes = [
                'Aman' => 'badge-aman',
                'Waspada' => 'badge-waspada',
                'Perlu Tindakan' => 'badge-bahaya',
                'Belum dinilai' => 'badge-belum',
            ];
            $badge_class = $badge_classes[$status_text];

            $timestamp = strtotime($d['tanggal']);
            $hari_indo  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            $bulan_indo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            $hari_nama  = $hari_indo[date('w', $timestamp)];
            $tanggal_formatted = $hari_nama . ', ' . date('d', $timestamp) . ' ' . $bulan_indo[(int)date('n', $timestamp)] . ' ' . date('Y', $timestamp);
        ?>

        <div class="report-card">
            <div class="report-card-header">
                <h2>
                    Laporan Patroli #<?= $no ?>
                    <br>
                    <span class="extracted-style-1">
                        <?= e($tanggal_formatted) ?>
                    </span>
                </h2>
                <span class="badge <?= $badge_class ?>">● <?= $status_text ?></span>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="icon">📅</div>
                    <div>
                        <div class="info-label">Hari / Tanggal</div>
                        <div class="info-value"><?= e($tanggal_formatted) ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="icon">🕒</div>
                    <div>
                        <div class="info-label">Waktu Shift</div>
                        <div class="info-value"><?= e(!empty($d['waktu_shift']) ? $d['waktu_shift'] : '16:00 WITA – 07:00 WITA') ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="icon">📍</div>
                    <div>
                        <div class="info-label">Lokasi Patroli</div>
                        <div class="info-value"><?= e($d['lokasi']) ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="icon">🛡️</div>
                    <div>
                        <div class="info-label">Status Keamanan</div>
                        <div class="info-value"><?= e($status_text) ?></div>
                    </div>
                </div>
            </div>

            <div class="catatan-section">
                <h4>📝 Rincian Kegiatan & Temuan Patroli</h4>
                <div class="catatan-text"><?= nl2br(e($d['catatan'])) ?></div>
            </div>

            <?php if (!empty($d['foto'])): ?>
            <div class="foto-section">
                <h4>📷 Dokumentasi Foto</h4>
                <img src="<?= e(uploaded_image_url($d['foto'])) ?>" alt="Foto Patroli" data-lightbox-trigger title="Klik untuk memperbesar">
            </div>
            <?php endif; ?>

            <div class="aksi-buttons">
                <a href="edit.php?id=<?= (int)$d['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <form method="POST" action="hapus.php" class="inline-form">
                    <?= csrf_input() ?>
                    <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm" data-confirm="Yakin ingin menghapus data patroli ini?">🗑️ Hapus</button>
                </form>
            </div>
        </div>

        <?php $no++; endwhile; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <h3>Belum Ada Data Patroli</h3>
            <p>Klik tombol <strong>"+ Tambah Patroli"</strong> untuk membuat laporan baru.</p>
        </div>
    <?php endif; ?>

</div>

<div class="lightbox-overlay" id="lightbox" data-lightbox-close>
    <img src="" alt="Preview Foto" id="lightbox-img">
</div>

<script src='../assets/js/pages/patroli/index.js'></script>

<?php include '../layouts/footer.php'; ?>