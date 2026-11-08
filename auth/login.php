<?php

require_once '../config/security.php';

if(isset($_SESSION['login'])){
    header("Location: ../dashboard/");
    exit;
}

?>

<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Penjaga Sekolah</title>
<link rel="icon" type="image/svg+xml" href="../assets/images/logo-penjaga.svg">

<link rel="stylesheet"
href="../assets/css/style.css">
<link rel="stylesheet"
href="../assets/css/mobile.css">

</head>

<body>

<canvas id="stars"></canvas> <canvas id="particles"></canvas>

<div class="login-container">

<div class="login-box">

<div class="login-logo">
<img src="../assets/images/logo-penjaga.svg" alt="Logo Penjaga Sekolah">
</div>

<h2>Login Penjaga Sekolah</h2>

<p class="login-subtitle">
Sistem Monitoring Penjaga Sekolah
</p>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert-error">

<?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?>

</div>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<form
action="proses_login.php"
method="POST">

<?= csrf_input() ?>

<input
type="text"
name="username"
placeholder="Username"
class="form-control"
autocomplete="username"
maxlength="100"
required>

<div class="password-box">

<input
type="password"
name="password"
id="password"
placeholder="Password"
class="form-control"
autocomplete="current-password"
required>

<span
class="toggle-password"
data-toggle-password>

👁️

</span>

</div>

<button
type="submit"
class="btn-login">

Masuk

</button>

</form>

</div>

</div>

<script src='../assets/js/pages/auth/login.js'></script>

<script src="../assets/js/stars.js"></script>

<script src="../assets/js/particles.js"></script>

</body>
</html>
