<?php
declare(strict_types=1);

function integer_value(mixed $value): ?int
{
    $value = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value === false ? null : $value;
}

function amount_valid(mixed $value): bool
{
    return preg_match('/^\d{1,12}$/', (string) $value) === 1;
}

function valid_date(string $value, string $format = 'Y-m-d'): bool
{
    $date = DateTimeImmutable::createFromFormat('!' . $format, $value);
    return $date !== false && $date->format($format) === $value;
}

/** Đọc ô nhập văn bản, kiểm tra bắt buộc và độ dài. */
function input_text(array $input, array &$errors, string $key, int $max, bool $required = true): string
{
    $value = trim((string) ($input[$key] ?? ''));
    if ($required && $value === '') {
        $errors[$key] = 'Vui lòng nhập thông tin này.';
    } elseif (mb_strlen($value) > $max) {
        $errors[$key] = "Tối đa $max ký tự.";
    }
    return $value;
}
