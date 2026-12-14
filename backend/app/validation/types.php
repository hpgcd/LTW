<?php
declare(strict_types=1);

/** Kiểm tra dữ liệu loại vi phạm. */
function validate_types(array $input, ?int $id, ?array $old): array
{
    $errors = [];
    $data = [
        'code' => strtoupper(input_text($input, $errors, 'code', 20)),
        'name' => input_text($input, $errors, 'name', 255),
        'description' => input_text($input, $errors, 'description', 6000, false),
        'reference_fine' => $input['reference_fine'] ?? ''
    ];
    if (!preg_match('/^[A-Z0-9_-]+$/', $data['code'])) {
        $errors['code'] = 'Mã lỗi chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới.';
    }
    if (!amount_valid($data['reference_fine'])) {
        $errors['reference_fine'] = 'Nhập số tiền nguyên không âm, tối đa 12 chữ số.';
    }
    return [$data, $errors];
}
