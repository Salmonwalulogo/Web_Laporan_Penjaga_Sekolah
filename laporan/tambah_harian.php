<?php

require_once '../config/require_login.php';
require_once '../config/upload.php';
include '../config/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    $status = post_string('status', 20, true);
    if (!valid_date($tanggal) || !in_array($status, ['Selesai', 'Proses'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }
    $kegiatan = post_string('kegiatan', 255, true);
    $uraian = post_string('uraian', 5000);

try {
    $foto = store_uploaded_image($_FILES['foto'] ?? null);
} catch (RuntimeException $error) {
    $_SESSION['error'] = $error->getMessage();
    header("Location:tambah_harian.php");
    exit;
}

db_execute($conn, 'INSERT INTO laporan_harian (tanggal, kegiatan, uraian, status, foto) VALUES (?, ?, ?, ?, ?)', 'sssss', [
    $tanggal,
    $kegiatan,
    $uraian,
    $status,
    $foto,
]);

header("Location:harian.php");
exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Tambah Laporan Harian</h1>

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
name="kegiatan"
placeholder="Kegiatan"
class="form-control"
required>

<textarea
name="uraian"
class="form-control"
rows="5"
placeholder="Uraian kegiatan">
</textarea>

<select
name="status"
class="form-control">

<option value="Selesai">
Selesai
</option>

<option value="Proses">
Proses
</option>

</select>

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