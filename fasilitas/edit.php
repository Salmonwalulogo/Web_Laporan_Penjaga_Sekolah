<?php
require_once '../config/require_login.php';
include '../config/koneksi.php';
$pageStylesheet = '../assets/css/pages/fasilitas/edit.css';

$id = positive_id($_GET['id'] ?? null);
$data = db_query($conn, 'SELECT * FROM fasilitas WHERE id = ?', 'i', [$id]);
$d = mysqli_fetch_assoc($data);

if (!$d) {
    http_response_code(404);
    exit('Data fasilitas tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = post_string('tanggal_cek', 10, true);
    $kondisi = post_string('kondisi', 30, true);
    if (!valid_date($tanggal) || !in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }
    db_execute($conn, 'UPDATE fasilitas SET nama_fasilitas = ?, lokasi = ?, kondisi = ?, catatan = ?, tanggal_cek = ? WHERE id = ?', 'sssssi', [
        post_string('nama_fasilitas', 150, true),
        post_string('lokasi', 150, true),
        $kondisi,
        post_string('catatan', 2000),
        $tanggal,
        $id,
    ]);
    header('Location: index.php');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>

<!-- Gunakan style yang sama dengan tambah.php -->


<div class="content">
    <div class="page-header">
        <h1>✏️ Edit Pengecekan Fasilitas</h1>
        <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
    </div>
    <div class="form-card">
        <form method="POST">
            <?= csrf_input() ?>
            <div class="form-group">
                <label>Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" value="<?= e($d['nama_fasilitas']) ?>" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" value="<?= e($d['lokasi']) ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Pengecekan</label>
                <input type="date" name="tanggal_cek" value="<?= e($d['tanggal_cek']) ?>" required>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" required>
                    <option value="Baik" <?= $d['kondisi'] == 'Baik' ? 'selected' : '' ?>>✅ Baik</option>
                    <option value="Rusak Ringan" <?= $d['kondisi'] == 'Rusak Ringan' ? 'selected' : '' ?>>⚠️ Rusak Ringan</option>
                    <option value="Rusak Berat" <?= $d['kondisi'] == 'Rusak Berat' ? 'selected' : '' ?>>❌ Rusak Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Catatan Tambahan</label>
                <textarea name="catatan" rows="3"><?= e($d['catatan']) ?></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Update Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php include '../layouts/footer.php'; ?>