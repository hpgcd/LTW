<?php
declare(strict_types=1);

/** Kiểm tra dữ liệu phương tiện. */
function validate_vehicles(array $input, ?int $id, ?array $old): array
{
    $errors = [];
    $data = [
        'license_plate' => plate(input_text($input, $errors, 'license_plate', 20)),
        'vehicle_type' => $input['vehicle_type'] ?? '',
        'brand' => input_text($input, $errors, 'brand', 100, false),
        'color' => input_text($input, $errors, 'color', 50, false)
    ];
    if (!preg_match('/^\d{2}[A-Z0-9]{4,13}$/', $data['license_plate'])) {
        $errors['license_plate'] = 'Biển số gồm 6–15 chữ/số, bắt đầu bằng 2 chữ số.';
    }
    if (!in_array($data['vehicle_type'], ['car', 'motorcycle', 'other'], true)) {
        $errors['vehicle_type'] = 'Chọn loại phương tiện.';
    }
    return [$data, $errors];
}
