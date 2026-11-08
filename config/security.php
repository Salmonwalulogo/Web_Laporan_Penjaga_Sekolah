<?php

function initialize_app_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');

    $isHttps = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header('Cache-Control: no-store, private');
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'; object-src 'none'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' data: https://fonts.gstatic.com; img-src 'self' data: blob:; connect-src 'self'");

    $isHttps = !empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off';
    if ($isHttps) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

function csrf_token(): string
{
    initialize_app_session();

    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf_token" value="' .
        htmlspecialchars(csrf_token(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
        '">';
}

function validate_csrf_token(): void
{
    initialize_app_session();

    $submittedToken = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (
        !is_string($submittedToken) ||
        empty($_SESSION['_csrf_token']) ||
        !hash_equals($_SESSION['_csrf_token'], $submittedToken)
    ) {
        http_response_code(403);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function post_string(string $name, int $maxLength = 2000, bool $required = false): string
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value)) {
        http_response_code(400);
        exit('Data formulir tidak valid.');
    }

    $value = trim($value);
    if (($required && $value === '') || strlen($value) > $maxLength) {
        http_response_code(400);
        exit('Data formulir tidak valid atau terlalu panjang.');
    }

    return $value;
}

function valid_date(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value;
}

function valid_time(string $value, bool $required = false): bool
{
    if ($value === '') {
        return !$required;
    }

    return preg_match('/\A(?:[01]\d|2[0-3]):[0-5]\d\z/', $value) === 1;
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_stored_image_name($value): bool
{
    return is_string($value) && preg_match('/\A[a-f0-9]{32}\.(jpg|png|gif|webp)\z/i', $value) === 1;
}

function uploaded_image_url($value): string
{
    if (!is_stored_image_name($value)) {
        return '../assets/images/logo-penjaga.svg';
    }

    return '../media.php?file=' . rawurlencode($value);
}

function positive_id($value): int
{
    if (!is_string($value) && !is_int($value)) {
        http_response_code(400);
        exit('ID tidak valid.');
    }

    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        http_response_code(400);
        exit('ID tidak valid.');
    }

    return $id;
}

initialize_app_session();
send_security_headers();
