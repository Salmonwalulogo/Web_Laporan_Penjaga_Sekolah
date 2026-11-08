<?php
require_once '../config/require_login.php';
require_once '../config/patroli.php';

include '../config/koneksi.php';

// Ambil data patroli hari ini
$data = mysqli_query($conn, "SELECT * FROM patroli WHERE tanggal = CURDATE() ORDER BY tanggal DESC");
$patrols = [];
while ($row = mysqli_fetch_assoc($data)) {
    $patrols[] = $row;
}
$statuses = array_map(
    static fn(array $patrol): string => patrol_status_from_notes((string)($patrol['catatan'] ?? '')),
    $patrols
);
$overallStatus = patrol_summary_status($statuses);

// Info penanda tangan
$kepala_sekolah = [
    'nama' => 'Yeti H. Kale Weo., S.Pd.SD',
    'nip'  => '198201102009032008'
];
$penjaga = [
    'nama' => 'Salmon Walu Logo',
    'nip'  => '2001242025211037'
];

$bulan_indo = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$hari_indo  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$tanggal_sekarang = $hari_indo[date('w')] . ', ' . date('d') . ' ' . $bulan_indo[(int)date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Laporan Patroli Harian - <?= e(date('d-m-Y')) ?></title>
    
<link rel='stylesheet' href='../assets/css/pages/patroli/cetak_harian.css'>
    <link rel="stylesheet" href="../assets/css/mobile.css">
</head>
<body>

    <!-- Tombol Aksi (tidak tercetak) -->
    <div class="print-actions">
        <button class="btn-print" data-print>🖨️ Cetak / Simpan PDF</button>
        <button class="btn-back" data-window-close>✕ Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h1>LAPORAN PATROLI KEAMANAN</h1>
        <h2>SISTEM PENJAGA SEKOLAH</h2>
        <p>Dicetak pada: <?= e($tanggal_sekarang) ?></p>
    </div>

    <!-- JUDUL -->
    <div class="judul-laporan">
        <h3>LAPORAN PATROLI HARIAN</h3>
        <p>Tanggal: <?= e($tanggal_sekarang) ?></p>
    </div>

    <?php if ($patrols !== []): ?>

        <!-- INFO RINGKASAN -->
        <div class="info-laporan">
            <table>
                <tr>
                    <td>Hari / Tanggal</td>
                    <td>:</td>
                    <td><?= e($tanggal_sekarang) ?></td>
                </tr>
                <tr>
                    <td>Jumlah Patroli</td>
                    <td>:</td>
                    <td><?= count($patrols) ?> laporan</td>
                </tr>
                <tr>
                    <td>Status Keamanan</td>
                    <td>:</td>
                    <td><?= e($overallStatus) ?></td>
                </tr>
            </table>
        </div>

        <!-- TABEL LAPORAN -->
        <table class="tabel-laporan">
            <thead>
                <tr>
                    <th class="no">No</th>
                    <th class="tanggal">Waktu Shift</th>
                    <th class="lokasi">Lokasi Patroli</th>
                    <th>Rincian Kegiatan & Temuan</th>
                    <th class="status">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($patrols as $d):
                    $status = patrol_status_from_notes((string)($d['catatan'] ?? ''));
                ?>
                <tr>
                    <td class="no"><?= $no++ ?></td>
                    <td><?= e(!empty($d['waktu_shift']) ? $d['waktu_shift'] : '16:00 - 07:00') ?></td>
                    <td><?= e($d['lokasi']) ?></td>
                    <td><?= nl2br(e($d['catatan'])) ?></td>
                    <td class="status"><?= e($status) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <div class="extracted-style-1">
            <p class="extracted-style-2"><em>Tidak ada data patroli untuk hari ini (<?= e($tanggal_sekarang) ?>).</em></p>
        </div>

    <?php endif; ?>

    <!-- TANDA TANGAN -->
    <div class="ttd-section">
        <div class="ttd-box">
            <div class="jabatan">Mengetahui,<br>Kepala Sekolah</div>
            <div class="nama"><?= e($kepala_sekolah['nama']) ?></div>
            <div class="nip">NIP. <?= e($kepala_sekolah['nip']) ?></div>
        </div>
        <div class="ttd-box">
            <div class="jabatan"><?= e($tanggal_sekarang) ?><br>Penjaga Sekolah</div>
            <div class="nama"><?= e($penjaga['nama']) ?></div>
            <div class="nip">NIPPPKPW. <?= e($penjaga['nip']) ?></div>
        </div>
    </div>

    <script src='../assets/js/actions.js'></script>

</body>
</html>