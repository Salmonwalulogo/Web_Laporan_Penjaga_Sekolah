<?php

require_once '../config/require_login.php';

include '../config/koneksi.php';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data = mysqli_query(
$conn,
"SELECT * FROM kejadian ORDER BY id DESC"
);

?>

<div class="content">

<div class="page-header">

<h1>Data Kejadian</h1>

<a href="tambah.php" class="btn btn-primary">
+ Tambah Kejadian
</a>

</div>

<div class="table-container">

<table>

<thead>

<tr>
<th>No</th>
<th>Tanggal</th>
<th>Judul</th>
<th>Deskripsi</th>
<th>Foto</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no=1;

while($d=mysqli_fetch_assoc($data)):
?>

<tr>

<td><?= $no++ ?></td>

<td><?= e($d['tanggal']) ?></td>

<td><?= e($d['judul']) ?></td>

<td><?= e($d['deskripsi']) ?></td>

<td>

<?php if($d['foto']) : ?>

<img
src="<?= e(uploaded_image_url($d['foto'])) ?>"
width="90">

<?php endif; ?>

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

</tbody>

</table>

</div>

</div>

<?php include '../layouts/footer.php'; ?>