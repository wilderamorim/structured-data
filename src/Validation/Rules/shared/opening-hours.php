<?php

declare(strict_types=1);

// openingHoursSpecification: https://developers.google.com/search/docs/appearance/structured-data/local-business
$time = '~^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d(\.\d+)?)?(Z|[+-]\d{2}(:?\d{2})?)?$~D';

return [
    'recommended' => ['opens', 'closes'],
    'dates' => ['validFrom', 'validThrough'],
    'patterns' => [
        // PublicHolidays is schema.org's value for holidays; the page lists the seven days.
        'dayOfWeek' => '~^(https?://schema\.org/)?(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday|PublicHolidays)$~D',
        'opens' => $time,
        'closes' => $time,
    ],
    // Seasonal closures have dates and no days.
    'conditional' => [['if' => ['path' => 'validFrom', 'present' => false], 'then' => ['recommended' => ['dayOfWeek']]]],
];
