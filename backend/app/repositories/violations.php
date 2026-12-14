<?php
declare(strict_types=1);

function record_conditions(array $filters, bool $public = false): array
{
    $parts = [];
    $params = [];
    $q = trim((string) ($filters['q'] ?? ''));
    if ($public && $q === '') {
        $parts[] = '1=0';
    }
    if ($q !== '') {
        $clean = plate($q);
        if ($public) {
            $parts[] = 'v.license_plate=?';
            $params[] = $clean;
        } else {
            $parts[] = '(v.license_plate LIKE ? OR t.name LIKE ? OR x.location LIKE ?)';
            array_push($params, '%' . $clean . '%', '%' . $q . '%', '%' . $q . '%');
        }
    }
    foreach (['vehicle_type' => 'v.vehicle_type', 'status' => 'x.status'] as $key => $column) {
        if (!empty($filters[$key])) {
            $parts[] = "$column=?";
            $params[] = $filters[$key];
        }
    }
    if (!empty($filters['type_id'])) {
        $parts[] = 'x.violation_type_id=?';
        $params[] = (int) $filters['type_id'];
    }
    foreach (['from' => '>=', 'to' => '<='] as $key => $op) {
        if (!empty($filters[$key])) {
            if (!valid_date((string) $filters[$key])) {
                throw new DomainException('Ngày lọc không hợp lệ.');
            }
            $parts[] = "x.occurred_at $op ?";
            $params[] = $filters[$key] . ($key === 'from' ? ' 00:00:00' : ' 23:59:59');
        }
    }
    if (!empty($filters['from']) && !empty($filters['to']) && $filters['from'] > $filters['to']) {
        throw new DomainException('Ngày bắt đầu phải trước hoặc bằng ngày kết thúc.');
    }
    return [$parts ? ' WHERE ' . implode(' AND ', $parts) : '', $params];
}

function record_from(): string
{
    return ' FROM violations x JOIN vehicles v ON v.id=x.vehicle_id JOIN violation_types t ON t.id=x.violation_type_id JOIN users u ON u.id=x.created_by';
}

function records(array $filters, bool $public = false, bool $paginate = true): array
{
    [$where, $params] = record_conditions($filters, $public);
    $total = (int) query('SELECT COUNT(*)' . record_from() . $where, $params)->fetchColumn();
    $limit = 10;
    $pages = max(1, (int) ceil($total / $limit));
    $page = max(1, min($pages, (int) ($filters['page'] ?? 1)));
    $orders = [
        'newest' => 'x.occurred_at DESC,x.id DESC',
        'oldest' => 'x.occurred_at ASC,x.id ASC',
        'fine_desc' => 'x.fine_amount DESC,x.id DESC',
        'fine_asc' => 'x.fine_amount ASC,x.id ASC'
    ];
    $order = $orders[$filters['sort'] ?? 'newest'] ?? $orders['newest'];
    $sql =
        'SELECT x.*,v.license_plate,v.vehicle_type,v.brand,v.color,t.code,t.name AS type_name,u.full_name AS creator_name' .
        record_from() .
        $where .
        ' ORDER BY ' .
        $order;
    if ($paginate) {
        $sql .= ' LIMIT ' . $limit . ' OFFSET ' . ($page - 1) * $limit;
    }
    return [
        'rows' => all($sql, $params),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
        'limit' => $limit
    ];
}

function record_detail(int $id): ?array
{
    return one(
        'SELECT x.*,v.license_plate,v.vehicle_type,v.brand,v.color,t.name AS type_name,t.code,t.description,u.full_name AS creator_name' .
            record_from() .
            ' WHERE x.id=?',
        [$id]
    );
}
