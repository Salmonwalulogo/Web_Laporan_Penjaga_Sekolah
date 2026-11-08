<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';

$id = positive_id($_GET['id'] ?? null);
$result = db_query($conn, 'SELECT * FROM jadwal WHERE id = ?', 'i', [$id]);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    http_response_code(404);
    exit('Jadwal tidak ditemukan.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    $status = post_string('status', 20, true);
    if (!valid_date($tanggal) || !in_array($status, ['Belum', 'Selesai'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }
    $jam = post_string('jam', 5, true);
    if (!valid_time($jam, true)) {
        http_response_code(400);
        exit('Jam tidak valid.');
    }

    db_execute($conn, 'UPDATE jadwal SET tanggal = ?, jam = ?, kegiatan = ?, lokasi = ?, status = ? WHERE id = ?', 'sssssi', [
        $tanggal,
        $jam,
        post_string('kegiatan', 255, true),
        post_string('lokasi', 255, true),
        $status,
        $id,
    ]);
    header('Location: index.php');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Edit Jadwal</h1>

<form method="POST" class="form-box">
<?= csrf_input() ?>

<input
type="date"
name="tanggal"
value="<?= e($data['tanggal']) ?>"
class="form-control">

<input
type="time"
name="jam"
value="<?= e($data['jam']) ?>"
class="form-control">

<input
type="text"
name="kegiatan"
value="<?= e($data['kegiatan']) ?>"
class="form-control">

<input
type="text"
name="lokasi"
value="<?= e($data['lokasi']) ?>"
class="form-control">

<select
name="status"
class="form-control">

<option
value="Belum"
<?= $data['status']=='Belum'?'selected':'' ?>>
Belum
</option>

<option
value="Selesai"
<?= $data['status']=='Selesai'?'selected':'' ?>>
Selesai
</option>

</select>

<button
name="update"
class="btn btn-success">
Update
</button>

</form>

</div>

<?php include '../layouts/footer.php'; ?>