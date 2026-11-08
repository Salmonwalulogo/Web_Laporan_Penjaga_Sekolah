<?php

require_once '../config/require_login.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

include '../config/koneksi.php';

$id = positive_id($_POST['id'] ?? null);
$result = db_query($conn, 'SELECT foto FROM laporan_harian WHERE id = ?', 'i', [$id]);
$row = mysqli_fetch_assoc($result);
db_execute($conn, 'DELETE FROM laporan_harian WHERE id = ?', 'i', [$id]);
if (!empty($row['foto']) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $row['foto'])) {
    $photoPath = __DIR__ . '/../uploads/' . $row['foto'];
    if (is_file($photoPath)) {
        unlink($photoPath);
    }
}

header('Location: harian.php');
exit;