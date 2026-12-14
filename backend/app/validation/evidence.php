<?php
declare(strict_types=1);

/** Kiểm tra dữ liệu ảnh bằng chứng. */
function validate_evidence(array $input, ?int $id, ?array $old): array
{
    $errors = [];
    $record = integer_value($input['violation_id'] ?? '');
    $data = ['violation_id' => $record];
    if (!$record || !one('SELECT id FROM violations WHERE id=?', [$record])) {
        $errors['violation_id'] = 'Chọn hồ sơ tồn tại.';
    }
    if (!$id && ($_FILES['images']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        $errors['images'] = 'Vui lòng chọn một ảnh.';
    }
    return [$data, $errors];
}
