<?php

require_once '../config/require_login.php';
require_once '../config/upload.php';
include '../config/koneksi.php';

$id = positive_id($_GET['id'] ?? null);

$data = mysqli_fetch_assoc(db_query($conn, 'SELECT * FROM patroli WHERE id = ?', 'i', [$id]));

if (!$data) {
    http_response_code(404);
    exit('Data patroli tidak ditemukan.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    if (!valid_date($tanggal)) {
        http_response_code(400);
        exit('Tanggal tidak valid.');
    }
    $lokasi = post_string('lokasi', 255, true);
    $catatan = post_string('catatan', 5000);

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

db_execute($conn, 'UPDATE patroli SET tanggal = ?, lokasi = ?, catatan = ?, foto = ? WHERE id = ?', 'ssssi', [
    $tanggal,
    $lokasi,
    $catatan,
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

<h1>Edit Patroli</h1>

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
name="lokasi"
value="<?= e($data['lokasi']) ?>"
class="form-control">

<textarea
name="catatan"
class="form-control"><?= e($data['catatan']) ?></textarea>

<br>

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