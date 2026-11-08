<?php

require_once __DIR__ . '/security.php';

$loginRedirectPath = $loginRedirectPath ?? '../auth/login.php';

if (empty($_SESSION['login'])) {
    header('Location: ' . $loginRedirectPath);
    exit;
}

$now = time();
$lastActivity = $_SESSION['_last_activity'] ?? $now;
if (!is_int($lastActivity) || $now - $lastActivity > 1800) {
    $_SESSION = [];
    session_destroy();
    header('Location: ' . $loginRedirectPath);
    exit;
}

if (($now - (int)($_SESSION['_session_regenerated_at'] ?? 0)) > 900) {
    session_regenerate_id(true);
    $_SESSION['_session_regenerated_at'] = $now;
}
$_SESSION['_last_activity'] = $now;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    validate_csrf_token();
}
