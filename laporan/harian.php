<?php

require_once '../config/require_login.php';

include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data = mysqli_query(
$conn,
"SELECT * FROM laporan_harian
ORDER BY tanggal DESC"
);

?>

<div class="content">

<div class="page-header">

<h1>Laporan Harian</h1>

<a href="cetak.php"
target="_blank"
class="btn btn-success">
🖨 Cetak Laporan
</a>

<a href="tambah_harian.php"
class="btn btn-primary">
+ Tambah Laporan
</a>

</div>

<div class="table-container">

<table>

<tr>
<th>No</th>
<th>Tanggal</th>
<th>Kegiatan</th>
<th>Status</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

<?php
$no=1;

if (mysqli_num_rows($data) > 0):
while($d=mysqli_fetch_assoc($data)):
?>

<tr>

<td><?= $no++ ?></td>

<td><?= e($d['tanggal']) ?></td>

<td><?= e($d['kegiatan']) ?></td>

<td>

<?php
if($d['status']=="Selesai"){
echo "<span class='badge badge-success'>Selesai</span>";
}else{
echo "<span class='badge badge-warning'>Proses</span>";
}
?>

</td>

<td>

<?php if($d['foto']) : ?>

<img
src="<?= e(uploaded_image_url($d['foto'])) ?>"
width="90">

<?php endif; ?>

</td>

<td>

<a href="edit.php?id=<?= (int)$d['id'] ?>"
class="btn btn-warning">
Edit
</a>

<form method="POST" action="hapus.php" class="inline-form">
<?= csrf_input() ?>
<input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
<button type="submit" class="btn btn-danger" data-confirm="Hapus laporan?">Hapus</button>
</form>

</td>

</tr>

<?php endwhile; else: ?>
<tr>
<td colspan="6" class="empty-state">Belum ada laporan harian untuk ditampilkan.</td>
</tr>
<?php endif; ?>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>