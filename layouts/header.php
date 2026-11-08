<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Sistem Penjaga Sekolah</title>

<link rel="stylesheet"
href="../assets/css/style.css">

<link rel="stylesheet"
href="../assets/css/sidebar.css">

<?php if (!empty($pageStylesheet)): ?>
<link rel="stylesheet"
href="<?= htmlspecialchars($pageStylesheet, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>

<link rel="stylesheet"
href="../assets/css/mobile.css?v=<?= filemtime(__DIR__ . '/../assets/css/mobile.css'); ?>">

</head>

<body>

<?php if (!empty($_SESSION['error'])): ?>
<div class="alert-error" role="alert">
<?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?>
</div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<canvas id="stars"></canvas>
<canvas id="particles"></canvas>

<button
    type="button"
    class="sidebar-toggle"
    aria-label="Buka menu navigasi"
    aria-expanded="false"
    aria-controls="app-sidebar">
    <span aria-hidden="true">☰</span>
</button>
<div class="sidebar-backdrop" data-sidebar-close></div>

<script src="../assets/js/stars.js"></script>
<script src="../assets/js/particles.js"></script>
<script src="../assets/js/actions.js"></script>