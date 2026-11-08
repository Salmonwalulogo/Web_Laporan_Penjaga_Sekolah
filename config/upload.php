<?php

function store_uploaded_image(?array $upload): string
{
    if ($upload === null || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Unggahan foto gagal. Silakan coba lagi.');
    }

    if (($upload['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('Ukuran foto maksimal 5 MB.');
    }

    $temporaryPath = $upload['tmp_name'] ?? '';
    if ($temporaryPath === '' || !is_uploaded_file($temporaryPath)) {
        throw new RuntimeException('File foto tidak valid.');
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($fileInfo === false) {
        throw new RuntimeException('Validasi foto tidak tersedia di server.');
    }

    $mimeType = finfo_file($fileInfo, $temporaryPath);
    finfo_close($fileInfo);

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $imageInfo = getimagesize($temporaryPath);
    if (
        !isset($allowedTypes[$mimeType]) ||
        $imageInfo === false ||
        ($imageInfo['mime'] ?? '') !== $mimeType ||
        ($imageInfo[0] ?? 0) < 1 ||
        ($imageInfo[1] ?? 0) < 1 ||
        ($imageInfo[0] ?? 0) > 6000 ||
        ($imageInfo[1] ?? 0) > 6000 ||
        ($imageInfo[0] * $imageInfo[1]) > 20000000
    ) {
        throw new RuntimeException('Format foto harus JPG, PNG, GIF, atau WebP.');
    }

    $fileName = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
    $destination = __DIR__ . '/../uploads/' . $fileName;

    if (!move_uploaded_file($temporaryPath, $destination)) {
        throw new RuntimeException('Foto gagal disimpan. Silakan coba lagi.');
    }

    return $fileName;
}
