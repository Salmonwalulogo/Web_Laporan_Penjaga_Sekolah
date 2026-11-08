<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data =
mysqli_query(
$conn,
"SELECT
MONTH(tanggal) bulan,
YEAR(tanggal) tahun,
COUNT(*) total
FROM laporan_harian
GROUP BY
MONTH(tanggal),
YEAR(tanggal)
ORDER BY tahun DESC, bulan DESC"
);

?>

<div class="content">

<div class="page-header">

<h1>Laporan Bulanan</h1>

</div>

<div class="table-container">

<table>

<tr>
<th>Bulan</th>
<th>Tahun</th>
<th>Total Kegiatan</th>
<th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_assoc($data)): ?>

<tr>

<td><?= (int)$d['bulan'] ?></td>

<td><?= (int)$d['tahun'] ?></td>

<td><?= (int)$d['total'] ?></td>

<td>

<a
href="cetak_resmi.php?bulan=<?= (int)$d['bulan'] ?>&amp;tahun=<?= (int)$d['tahun'] ?>"
target="_blank"
class="btn btn-success">
Cetak
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>