<?php
require_once '../config/require_login.php';

include '../config/koneksi.php';
$pageStylesheet = '../assets/css/pages/fasilitas/index.css';
include '../layouts/header.php';
include '../layouts/sidebar.php';

$data = mysqli_query($conn, "SELECT * FROM fasilitas ORDER BY tanggal_cek DESC");
?>



<div class="content">

    <div class="page-header">
        <h1>🏫 Data Pengecekan Fasilitas Sekolah</h1>
        <a href="tambah.php" class="btn btn-primary">➕ Tambah Pengecekan</a>
    </div>

    <?php if (mysqli_num_rows($data) > 0): ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Cek</th>
                    <th>Nama Fasilitas</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Petugas</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($d = mysqli_fetch_assoc($data)):
                    $badge_class = ($d['kondisi'] == 'Baik') ? 'bg-baik' : (($d['kondisi'] == 'Rusak Ringan') ? 'bg-ringan' : 'bg-berat');
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= date('d/m/Y', strtotime($d['tanggal_cek'])) ?></td>
                    <td><b><?= htmlspecialchars($d['nama_fasilitas']) ?></b></td>
                    <td><?= htmlspecialchars($d['lokasi']) ?></td>
                    <td><span class="badge <?= e($badge_class) ?>"><?= e($d['kondisi']) ?></span></td>
                                        <td><?= e($d['petugas']) ?></td>
                                        <td class="extracted-style-1"><?= e($d['catatan'] ?: '-') ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$d['id'] ?>" class="btn btn-warning btn-sm">✏️</a>
                        <form method="POST" action="hapus.php" class="inline-form">
                            <?= csrf_input() ?>
                            <input type="hidden" name="id" value="<?= (int)$d['id'] ?>">
                            <button type="submit" class="btn btn-danger btn-sm" data-confirm="Hapus data ini?">🗑️</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php else: ?>

    <div class="empty-state">
        <div class="empty-icon">🏫</div>
        <h3>Belum Ada Data Pengecekan Fasilitas</h3>
        <p>Klik tombol <strong>"+ Tambah Pengecekan"</strong> untuk memulai.</p>
    </div>

    <?php endif; ?>

</div>

<?php include '../layouts/footer.php'; ?>