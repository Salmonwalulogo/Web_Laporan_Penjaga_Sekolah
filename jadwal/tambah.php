<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';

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

    db_execute($conn, 'INSERT INTO jadwal (tanggal, jam, kegiatan, lokasi, status) VALUES (?, ?, ?, ?, ?)', 'sssss', [
        $tanggal,
        $jam,
        post_string('kegiatan', 255, true),
        post_string('lokasi', 255, true),
        $status,
    ]);
    header('Location: index.php');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Tambah Jadwal</h1>

<form method="POST" class="form-box">
<?= csrf_input() ?>

<label>Tanggal</label>

<input
type="date"
name="tanggal"
class="form-control"
required>

<label>Jam</label>

<input
type="time"
name="jam"
class="form-control"
required>

<label>Kegiatan</label>

<input
type="text"
name="kegiatan"
class="form-control"
required>

<label>Lokasi</label>

<input
type="text"
name="lokasi"
class="form-control"
required>

<label>Status</label>

<select
name="status"
class="form-control">

<option value="Belum">
Belum
</option>

<option value="Selesai">
Selesai
</option>

</select>

<button
name="simpan"
class="btn btn-primary">
Simpan
</button>

</form>

</div>

<?php include '../layouts/footer.php'; ?>