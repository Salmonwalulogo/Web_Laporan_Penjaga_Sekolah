<?php
require_once '../config/require_login.php';
include '../config/koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Harian</title>
    
<link rel='stylesheet' href='../assets/css/pages/laporan/cetak.css'>
    <link rel="stylesheet" href="../assets/css/mobile.css">
</head>
<body data-auto-print>
    <h2>LAPORAN HARIAN PENJAGA SEKOLAH</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kegiatan</th>
            <th>Uraian</th>
            <th>Foto</th>
        </tr>
        <?php
        $no=1;
        $data = db_query($conn, 'SELECT * FROM laporan_harian ORDER BY tanggal DESC, id DESC');
        while($d=mysqli_fetch_array($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= e($d['tanggal']); ?></td>
            <td><?= e($d['kegiatan']); ?></td>
            <td><?= nl2br(e($d['uraian'])); ?></td>
            <td>
                <?php if(!empty($d['foto'])): ?>
                    <img src="<?= e(uploaded_image_url($d['foto'])) ?>" width="80">
                <?php else: ?>
                    <span>-</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <script src="../assets/js/actions.js"></script>
</body>
</html>
