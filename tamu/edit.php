<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';

$id = positive_id($_GET['id'] ?? null);
$result = db_query($conn, 'SELECT * FROM tamu WHERE id = ?', 'i', [$id]);
$data = mysqli_fetch_assoc($result);
if (!$data) {
    http_response_code(404);
    exit('Data tamu tidak ditemukan.');
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    $status = post_string('status', 20, true);
    if (!valid_date($tanggal) || !in_array($status, ['Masuk', 'Selesai'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }
    $jamMasuk = post_string('jam_masuk', 5);
    $jamKeluar = post_string('jam_keluar', 5);
    if (!valid_time($jamMasuk) || !valid_time($jamKeluar)) {
        http_response_code(400);
        exit('Jam tidak valid.');
    }

    db_execute($conn, 'UPDATE tamu SET tanggal = ?, nama = ?, tujuan = ?, keterangan = ?, jam_masuk = ?, jam_keluar = ?, status = ? WHERE id = ?', 'sssssssi', [
        $tanggal,
        post_string('nama', 150, true),
        post_string('tujuan', 255, true),
        post_string('keterangan', 2000),
        $jamMasuk,
        $jamKeluar,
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

<h1>Edit Tamu</h1>

<form method="POST" class="form-box">
<?= csrf_input() ?>

<input
type="date"
name="tanggal"
value="<?= e($data['tanggal']) ?>"
class="form-control">

<input
type="text"
name="nama"
value="<?= e($data['nama']) ?>"
class="form-control">

<input
type="text"
name="tujuan"
value="<?= e($data['tujuan']) ?>"
class="form-control">

<textarea
name="keterangan"
class="form-control"><?= e($data['keterangan']) ?></textarea>

<input
type="time"
name="jam_masuk"
value="<?= e($data['jam_masuk']) ?>"
class="form-control">

<input
type="time"
name="jam_keluar"
value="<?= e($data['jam_keluar']) ?>"
class="form-control">

<select
name="status"
class="form-control">

<option
value="Masuk"
<?= $data['status']=="Masuk"?'selected':'' ?>>
Masuk
</option>

<option
value="Selesai"
<?= $data['status']=="Selesai"?'selected':'' ?>>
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