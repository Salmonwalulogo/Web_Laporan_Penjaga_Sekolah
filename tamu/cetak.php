<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';

$data =
mysqli_query(
$conn,
"SELECT * FROM tamu
ORDER BY tanggal DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buku Tamu</title>



<link rel='stylesheet' href='../assets/css/pages/tamu/cetak.css'>
<link rel="stylesheet" href="../assets/css/mobile.css">
</head>

<body>

<center>

<h2>
BUKU TAMU SEKOLAH
</h2>

</center>

<table>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Nama</th>
<th>Tujuan</th>
<th>Jam Masuk</th>
<th>Jam Keluar</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)):

?>

<tr>

<td><?= $no++ ?></td>

<td><?= e($d['tanggal']) ?></td>

<td><?= e($d['nama']) ?></td>

<td><?= e($d['tujuan']) ?></td>

<td><?= e($d['jam_masuk']) ?></td>

<td><?= e($d['jam_keluar']) ?></td>

</tr>

<?php endwhile; ?>

</table>

<script src='../assets/js/pages/tamu/cetak.js'></script>

</body>
</html>