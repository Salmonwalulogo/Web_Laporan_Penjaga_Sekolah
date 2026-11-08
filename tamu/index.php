<?php

require_once '../config/require_login.php';

include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data =
mysqli_query(
$conn,
"SELECT * FROM tamu
ORDER BY tanggal DESC"
);

?>

<div class="content">

<div class="page-header">

<h1>Buku Tamu Digital</h1>

<div>

<a href="tambah.php"
class="btn btn-primary">
+ Tambah Tamu
</a>

<a href="cetak.php"
target="_blank"
class="btn btn-success">
🖨 Cetak
</a>

</div>

</div>

<div class="table-container">

<table>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Nama</th>
<th>Tujuan</th>
<th>Jam Masuk</th>
<th>Jam Keluar</th>
<th>Status</th>
<th>Aksi</th>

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

<td>

<?php

if($d['status']=="Masuk"){

echo "<span class='badge badge-warning'>Masuk</span>";

}else{

echo "<span class='badge badge-success'>Selesai</span>";

}

?>

</td>

<td>

<a
href="edit.php?id=<?= (int)$d['id'] ?>"
class="btn btn-warning">
Edit
</a>

<form method="POST" action="hapus.php" class="inline-form">
<?= csrf_input() ?>
<input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
<button type="submit" class="btn btn-danger" data-confirm="Hapus data?">Hapus</button>
</form>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>