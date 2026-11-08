<?php

require_once '../config/require_login.php';

require_once '../config/upload.php';
include '../config/koneksi.php';

$id = positive_id($_GET['id'] ?? null);

$data = db_query($conn, 'SELECT * FROM laporan_harian WHERE id = ?', 'i', [$id]);
$d = mysqli_fetch_assoc($data);

if(!$d){
    http_response_code(404);
    exit('Data laporan tidak ditemukan.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    $tanggal = post_string('tanggal', 10, true);
    $kegiatan = post_string('kegiatan', 255, true);
    $uraian = post_string('uraian', 5000);
    $status = post_string('status', 20, true);
    if (!valid_date($tanggal) || !in_array($status, ['Selesai', 'Proses'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }

    $foto = $d['foto'];

    try {
        $newPhoto = store_uploaded_image($_FILES['foto'] ?? null);
        if ($newPhoto !== '') {
            $foto = $newPhoto;
        }
    } catch (RuntimeException $error) {
        $_SESSION['error'] = $error->getMessage();
        header("Location:edit.php?id=" . $id);
        exit;
    }

    db_execute($conn, 'UPDATE laporan_harian SET tanggal = ?, kegiatan = ?, uraian = ?, status = ?, foto = ? WHERE id = ?', 'sssssi', [
        $tanggal,
        $kegiatan,
        $uraian,
        $status,
        $foto,
        $id,
    ]);

    header("Location: harian.php");
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Edit Laporan Harian</h1>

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
value="<?= e($d['tanggal']); ?>"
class="form-control"
required>

<input
type="text"
name="kegiatan"
value="<?= e($d['kegiatan']); ?>"
class="form-control"
required>

<textarea
name="uraian"
class="form-control"
rows="5"><?= e($d['uraian']); ?></textarea>

<select
name="status"
class="form-control">

<option value="Selesai" <?= $d['status']=='Selesai'?'selected':''; ?>>
Selesai
</option>

<option value="Proses" <?= $d['status']=='Proses'?'selected':''; ?>>
Proses
</option>

</select>

<?php if($d['foto']!=''){ ?>

<br>

<img
src="<?= e(uploaded_image_url($d['foto'])) ?>"
width="180">

<?php } ?>

<input
type="file"
name="foto"
class="form-control">

<button
name="simpan"
class="btn btn-primary">

Simpan Perubahan

</button>

</form>

</div>

<?php include '../layouts/footer.php'; ?>