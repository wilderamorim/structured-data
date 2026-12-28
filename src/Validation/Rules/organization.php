<?php

declare(strict_types=1);

return [
    'types' => ['Organization'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/organization',
    'checked' => '2026-12-28',
    'recommended' => [
        'address', 'alternateName', 'contactPoint', 'description', 'email', 'foundingDate', 'globalLocationNumber',
        'hasMemberProgram', 'hasMerchantReturnPolicy', 'hasShippingService', 'legalName', 'logo', 'naics', 'name',
        'numberOfEmployees', 'sameAs', 'taxID', 'telephone', 'url', 'vatID',
    ],
    // The page prefers iso6523Code over duns and leiCode.
    'recommendedOneOf' => [['iso6523Code', 'duns', 'leiCode']],
    'nested' => [
        'address' => [
            'recommended' => ['addressCountry', 'addressLocality', 'addressRegion', 'postalCode', 'streetAddress'],
            'allowText' => true,
        ],
        'contactPoint' => ['recommended' => ['email', 'telephone']],
    ],
];
