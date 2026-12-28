<?php

declare(strict_types=1);

return [
    'types' => ['JobPosting'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/job-posting',
    'checked' => '2026-12-28',
    'required' => ['datePosted', 'description', 'hiringOrganization', 'title'],
    // "jobLocationType" and "applicantLocationRequirements" are only for remote jobs.
    'recommended' => ['baseSalary', 'directApply', 'employmentType', 'identifier', 'validThrough'],
    'dates' => ['datePosted', 'validThrough'],
    'patterns' => [
        'employmentType' => '~^(FULL_TIME|PART_TIME|CONTRACTOR|TEMPORARY|INTERN|VOLUNTEER|PER_DIEM|OTHER)$~D',
        'jobLocationType' => '~^TELECOMMUTE$~D',
    ],
    'conditional' => [
        // An office job needs a location; a fully remote one may give only where applicants live.
        ['if' => ['path' => 'jobLocationType', 'present' => false], 'then' => ['required' => ['jobLocation']]],
        ['if' => ['path' => 'jobLocationType', 'present' => true], 'then' => [
            'recommended' => ['applicantLocationRequirements'],
            'conditional' => [[
                // "At least one country is required"; states alone need the country of a job location.
                'if' => ['path' => 'applicantLocationRequirements', 'lacksType' => 'Country'],
                'then' => ['required' => ['jobLocation']],
            ]],
        ]],
        ['if' => ['path' => 'experienceInPlaceOfEducation', 'equals' => true], 'then' => [
            'required' => ['experienceRequirements', 'educationRequirements'],
        ]],
    ],
    'nested' => [
        'hiringOrganization' => ['required' => ['name']],
        'jobLocation' => ['required' => ['address']],
        'jobLocation.address' => [
            'required' => ['addressCountry'],
            'recommended' => ['addressLocality', 'addressRegion', 'postalCode', 'streetAddress'],
        ],
        'applicantLocationRequirements' => ['required' => ['name']],
        'baseSalary' => ['recommended' => ['currency', 'value']],
        'baseSalary.value' => [
            'recommended' => ['unitText'],
            'recommendedOneOf' => [['value', 'minValue']],
            'numbers' => ['value', 'minValue', 'maxValue'],
            'patterns' => ['unitText' => '~^(HOUR|DAY|WEEK|MONTH|YEAR)$~D'],
        ],
        'educationRequirements' => [
            'allowText' => true,
            'patterns' => ['credentialCategory' => '~^(high school|associate degree|bachelor degree|professional certificate|postgraduate degree)$~D'],
        ],
        'experienceRequirements' => ['allowText' => true, 'numbers' => ['monthsOfExperience']],
    ],
];
