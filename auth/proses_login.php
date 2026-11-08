<?php

require_once '../config/security.php';
require_once '../config/login_rate_limit.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Metode tidak diizinkan.');
}

validate_csrf_token();

$username = post_string('username', 100, true);
$password = $_POST['password'] ?? '';
if (!is_string($password) || strlen($password) > 1024) {
    http_response_code(400);
    exit('Data formulir tidak valid.');
}

try {
    $retryAfter = update_login_attempts($username);
} catch (RuntimeException $error) {
    http_response_code(503);
    exit('Login sementara tidak tersedia. Coba lagi nanti.');
}

if ($retryAfter > 0) {
    $_SESSION['error'] = 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.';
    header('Location: login.php');
    exit;
}

require_once '../config/koneksi.php';
$result = db_query($conn, 'SELECT id, nama, password FROM users WHERE username = ? LIMIT 1', 's', [$username]);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    try {
        update_login_attempts($username, false, true);
    } catch (RuntimeException $error) {
        http_response_code(503);
        exit('Login sementara tidak tersedia. Coba lagi nanti.');
    }

    session_regenerate_id(true);
    $_SESSION = [
        'login' => true,
        'id' => (int)$user['id'],
        'nama' => $user['nama'],
        '_csrf_token' => bin2hex(random_bytes(32)),
        '_last_activity' => time(),
        '_session_regenerated_at' => time(),
    ];

    header('Location: ../dashboard/');
    exit;
}

try {
    $retryAfter = update_login_attempts($username, true);
} catch (RuntimeException $error) {
    http_response_code(503);
    exit('Login sementara tidak tersedia. Coba lagi nanti.');
}

$_SESSION['error'] = 'Username atau password salah.';
if ($retryAfter > 0) {
    $_SESSION['error'] = 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.';
}
header('Location: login.php');
exit;