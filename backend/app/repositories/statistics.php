<?php
declare(strict_types=1);

function statistics(array $filters): array
{
    [$where, $params] = record_conditions($filters);
    $summary = one(
        "SELECT COUNT(*) AS total,COALESCE(SUM(x.status='pending'),0) AS pending,COALESCE(SUM(x.status='processed'),0) AS processed,COALESCE(SUM(x.fine_amount),0) AS fine" .
            record_from() .
            $where,
        $params
    );
    $months = all(
        "SELECT DATE_FORMAT(x.occurred_at,'%Y-%m') AS month,COUNT(*) AS total" .
            record_from() .
            $where .
            ' GROUP BY month ORDER BY month',
        $params
    );
    $types = all(
        'SELECT t.name,COUNT(*) AS total' .
            record_from() .
            $where .
            ' GROUP BY t.id,t.name ORDER BY total DESC LIMIT 6',
        $params
    );
    return [
        'summary' => $summary,
        'months' => $months,
        'types' => $types,
        'vehicles' => (int) query('SELECT COUNT(*) FROM vehicles')->fetchColumn()
    ];
}
