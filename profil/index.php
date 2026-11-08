<?php

require_once '../config/require_login.php';

require_once '../config/upload.php';
include '../config/koneksi.php';

$id = positive_id($_SESSION['id'] ?? null);
$user = mysqli_fetch_assoc(db_query($conn, 'SELECT id, nama, username, password, foto FROM users WHERE id = ?', 'i', [$id]));
if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: ../auth/login.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['simpan'])) {

$nama = post_string('nama', 150, true);
$username = post_string('username', 100, true);
if (strlen($username) < 3 || !preg_match('/\A[a-zA-Z0-9._-]+\z/', $username)) {
    $_SESSION['error'] = 'Username minimal 3 karakter dan hanya boleh memakai huruf, angka, titik, garis bawah, atau tanda hubung.';
    header('Location: index.php');
    exit;
}

$duplicateUsername = db_query(
    $conn,
    'SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1',
    'si',
    [$username, $id]
);
if (mysqli_fetch_assoc($duplicateUsername)) {
    $_SESSION['error'] = 'Username tersebut sudah digunakan. Pilih username lain.';
    header('Location: index.php');
    exit;
}

$foto = $user['foto'];

try {
    $newPhoto = store_uploaded_image($_FILES['foto'] ?? null);
    if ($newPhoto !== '') {
        $foto = $newPhoto;
    }
} catch (RuntimeException $error) {
    $_SESSION['error'] = $error->getMessage();
    header("Location:index.php");
    exit;
}

db_execute($conn, 'UPDATE users SET nama = ?, username = ?, foto = ? WHERE id = ?', 'sssi', [
    $nama,
    $username,
    $foto,
    $id,
]);

$_SESSION['nama'] = $nama;

$_SESSION['success'] = 'Profil berhasil diperbarui.';
header("Location:index.php");
exit;

}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['password'])) {

    $passwordLama = $_POST['password_lama'] ?? '';
    $passwordBaru = $_POST['password_baru'] ?? '';
    $passwordKonfirmasi = $_POST['password_konfirmasi'] ?? '';
    if (
        !is_string($passwordLama) ||
        !is_string($passwordBaru) ||
        !is_string($passwordKonfirmasi) ||
        !password_verify($passwordLama, $user['password']) ||
        strlen($passwordBaru) < 12 ||
        strlen($passwordBaru) > 1024 ||
        !hash_equals($passwordBaru, $passwordKonfirmasi)
    ) {
        $_SESSION['error'] = 'Password lama salah, password baru minimal 12 karakter, atau konfirmasi tidak cocok.';
        header('Location: index.php');
        exit;
    }

$passwordBaru =
password_hash(
 $passwordBaru,
PASSWORD_DEFAULT
);

db_execute($conn, 'UPDATE users SET password = ? WHERE id = ?', 'si', [$passwordBaru, $id]);

$_SESSION['success'] = 'Password berhasil diubah.';
header("Location:index.php");
exit;

}

include '../layouts/header.php';
include '../layouts/sidebar.php';

?>

<div class="content">

<h1>Profil Penjaga</h1>

<?php if (!empty($_SESSION['success'])): ?>
<div class="alert-success" role="status"><?= htmlspecialchars($_SESSION['success'], ENT_QUOTES, 'UTF-8'); ?></div>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-error"><?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="profile-card">

<div class="profile-left">

<?php if($user['foto']) : ?>

<img
src="<?= e(uploaded_image_url($user['foto'])) ?>"
class="profile-img">

<?php else : ?>

<img
src="../assets/uploads/penjaga.png"
class="profile-img">

<?php endif; ?>

</div>

<div class="profile-right">

<form method="POST"
enctype="multipart/form-data">
<?= csrf_input() ?>

<label>Nama</label>

<input
type="text"
name="nama"
value="<?= e($user['nama']) ?>"
class="form-control"
maxlength="150"
required>

<label>Username</label>

<input
type="text"
name="username"
value="<?= e($user['username']) ?>"
class="form-control"
maxlength="100"
required>

<label>Foto Profil</label>

<input
type="file"
name="foto"
class="form-control">

<button
name="simpan"
class="btn btn-primary">
Simpan Profil
</button>

</form>

<hr>

<h3>Ganti Password</h3>

<form method="POST">
<?= csrf_input() ?>

<input
type="password"
name="password_lama"
placeholder="Password Lama"
autocomplete="current-password"
required
class="form-control">

<input
type="password"
name="password_baru"
placeholder="Password Baru (minimal 12 karakter)"
minlength="12"
autocomplete="new-password"
required
class="form-control">

<input
type="password"
name="password_konfirmasi"
placeholder="Konfirmasi Password Baru"
minlength="12"
autocomplete="new-password"
required
class="form-control">

<button
name="password"
class="btn btn-success">
Ubah Password
</button>

</form>

</div>

</div>

</div>

<?php include '../layouts/footer.php'; ?>