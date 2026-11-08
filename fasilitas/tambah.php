<?php
require_once '../config/require_login.php';
include '../config/koneksi.php';
$pageStylesheet = '../assets/css/pages/fasilitas/tambah.css';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = post_string('tanggal_cek', 10, true);
    $kondisi = post_string('kondisi', 30, true);
    if (!valid_date($tanggal) || !in_array($kondisi, ['Baik', 'Rusak Ringan', 'Rusak Berat'], true)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }

    db_execute($conn, 'INSERT INTO fasilitas (nama_fasilitas, lokasi, kondisi, catatan, tanggal_cek, petugas) VALUES (?, ?, ?, ?, ?, ?)', 'ssssss', [
        post_string('nama_fasilitas', 150, true),
        post_string('lokasi', 150, true),
        $kondisi,
        post_string('catatan', 2000),
        $tanggal,
        (string)($_SESSION['nama'] ?? ''),
    ]);
    header('Location: index.php');
    exit;
}

include '../layouts/header.php';
include '../layouts/sidebar.php';
?>



<div class="content">
    <div class="page-header">
        <h1>➕ Tambah Pengecekan Fasilitas</h1>
        <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
    </div>

    <div class="form-card">
        <form method="POST">
            <?= csrf_input() ?>
            <div class="form-group">
                <label>Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" placeholder="Contoh: Proyektor, AC, Meja Guru" required>
            </div>
            <div class="form-group">
                <label>Lokasi</label>
                <input type="text" name="lokasi" placeholder="Contoh: Ruang Kelas 1A, Perpustakaan" required>
            </div>
            <div class="form-group">
                <label>Tanggal Pengecekan</label>
                <input type="date" name="tanggal_cek" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Kondisi</label>
                <select name="kondisi" required>
                    <option value="Baik">✅ Baik</option>
                    <option value="Rusak Ringan">⚠️ Rusak Ringan</option>
                    <option value="Rusak Berat">❌ Rusak Berat</option>
                </select>
            </div>
            <div class="form-group">
                <label>Catatan Tambahan</label>
                <textarea name="catatan" rows="3" placeholder="Detail kerusakan atau catatan lain..."></textarea>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Simpan Data</button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php include '../layouts/footer.php'; ?>