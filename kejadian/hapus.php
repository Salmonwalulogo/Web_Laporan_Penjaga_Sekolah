<?php

require_once '../config/require_login.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

include '../config/koneksi.php';

$id = positive_id($_POST['id'] ?? null);

$data =
mysqli_fetch_assoc(db_query($conn, 'SELECT foto FROM kejadian WHERE id = ?', 'i', [$id]));

db_execute($conn, 'DELETE FROM kejadian WHERE id = ?', 'i', [$id]);
if (!empty($data['foto']) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $data['foto'])) {
    $photoPath = __DIR__ . '/../uploads/' . $data['foto'];
    if (is_file($photoPath)) {
        unlink($photoPath);
    }
}

header("Location:index.php");
exit;