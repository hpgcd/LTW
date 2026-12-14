<?php
declare(strict_types=1);

/** Kiểm tra dữ liệu hồ sơ vi phạm. */
function validate_violations(array $input, ?int $id, ?array $old): array
{
    $errors = [];
    $vehicleId = integer_value($input['vehicle_id'] ?? '');
    $violationTypeId = integer_value($input['violation_type_id'] ?? '');
    $occurredAt = str_replace('T', ' ', trim((string) ($input['occurred_at'] ?? '')));
    $data = [
        'vehicle_id' => $vehicleId,
        'violation_type_id' => $violationTypeId,
        'occurred_at' => $occurredAt,
        'location' => input_text($input, $errors, 'location', 255),
        'latitude' => null,
        'longitude' => null,
        'fine_amount' => $input['fine_amount'] ?? '',
        'status' => $input['status'] ?? 'pending'
    ];
    if (!$vehicleId || !one('SELECT id FROM vehicles WHERE id=?', [$vehicleId])) {
        $errors['vehicle_id'] = 'Chọn phương tiện có trong hệ thống.';
    }
    if (!$violationTypeId || !one('SELECT id FROM violation_types WHERE id=?', [$violationTypeId])) {
        $errors['violation_type_id'] = 'Chọn loại vi phạm có trong hệ thống.';
    }
    if (!valid_date($occurredAt, 'Y-m-d H:i')) {
        $errors['occurred_at'] = 'Ngày giờ không hợp lệ.';
    }
    if (!amount_valid($data['fine_amount'])) {
        $errors['fine_amount'] = 'Nhập số tiền nguyên không âm, tối đa 12 chữ số.';
    }
    if (!in_array($data['status'], ['pending', 'processed'], true)) {
        $errors['status'] = 'Trạng thái không hợp lệ.';
    }
    $latitude = trim((string) ($input['latitude'] ?? ''));
    $longitude = trim((string) ($input['longitude'] ?? ''));
    if ($latitude !== '' || $longitude !== '') {
        if (
            !is_numeric($latitude) ||
            !is_numeric($longitude) ||
            (float) $latitude < -90 ||
            (float) $latitude > 90 ||
            (float) $longitude < -180 ||
            (float) $longitude > 180
        ) {
            $errors['latitude'] =
                'Nhập đủ vĩ độ (-90…90) và kinh độ (-180…180), hoặc để trống cả hai.';
        } else {
            $data['latitude'] = $latitude;
            $data['longitude'] = $longitude;
        }
    }
    if (!$id) {
        $data['created_by'] = (int) $_SESSION['user_id'];
    }
    return [$data, $errors];
}
