<?php
declare(strict_types=1);

function page_data(array $page, array $filters): array
{
    switch ($page['name']) {
        case 'lookup':
            return ['types' => filter_options()['types']];

        case 'dashboard':
            $recent = records(['page' => 1]);
            $recent['total'] = count($recent['rows']);
            $recent['pages'] = 1;
            return ['statistics' => statistics($filters), 'recent' => $recent];

        case 'listing':
            return [
                'types' => filter_options()['types'],
                'result' => listing($page['resource'], $filters)
            ];

        case 'reports':
            return array_merge(filter_options(), [
                'result' => records($filters, false, false),
                'statistics' => statistics($filters),
                'generated_at' => date('H:i · d/m/Y')
            ]);

        case 'form':
            $resource = $page['resource'];
            $values = $page['id'] ? resource_item($resource, $page['id']) : [];
            if ($resource === 'violations') {
                $values['occurred_at'] = isset($values['occurred_at'])
                    ? date('Y-m-d\\TH:i', strtotime($values['occurred_at']))
                    : date('Y-m-d\\TH:i');
            }
            if ($resource === 'evidence' && !$page['id']) {
                $values['violation_id'] = $filters['violation_id'] ?? '';
            }
            $options = filter_options();
            if ($resource === 'evidence') {
                $options['records'] = all(
                    'SELECT x.id,v.license_plate,t.name FROM violations x '
                    . 'JOIN vehicles v ON v.id=x.vehicle_id '
                    . 'JOIN violation_types t ON t.id=x.violation_type_id ORDER BY x.id DESC'
                );
            }
            return array_merge($options, ['values' => $values]);

        case 'detail':
            $record = record_detail($page['id']);
            if (!$record) {
                throw new OutOfBoundsException('Không tìm thấy hồ sơ.');
            }
            // Khách chỉ nhận những trường hiển thị trên trang tra cứu.
            if (!$page['admin']) {
                unset($record['created_by'], $record['creator_name'], $record['created_at']);
            }
            return [
                'record' => $record,
                'images' => all(
                    'SELECT * FROM violation_evidence WHERE violation_id=? ORDER BY id',
                    [$page['id']]
                )
            ];

        default:
            return [];
    }
}

/** Chỉ lấy các cột cần cho form, không gửi password_hash ra trình duyệt. */

function resource_item(string $resource, int $id): array
{
    $columns = $resource === 'users' ? 'id,username,full_name,is_active' : '*';
    $item = one('SELECT ' . $columns . ' FROM ' . RESOURCES[$resource]['table'] . ' WHERE id=?', [$id]);
    if (!$item) {
        throw new OutOfBoundsException('Bản ghi không tồn tại.');
    }
    return $item;
}
