<?php
require_once '../config/require_login.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

include '../config/koneksi.php';

$id = positive_id($_POST['id'] ?? null);
db_execute($conn, 'DELETE FROM fasilitas WHERE id = ?', 'i', [$id]);
header("Location: index.php");
exit;
?>