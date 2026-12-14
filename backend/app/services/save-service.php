<?php
declare(strict_types=1);

function save_resource(string $resource, ?int $id, array $input): array
{
    $errors = [];
    $data = [];
    $old = $id
        ? one('SELECT * FROM ' . RESOURCES[$resource]['table'] . ' WHERE id=?', [$id])
        : null;
    if ($id && !$old) {
        throw new DomainException('Bản ghi không còn tồn tại.');
    }
    [$data, $errors] = match ($resource) {
        'vehicles' => validate_vehicles($input, $id, $old),
        'types' => validate_types($input, $id, $old),
        'users' => validate_users($input, $id, $old),
        'violations' => validate_violations($input, $id, $old),
        'evidence' => validate_evidence($input, $id, $old)
    };
    if ($errors) {
        return [$errors, $id];
    }
    $uploads = [];
    try {
        if (in_array($resource, ['violations', 'evidence'], true)) {
            $uploads = upload_images('images');
        }
        if ($resource === 'evidence' && !$id && !$uploads) {
            return [['images' => 'Vui lòng chọn một ảnh.'], $id];
        }
        if ($resource === 'evidence' && count($uploads) > 1) {
            throw new DomainException('Mỗi bản ghi bằng chứng chỉ nhận một ảnh.');
        }
        db()->beginTransaction();
        if ($resource === 'evidence' && $uploads) {
            $data['file_path'] = $uploads[0];
        }
        $table = RESOURCES[$resource]['table'];
        if ($id) {
            $assign = implode(',', array_map(fn($key) => "$key=?", array_keys($data)));
            query("UPDATE $table SET $assign WHERE id=?", [...array_values($data), $id]);
        } else {
            $columns = implode(',', array_keys($data));
            $placeholders = implode(',', array_fill(0, count($data), '?'));
            query("INSERT INTO $table ($columns) VALUES ($placeholders)", array_values($data));
            $id = (int) db()->lastInsertId();
        }
        if ($resource === 'violations') {
            foreach ($uploads as $path) {
                query('INSERT INTO violation_evidence(violation_id,file_path) VALUES (?,?)', [
                    $id,
                    $path
                ]);
            };
        }
        db()->commit();
        if ($resource === 'evidence' && $old && $uploads) {
            remove_image($old['file_path']);
        }
        return [[], $id];
    } catch (Throwable $error) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        foreach ($uploads as $path) {
            remove_image($path);
        }
        if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
            $key = match ($resource) {
                'vehicles' => 'license_plate',
                'types' => 'code',
                default => 'username'
            };
            return [[$key => 'Giá trị này đã tồn tại trong hệ thống.'], $id];
        }
        throw $error;
    }
}
