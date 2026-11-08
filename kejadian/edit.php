<?php

require_once '../config/require_login.php';
require_once '../config/upload.php';
include '../config/koneksi.php';

$id = positive_id($_GET['id'] ?? null);

$data = mysqli_fetch_assoc(db_query($conn, 'SELECT * FROM kejadian WHERE id = ?', 'i', [$id]));

if (!$data) {
    http_response_code(404);
    exit('Data kejadian tidak ditemukan.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    if (!valid_date($tanggal)) {
        http_response_code(400);
        exit('Tanggal tidak valid.');
    }
    $judul = post_string('judul', 255, true);
    $deskripsi = post_string('deskripsi', 5000, true);

$foto = $data['foto'];
try {
    $newPhoto = store_uploaded_image($_FILES['foto'] ?? null);
    if ($newPhoto !== '') {
        $foto = $newPhoto;
    }
} catch (RuntimeException $error) {
    $_SESSION['error'] = $error->getMessage();
    header("Location:edit.php?id=" . (int)$id);
    exit;
}

db_execute($conn, 'UPDATE kejadian SET tanggal = ?, judul = ?, deskripsi = ?, foto = ? WHERE id = ?', 'ssssi', [
    $tanggal,
    $judul,
    $deskripsi,
    $foto,
    $id,
]);

header("Location:index.php");
exit;

}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Edit Kejadian</h1>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-error"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form method="POST"
enctype="multipart/form-data"
class="form-box">
<?= csrf_input() ?>

<input
type="date"
name="tanggal"
value="<?= e($data['tanggal']) ?>"
class="form-control">

<input
type="text"
name="judul"
value="<?= e($data['judul']) ?>"
class="form-control">

<textarea
name="deskripsi"
class="form-control"
rows="5"><?= e($data['deskripsi']) ?></textarea>

<?php if($data['foto']) : ?>

<img
src="<?= e(uploaded_image_url($data['foto'])) ?>"
width="120">

<br><br>

<?php endif; ?>

<input
type="file"
name="foto"
class="form-control">

<br>

<button
name="update"
class="btn btn-success">
Update
</button>

</form>

</div>

<?php include '../layouts/footer.php'; ?>