<?php

require_once '../config/require_login.php';
include '../config/koneksi.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $tanggal = post_string('tanggal', 10, true);
    if (!valid_date($tanggal)) {
        http_response_code(400);
        exit('Tanggal tidak valid.');
    }
    $jamMasuk = post_string('jam_masuk', 5);
    $jamKeluar = post_string('jam_keluar', 5);
    if (!valid_time($jamMasuk) || !valid_time($jamKeluar)) {
        http_response_code(400);
        exit('Jam tidak valid.');
    }

    $status = post_string('status', 20, true);
    if (!in_array($status, ['Masuk', 'Selesai'], true)) {
        http_response_code(400);
        exit('Status tidak valid.');
    }

    db_execute($conn, 'INSERT INTO tamu (tanggal, nama, tujuan, keterangan, jam_masuk, jam_keluar, status) VALUES (?, ?, ?, ?, ?, ?, ?)', 'sssssss', [
        $tanggal,
        post_string('nama', 150, true),
        post_string('tujuan', 255, true),
        post_string('keterangan', 2000),
        $jamMasuk,
        $jamKeluar,
        $status,
    ]);

    header('Location: index.php');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Tambah Tamu</h1>

<form method="POST" class="form-box">
<?= csrf_input() ?>

<input
type="date"
name="tanggal"
class="form-control"
required>

<input
type="text"
name="nama"
placeholder="Nama Tamu"
class="form-control"
required>

<input
type="text"
name="tujuan"
placeholder="Tujuan"
class="form-control"
required>

<textarea
name="keterangan"
class="form-control"
placeholder="Keterangan">
</textarea>

<label>Jam Masuk</label>

<input
type="time"
name="jam_masuk"
class="form-control">

<label>Jam Keluar</label>

<input
type="time"
name="jam_keluar"
class="form-control">

<select
name="status"
class="form-control">

<option value="Masuk">
Masuk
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