<?php

function update_login_attempts(string $username, bool $recordFailure = false, bool $clearUserFailures = false): int
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!is_string($ip) || $ip === '') {
        error_log('Login rate limit could not determine the remote address.');
        throw new RuntimeException('Pembatasan login tidak tersedia.');
    }

    $ipKey = 'ip:' . hash('sha256', $ip);
    $userKey = 'user:' . hash('sha256', strtolower(trim($username)) . "\0" . $ip);
    $keys = [$ipKey => 20, $userKey => 5];
    $now = time();
    $windowSeconds = 900;
    $storagePath = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) .
        DIRECTORY_SEPARATOR . 'penjaga-login-' . hash('sha256', dirname(__DIR__)) . '.json';

    $file = @fopen($storagePath, 'c+');
    if ($file === false) {
        error_log('Unable to open login rate-limit storage.');
        throw new RuntimeException('Pembatasan login tidak tersedia.');
    }

    $locked = false;
    try {
        if (!@flock($file, LOCK_EX)) {
            error_log('Unable to lock login rate-limit storage.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }
        $locked = true;

        $fileStatus = fstat($file);
        if ($fileStatus === false || $fileStatus['size'] > 4 * 1024 * 1024) {
            error_log('Login rate-limit storage exceeded its size limit.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }

        rewind($file);
        $contents = stream_get_contents($file);
        if ($contents === false) {
            error_log('Unable to read login rate-limit storage.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }

        $attempts = $contents === '' ? [] : json_decode($contents, true);
        if (!is_array($attempts) || json_last_error() !== JSON_ERROR_NONE) {
            error_log('Login rate-limit storage is malformed.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }

        foreach ($attempts as $key => $timestamps) {
            if (!is_string($key) || !is_array($timestamps)) {
                error_log('Login rate-limit storage has an invalid structure.');
                throw new RuntimeException('Pembatasan login tidak tersedia.');
            }

            $attempts[$key] = array_values(array_filter(
                $timestamps,
                static fn($timestamp): bool => is_int($timestamp) && $timestamp > $now - $windowSeconds
            ));
            if ($attempts[$key] === []) {
                unset($attempts[$key]);
            }
        }

        if ($clearUserFailures) {
            unset($attempts[$userKey]);
        }

        $retryAfter = 0;
        foreach ($keys as $key => $limit) {
            $timestamps = $attempts[$key] ?? [];
            if (count($timestamps) >= $limit) {
                $retryAfter = max(
                    $retryAfter,
                    $windowSeconds - ($now - min($timestamps))
                );
            }
        }

        if ($recordFailure) {
            foreach (array_keys($keys) as $key) {
                $attempts[$key] ??= [];
                $attempts[$key][] = $now;
            }

            foreach ($keys as $key => $limit) {
                $timestamps = $attempts[$key] ?? [];
                if (count($timestamps) >= $limit) {
                    $retryAfter = max(
                        $retryAfter,
                        $windowSeconds - ($now - min($timestamps))
                    );
                }
            }
        }

        if (count($attempts) > 10000) {
            error_log('Login rate-limit storage exceeded its entry limit.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }

        $encoded = json_encode($attempts, JSON_THROW_ON_ERROR);
        rewind($file);
        if (!@ftruncate($file, 0) || @fwrite($file, $encoded) !== strlen($encoded) || !@fflush($file)) {
            error_log('Unable to persist login rate-limit state.');
            throw new RuntimeException('Pembatasan login tidak tersedia.');
        }

        if (function_exists('chmod') && !@chmod($storagePath, 0600)) {
            error_log('Unable to restrict login rate-limit storage permissions.');
        }

        return max(0, $retryAfter);
    } finally {
        if ($locked) {
            @flock($file, LOCK_UN);
        }
        fclose($file);
    }
}
