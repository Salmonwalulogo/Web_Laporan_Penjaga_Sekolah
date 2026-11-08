<?php

$loginRedirectPath = 'auth/login.php';
require_once __DIR__ . '/config/require_login.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    exit('Metode tidak diizinkan.');
}

$fileName = $_GET['file'] ?? null;
if (!is_stored_image_name($fileName)) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$filePath = __DIR__ . '/uploads/' . $fileName;
if (!is_file($filePath) || !is_readable($filePath) || filesize($filePath) > 5 * 1024 * 1024) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
if ($fileInfo === false) {
    error_log('Unable to initialize MIME validation for an uploaded image.');
    http_response_code(500);
    exit('Foto tidak dapat ditampilkan.');
}
$mimeType = finfo_file($fileInfo, $filePath);
finfo_close($fileInfo);

$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(404);
    exit('Foto tidak ditemukan.');
}

header('Content-Type: ' . $mimeType);
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: inline; filename="foto.' . pathinfo($fileName, PATHINFO_EXTENSION) . '"');
header('Cross-Origin-Resource-Policy: same-origin');
readfile($filePath);
