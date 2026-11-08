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
    $lokasi = post_string('lokasi', 255, true);
    $catatan = post_string('catatan', 5000);

try {
    $foto = store_uploaded_image($_FILES['foto'] ?? null);
} catch (RuntimeException $error) {
    $_SESSION['error'] = $error->getMessage();
    header("Location:tambah.php");
    exit;
}

db_execute($conn, 'INSERT INTO patroli (tanggal, lokasi, catatan, foto) VALUES (?, ?, ?, ?)', 'ssss', [
    $tanggal,
    $lokasi,
    $catatan,
    $foto,
]);

header("Location:index.php");
exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Tambah Patroli</h1>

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
class="form-control"
required>

<input
type="text"
name="lokasi"
placeholder="Lokasi Patroli"
class="form-control"
required>

<textarea
name="catatan"
class="form-control"
rows="5"
placeholder="Catatan">
</textarea>

<input
type="file"
name="foto"
class="form-control">

<button
name="simpan"
class="btn btn-primary">
Simpan
</button>

</form>

</div>

<?php include '../layouts/footer.php'; ?>