<?php
declare(strict_types=1);

function filter_options(): array
{
    return [
        'types' => all('SELECT id,code,name,reference_fine FROM violation_types ORDER BY name'),
        'vehicles' => all(
            'SELECT id,license_plate,vehicle_type FROM vehicles ORDER BY license_plate'
        )
    ];
}
