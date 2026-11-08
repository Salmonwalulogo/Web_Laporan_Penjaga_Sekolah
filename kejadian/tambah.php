<?php

require_once '../config/require_login.php';
require_once '../config/upload.php';
include '../config/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    if (!valid_date($tanggal)) {
        http_response_code(400);
        exit('Tanggal tidak valid.');
    }
    $judul = post_string('judul', 255, true);
    $deskripsi = post_string('deskripsi', 5000, true);

try {
    $foto = store_uploaded_image($_FILES['foto'] ?? null);
} catch (RuntimeException $error) {
    $_SESSION['error'] = $error->getMessage();
    header("Location:tambah.php");
    exit;
}

db_execute($conn, 'INSERT INTO kejadian (tanggal, judul, deskripsi, foto) VALUES (?, ?, ?, ?)', 'ssss', [
    $tanggal,
    $judul,
    $deskripsi,
    $foto,
]);

header("Location:index.php");
exit;

}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Tambah Kejadian</h1>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-error"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form method="POST"
enctype="multipart/form-data"
class="form-box">
<?= csrf_input() ?>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

<label>Judul</label>

<input
type="text"
name="judul"
class="form-control"
required>

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control"
rows="5"
required>
</textarea>

<label>Foto</label>

<input
type="file"
name="foto"
class="form-control">

<br>

<button
name="simpan"
class="btn btn-primary">
Simpan
</button>

<a
href="index.php"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>

<?php include '../layouts/footer.php'; ?>