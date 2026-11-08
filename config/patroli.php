<?php

function patrol_status_from_notes(string $notes): string
{
    $notes = strtolower(trim($notes));
    if ($notes === '') {
        return 'Belum dinilai';
    }

    $notes = preg_replace(
        '/\b(?:tidak|belum|bukan)\s+(?:ada\s+)?(?:kerusakan|rusak|bahaya|berbahaya|darurat)\b/u',
        ' ',
        $notes
    ) ?? $notes;

    if (preg_match('/\b(?:bahaya|darurat|rusak|kerusakan|perlu tindakan|butuh tindakan|tidak berfungsi)\b/u', $notes)) {
        return 'Perlu Tindakan';
    }

    if (preg_match('/\b(?:tidak aman|kurang aman|belum aman|tidak kondusif|belum kondusif|waspada|perhatian)\b/u', $notes)) {
        return 'Waspada';
    }

    if (preg_match('/\b(?:aman|kondusif)\b/u', $notes)) {
        return 'Aman';
    }

    return 'Belum dinilai';
}

function patrol_summary_status(array $statuses): string
{
    if (in_array('Perlu Tindakan', $statuses, true)) {
        return 'Perlu Tindakan';
    }

    if (in_array('Waspada', $statuses, true)) {
        return 'Waspada';
    }

    if ($statuses !== [] && count(array_filter(
        $statuses,
        static fn(string $status): bool => $status === 'Aman'
    )) === count($statuses)) {
        return 'Aman dan Kondusif';
    }

    return 'Belum dinilai';
}
