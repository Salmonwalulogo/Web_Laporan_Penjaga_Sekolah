<?php
require_once '../config/require_login.php';
require_once '../config/patroli.php';

include '../config/koneksi.php';

// Ambil data patroli bulan ini
$data = mysqli_query($conn, "SELECT * FROM patroli WHERE MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE()) ORDER BY tanggal DESC");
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
$bulan_ini = $bulan_indo[(int)date('n')];
$tahun_ini = date('Y');
$tanggal_sekarang = $hari_indo[date('w')] . ', ' . date('d') . ' ' . $bulan_indo[(int)date('n')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Laporan Patroli Bulanan - <?= e($bulan_ini . ' ' . $tahun_ini) ?></title>
    
<link rel='stylesheet' href='../assets/css/pages/patroli/cetak_bulanan.css'>
    <link rel="stylesheet" href="../assets/css/mobile.css">
</head>
<body>

    <div class="print-actions">
        <button class="btn-print" data-print>🖨️ Cetak / Simpan PDF</button>
        <button class="btn-back" data-window-close>✕ Tutup</button>
    </div>

    <!-- KOP SURAT -->
    <div class="kop-surat">
        <h1>LAPORAN PATROLI KEAMANAN</h1>
        <h2>SISTEM PENJAGA SEKOLAH</h2>
        <p>Periode: <?= e($bulan_ini . ' ' . $tahun_ini) ?></p>
    </div>

    <!-- JUDUL -->
    <div class="judul-laporan">
        <h3>LAPORAN PATROLI BULANAN</h3>
        <p>Bulan: <?= e($bulan_ini . ' ' . $tahun_ini) ?></p>
    </div>

    <?php if ($patrols !== []): ?>

        <!-- RINGKASAN -->
        <?php
        $total = count($patrols);
        $statusCounts = array_count_values($statuses);
        $aman_count = $statusCounts['Aman'] ?? 0;
        $waspada_count = $statusCounts['Waspada'] ?? 0;
        $tindakan_count = $statusCounts['Perlu Tindakan'] ?? 0;
        $belum_dinilai_count = $statusCounts['Belum dinilai'] ?? 0;
        ?>

        <div class="summary-box">
            <h4>📊 Ringkasan Bulan <?= e($bulan_ini . ' ' . $tahun_ini) ?></h4>
            <div class="summary-grid">
                <div class="summary-item">
                    <strong><?= (int)$total ?></strong>
                    Total Laporan Patroli
                </div>
                <div class="summary-item">
                    <strong class="extracted-style-1"><?= (int)$aman_count ?></strong>
                    Status Aman
                </div>
                <div class="summary-item">
                    <strong class="extracted-style-2"><?= (int)($waspada_count + $tindakan_count) ?></strong>
                    Perlu Perhatian
                </div>
                <div class="summary-item">
                    <strong><?= (int)$belum_dinilai_count ?></strong>
                    Belum Dinilai
                </div>
            </div>
        </div>

        <!-- INFO -->
        <div class="info-laporan">
            <table>
                <tr>
                    <td>Periode Laporan</td>
                    <td>:</td>
                    <td>1 <?= e($bulan_ini) ?> <?= e($tahun_ini) ?> - <?= e(date('t') . ' ' . $bulan_ini . ' ' . $tahun_ini) ?></td>
                </tr>
                <tr>
                    <td>Jumlah Patroli</td>
                    <td>:</td>
                    <td><?= (int)$total ?> laporan</td>
                </tr>
                <tr>
                    <td>Status Keamanan</td>
                    <td>:</td>
                    <td><?= e($overallStatus) ?></td>
                </tr>
            </table>
        </div>

        <!-- TABEL -->
        <table class="tabel-laporan">
            <thead>
                <tr>
                    <th class="no">No</th>
                    <th class="tanggal">Tanggal</th>
                    <th>Waktu Shift</th>
                    <th class="lokasi">Lokasi</th>
                    <th>Rincian Kegiatan</th>
                    <th class="status">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($patrols as $d):
                    $ts = strtotime($d['tanggal']);
                    $tgl_fmt = date('d', $ts) . ' ' . $bulan_indo[(int)date('n', $ts)];
                    $status = patrol_status_from_notes((string)($d['catatan'] ?? ''));
                ?>
                <tr>
                    <td class="no"><?= $no++ ?></td>
                    <td class="tanggal"><?= e($tgl_fmt) ?></td>
                    <td><?= e(!empty($d['waktu_shift']) ? $d['waktu_shift'] : '16:00-07:00') ?></td>
                    <td><?= e($d['lokasi']) ?></td>
                    <td><?= nl2br(e($d['catatan'])) ?></td>
                    <td class="status"><?= e($status) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php else: ?>

        <div class="extracted-style-3">
            <p class="extracted-style-4"><em>Tidak ada data patroli untuk bulan <?= e($bulan_ini . ' ' . $tahun_ini) ?>.</em></p>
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