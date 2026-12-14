<?php
declare(strict_types=1);

function listing(string $resource, array $filters): array
{
    if ($resource === 'violations') {
        return records($filters);
    }
    $q = trim((string) ($filters['q'] ?? ''));
    $parts = [];
    $params = [];
    $select = match ($resource) {
        'vehicles' => 'SELECT a.* FROM vehicles a',
        'types' => 'SELECT a.* FROM violation_types a',
        'users' => 'SELECT a.id,a.username,a.full_name,a.role,a.is_active FROM users a',
        'evidence'
            => 'SELECT a.*,v.license_plate,t.name AS type_name FROM violation_evidence a JOIN violations x ON x.id=a.violation_id JOIN vehicles v ON v.id=x.vehicle_id JOIN violation_types t ON t.id=x.violation_type_id'
    };
    if ($q !== '') {
        if ($resource === 'vehicles') {
            $parts[] = '(a.license_plate LIKE ? OR a.brand LIKE ?)';
            $params = ['%' . plate($q) . '%', '%' . $q . '%'];
        } elseif ($resource === 'types') {
            $parts[] = '(a.code LIKE ? OR a.name LIKE ?)';
            $params = ['%' . $q . '%', '%' . $q . '%'];
        } elseif ($resource === 'users') {
            $parts[] = '(a.username LIKE ? OR a.full_name LIKE ?)';
            $params = ['%' . $q . '%', '%' . $q . '%'];
        } else {
            $parts[] = 'v.license_plate LIKE ?';
            $params = ['%' . plate($q) . '%'];
        }
    }
    $where = $parts ? ' WHERE ' . implode(' AND ', $parts) : '';
    $countSql = 'SELECT COUNT(*) FROM (' . $select . $where . ') AS result_count';
    $total = (int) query($countSql, $params)->fetchColumn();
    $limit = 10;
    $pages = max(1, (int) ceil($total / $limit));
    $page = max(1, min($pages, (int) ($filters['page'] ?? 1)));
    $order = ($filters['sort'] ?? 'newest') === 'oldest' ? 'ASC' : 'DESC';
    return [
        'rows' => all(
            $select .
                $where .
                ' ORDER BY a.id ' .
                $order .
                ' LIMIT ' .
                $limit .
                ' OFFSET ' .
                ($page - 1) * $limit,
            $params
        ),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'limit' => $limit
    ];
}
