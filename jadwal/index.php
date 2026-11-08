<?php

require_once '../config/require_login.php';

include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data = mysqli_query(
$conn,
"SELECT * FROM jadwal
ORDER BY tanggal ASC,jam ASC"
);

?>

<div class="content">

<div class="page-header">

<h1>Jadwal Penjaga Sekolah</h1>

<a href="tambah.php"
class="btn btn-primary">
+ Tambah Jadwal
</a>

</div>

<div class="table-container">

<table>

<tr>

<th>No</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Kegiatan</th>
<th>Lokasi</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_assoc($data)):

?>

<tr>

<td><?= $no++ ?></td>

<td><?= e(date('d-m-Y',strtotime($d['tanggal']))) ?></td>

<td><?= e($d['jam']) ?></td>

<td><?= e($d['kegiatan']) ?></td>

<td><?= e($d['lokasi']) ?></td>

<td>

<?php

if($d['status']=="Selesai"){

echo "<span class='badge badge-success'>Selesai</span>";

}else{

echo "<span class='badge badge-warning'>Belum</span>";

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
<button type="submit" class="btn btn-danger" data-confirm="Hapus jadwal?">Hapus</button>
</form>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>