<?php

require_once __DIR__ . '/security.php';

ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

$dotenvValues = [];
$dotenvPath = dirname(__DIR__) . '/.env';
if (is_file($dotenvPath)) {
    $dotenvLines = file($dotenvPath, FILE_IGNORE_NEW_LINES);
    if ($dotenvLines === false) {
        error_log('Unable to read the application environment file.');
        http_response_code(503);
        exit('Konfigurasi layanan sementara tidak tersedia.');
    }

    $applicationKeys = [
        'PENJAGA_DB_HOST',
        'PENJAGA_DB_PORT',
        'PENJAGA_DB_NAME',
        'PENJAGA_DB_USER',
        'PENJAGA_DB_PASSWORD',
    ];
    $laravelKeys = [
        'APP_NAME',
        'APP_ENV',
        'APP_KEY',
        'APP_DEBUG',
        'APP_URL',
        'APP_TIMEZONE',
        'LOG_CHANNEL',
        'LOG_LEVEL',
        'DB_CONNECTION',
        'DB_HOST',
        'DB_PORT',
        'DB_DATABASE',
        'DB_USERNAME',
        'DB_PASSWORD',
        'CACHE_STORE',
        'SESSION_DRIVER',
        'SESSION_SECURE_COOKIE',
        'QUEUE_CONNECTION',
    ];
    foreach ($dotenvLines as $lineNumber => $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            error_log('Malformed application environment file at line ' . ($lineNumber + 1) . '.');
            http_response_code(503);
            exit('Konfigurasi layanan sementara tidak tersedia.');
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if (!in_array($key, $applicationKeys, true) && !in_array($key, $laravelKeys, true)) {
            error_log('Unsupported key in application environment file at line ' . ($lineNumber + 1) . '.');
            http_response_code(503);
            exit('Konfigurasi layanan sementara tidak tersedia.');
        }

        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && substr($value, -1) === '"') ||
                ($value[0] === "'" && substr($value, -1) === "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        $dotenvValues[$key] = $value;
    }
}

$localConfigPath = __DIR__ . '/database.local.php';
$localConfig = is_file($localConfigPath) ? require $localConfigPath : [];
$localConfig = is_array($localConfig) ? $localConfig : [];

$readConfig = static function (string $name, string $key) use ($localConfig, $dotenvValues): ?string {
    $value = getenv($name);
    if ($value !== false && $value !== '') {
        return $value;
    }

    $value = $_SERVER[$name] ?? $dotenvValues[$name] ?? $localConfig[$key] ?? null;
    if (is_int($value)) {
        return (string)$value;
    }

    return is_string($value) && $value !== '' ? $value : null;
};

$host = $readConfig('PENJAGA_DB_HOST', 'host') ?? $readConfig('DB_HOST', 'host');
$user = $readConfig('PENJAGA_DB_USER', 'user') ?? $readConfig('DB_USERNAME', 'user');
$pass = $readConfig('PENJAGA_DB_PASSWORD', 'password') ?? $readConfig('DB_PASSWORD', 'password');
$db = $readConfig('PENJAGA_DB_NAME', 'database') ?? $readConfig('DB_DATABASE', 'database');
$portValue = $readConfig('PENJAGA_DB_PORT', 'port') ?? $readConfig('DB_PORT', 'port') ?? '3306';
if (!ctype_digit($portValue) || (int)$portValue < 1 || (int)$portValue > 65535) {
    error_log('Database port configuration is invalid.');
    http_response_code(503);
    exit('Layanan sementara tidak tersedia. Hubungi administrator.');
}
$port = (int)$portValue;

if ($host === null || $user === null || $pass === null || $db === null) {
    error_log('Database configuration is incomplete. Set PENJAGA_DB_HOST, PENJAGA_DB_USER, PENJAGA_DB_PASSWORD, and PENJAGA_DB_NAME.');
    http_response_code(503);
    exit('Layanan sementara tidak tersedia. Hubungi administrator.');
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = mysqli_init();
    mysqli_options($conn, MYSQLI_OPT_CONNECT_TIMEOUT, 5);
    mysqli_real_connect($conn, $host, $user, $pass, $db, $port);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (mysqli_sql_exception $error) {
    error_log('Database connection failed: ' . $error->getMessage());
    http_response_code(503);
    exit('Layanan sementara tidak tersedia. Hubungi administrator.');
}

function db_execute(mysqli $connection, string $sql, string $types = '', array $params = []): mysqli_stmt
{
    if (strlen($types) !== count($params)) {
        throw new InvalidArgumentException('Jumlah parameter database tidak sesuai.');
    }

    try {
        $statement = mysqli_prepare($connection, $sql);
        if ($types !== '') {
            $arguments = [$types];
            foreach ($params as &$value) {
                $arguments[] = &$value;
            }
            unset($value);
            call_user_func_array([$statement, 'bind_param'], $arguments);
        }

        mysqli_stmt_execute($statement);
        return $statement;
    } catch (mysqli_sql_exception $error) {
        error_log('Database operation failed: ' . $error->getMessage());
        throw new RuntimeException('Operasi database gagal. Hubungi administrator.', 0, $error);
    }
}

function db_query(mysqli $connection, string $sql, string $types = '', array $params = []): mysqli_result
{
    $statement = db_execute($connection, $sql, $types, $params);
    $result = mysqli_stmt_get_result($statement);
    if ($result === false) {
        error_log('Database query did not return a result set.');
        throw new RuntimeException('Database query did not return a result set.');
    }

    return $result;
}