<?php

require_once '../config/require_login.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax',
        ]);
    }

    session_destroy();
    header('Location: login.php');
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Metode tidak diizinkan.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logout</title>



<link rel='stylesheet' href='../assets/css/pages/auth/logout.css'>
<link rel="stylesheet" href="../assets/css/mobile.css">
</head>

<body>

<div class="loader">
🛡️
</div>

<h2>Keluar dari Sistem?</h2>

<form method="POST">
<?= csrf_input() ?>
<button type="submit" class="btn-login">Keluar</button>
<a href="../dashboard/">Batal</a>
</form>

</body>
</html>