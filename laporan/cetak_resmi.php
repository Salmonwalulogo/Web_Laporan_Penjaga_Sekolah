<?php

require_once '../config/require_login.php';

include '../config/koneksi.php';

$bulanInput = $_GET['bulan'] ?? date('n');
$tahunInput = $_GET['tahun'] ?? date('Y');
$bulan = is_string($bulanInput) || is_int($bulanInput) ? filter_var($bulanInput, FILTER_VALIDATE_INT) : false;
$tahun = is_string($tahunInput) || is_int($tahunInput) ? filter_var($tahunInput, FILTER_VALIDATE_INT) : false;
if ($bulan === false || $bulan < 1 || $bulan > 12 || $tahun === false || $tahun < 2000 || $tahun > 2100) {
    http_response_code(400);
    exit('Periode laporan tidak valid.');
}

// Nama bulan Indonesia
$daftarBulan = [
    1  => 'Januari',
    2  => 'Februari',
    3  => 'Maret',
    4  => 'April',
    5  => 'Mei',
    6  => 'Juni',
    7  => 'Juli',
    8  => 'Agustus',
    9  => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$namaBulan = $daftarBulan[$bulan] ?? '';
$periode   = trim($namaBulan . ' ' . $tahun);

// Ambil data laporan harian
$data = db_query(
    $conn,
    'SELECT * FROM laporan_harian WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ? ORDER BY tanggal ASC',
    'ii',
    [$bulan, $tahun]
);

$laporan = [];
$fotos   = [];
$uraianLaporan = [];

if ($data) {
    while ($d = mysqli_fetch_assoc($data)) {
        $laporan[] = $d;

        if (isset($d['uraian']) && trim((string)$d['uraian']) !== '') {
            $uraianLaporan[] = $d;
        }

        if (!empty($d['foto']) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $d['foto'])) {
            $fotos[] = $d['foto'];
        }
    }
}

// Fungsi tanggal Indonesia
function tanggalIndonesia($tanggal)
{
    if (empty($tanggal)) {
        return '-';
    }

    $daftarBulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $ts = strtotime($tanggal);

    if (!$ts) {
        return $tanggal;
    }

    return date('d', $ts) . ' ' . $daftarBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

// Tanggal tanda tangan: ambil tanggal terakhir bulan laporan
$tanggalTtd = date('Y-m-t', mktime(0, 0, 0, $bulan, 1, $tahun));

$namaPenjaga = $_SESSION['nama'] ?? 'Salmon Walu Logo';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
    <title>Laporan Bulanan Penjaga Sekolah</title>

    
<link rel='stylesheet' href='../assets/css/pages/laporan/cetak_resmi.css'>
    <link rel="stylesheet" href="../assets/css/mobile.css">
</head>

<body>

<div class="page">

    <!-- Judul Laporan -->
    <div class="header text-center">
        <h1>LAPORAN KINERJA BULANAN PENJAGA SEKOLAH</h1>
        <h2>UPTD SD INPRES EIMAU</h2>
        <div class="periode">
            PERIODE: <?= e(strtoupper($periode)) ?>
        </div>
    </div>

    <!-- Data Diri -->
    <div class="section">
        <div class="section-title">1. Data Diri</div>

        <table class="table-plain">
            <tr>
                <td width="170">Nama</td>
                <td width="15">:</td>
                <td><?= e($namaPenjaga) ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>Operator Layanan Operasional / Penjaga Sekolah</td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td>:</td>
                <td>UPTD SD INPRES EIMAU</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Kegiatan Harian -->
    <div class="section">
        <div class="section-title">2. Rincian Kegiatan Harian</div>

        <table class="table-bordered">
            <thead>
                <tr>
                    <th width="6%">No</th>
                    <th width="20%">Tanggal</th>
                    <th>Kegiatan</th>
                    <th width="14%">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($laporan) > 0): ?>
                    <?php foreach ($laporan as $no => $d): ?>
                        <tr>
                            <td align="center"><?= $no + 1 ?></td>
                            <td><?= e(tanggalIndonesia($d['tanggal'] ?? '')) ?></td>
                            <td><?= e(ucfirst($d['kegiatan'] ?? '')) ?></td>
                            <td align="center"><?= e($d['status'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" align="center">
                            Tidak ada data laporan pada periode ini.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Dokumentasi -->
    <div class="section">
        <div class="section-title">3. Dokumentasi</div>

        <?php if (count($fotos) > 0): ?>
            <div class="foto-grid">
                <?php foreach ($fotos as $foto): ?>
                    <img src="<?= e(uploaded_image_url($foto)) ?>" alt="Dokumentasi">
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="extracted-style-1">Tidak ada dokumentasi pada periode ini.</p>
        <?php endif; ?>
    </div>

    <!-- Uraian Kegiatan -->
    <div class="section">
        <div class="section-title">4. Uraian Kegiatan</div>

        <?php if ($uraianLaporan): ?>
            <ol class="catatan" type="a">
                <?php foreach ($uraianLaporan as $uraian): ?>
                    <li>
                        <strong><?= e(tanggalIndonesia($uraian['tanggal'] ?? '')) ?> — <?= e($uraian['kegiatan'] ?? '') ?></strong><br>
                        <?= nl2br(e($uraian['uraian'])) ?>
                    </li>
                <?php endforeach; ?>
            </ol>
        <?php else: ?>
            <p>Tidak ada uraian tambahan yang dicatat pada periode ini.</p>
        <?php endif; ?>
    </div>

    <!-- Tanda Tangan -->
    <table class="table-ttd">
        <tr>
            <td width="50%">
                Mengetahui,<br>
                Kepala UPTD SD Inpres Eimau
                <br><br><br><br>
                <span class="nama-ttd">YETI HERAWATI KALE WEO, S.Pd.,SD</span><br>
                NIP. 198201102009032008
            </td>

            <td width="50%">
                Eimau, <?= tanggalIndonesia($tanggalTtd) ?><br>
                Penjaga Sekolah
                <br><br><br><br>
                <span class="nama-ttd"><?= e(strtoupper($namaPenjaga)) ?></span><br>
                NIP3KPW. 2001242025211037
            </td>
        </tr>
    </table>

</div>

<script src='../assets/js/pages/laporan/cetak_resmi.js'></script>

</body>
</html>