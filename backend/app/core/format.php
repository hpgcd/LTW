<?php
declare(strict_types=1);

function money(mixed $value): string
{
    return number_format((float) $value, 0, ',', '.') . ' đ';
}

function when(mixed $value, bool $time = true): string
{
    return $value ? date($time ? 'd/m/Y · H:i' : 'd/m/Y', strtotime((string) $value)) : '—';
}

function plate(string $value): string
{
    return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $value) ?? '');
}

function plate_display(string $value): string
{
    if (preg_match('/^(\d{2}[A-Z]{1,2}\d?)(\d{5})$/', $value, $m)) {
        return $m[1] . '-' . substr($m[2], 0, 3) . '.' . substr($m[2], 3);
    }
    return $value;
}

function status_label(string $value): string
{
    return $value === 'processed' ? 'Đã xử lý' : 'Chưa xử lý';
}

function vehicle_label(string $value): string
{
    return ['car' => 'Ô tô', 'motorcycle' => 'Xe máy', 'other' => 'Khác'][$value] ?? $value;
}

function safe_image_url(string $path): string
{
    return url('uploads/' . rawurlencode(basename($path)));
}
