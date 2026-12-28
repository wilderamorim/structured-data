<?php

declare(strict_types=1);

$person = ['required' => ['@type', 'name'], 'recommended' => ['sameAs']];

$action = ['required' => ['target']];
$target = [
    'required' => ['urlTemplate', 'actionPlatform'],
    'urls' => ['urlTemplate'],
    'patterns' => ['actionPlatform' => '~^https?://schema\.org/(DesktopWebPlatform|AndroidPlatform|IOSPlatform)$~D'],
];
$offer = [
    'required' => ['category', 'eligibleRegion'],
    'recommended' => ['availabilityStarts', 'availabilityEnds'],
    // The page's own examples write "Subscription".
    'patterns' => ['category' => '~^(nologinrequired|free|subscription|rental|purchase)$~iD'],
    'numbers' => ['price'],
    'conditional' => [[
        'if' => ['path' => 'category', 'equals' => ['purchase', 'rental', 'Purchase', 'Rental']],
        'then' => ['required' => ['price'], 'recommended' => ['priceCurrency']],
    ]],
    'nested' => ['eligibleRegion' => ['required' => ['name']]],
];

$edition = [
    'types' => ['Book'],
    'required' => ['@id', 'bookFormat', 'inLanguage', 'potentialAction'],
    'oneOf' => [['isbn', 'identifier']],
    'urls' => ['url', 'sameAs'],
    'patterns' => [
        'bookFormat' => '~^https?://schema\.org/(AudiobookFormat|EBook|Hardcover|Paperback)$~D',
        'inLanguage' => '~^[a-z]{2}$~D',
        'isbn' => '~^\d{13}$~D',
    ],
    'nested' => [
        'author' => $person,
        'identifier' => [
            'required' => ['propertyID', 'value'],
            'patterns' => ['propertyID' => '~^(OCLC_NUMBER|LCCN|JP_E-CODE)$~D'],
        ],
        'potentialAction' => [
            ['types' => ['ReadAction'], 'required' => ['target', 'expectsAcceptanceOf'], 'nested' => ['target' => $target, 'expectsAcceptanceOf' => $offer]],
            ['types' => ['BorrowAction'], 'required' => ['target', 'lender'], 'nested' => ['target' => $target, 'lender' => ['required' => ['@id']]]],
        ],
    ],
];

$work = [
    'types' => ['Book'],
    'required' => ['@id', 'author', 'name', 'url', 'workExample'],
    'recommended' => ['sameAs'],
    'urls' => ['url', 'sameAs'],
    'nested' => ['author' => $person, 'workExample' => $edition],
];

$system = [
    'types' => ['LibrarySystem'],
    'required' => ['@id', 'additionalProperty', 'member', 'name', 'url'],
    'urls' => ['url'],
    'nested' => [
        'additionalProperty' => [
            'required' => ['name', 'value'],
            'patterns' => [
                'name' => '~^librarytype$~D',
                'value' => '~^(public|academic|corporate|government|school|special)$~D',
            ],
        ],
        'member' => [
            'required' => ['@id', 'name', 'location'],
            'nested' => ['location' => [
                'required' => ['addressCountry'],
                'recommended' => ['streetAddress', 'addressLocality', 'addressRegion', 'postalCode'],
            ]],
        ],
    ],
];

return [
    'types' => ['DataFeed'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/book',
    'checked' => '2026-12-28',
    // Only a feed of books or libraries is a book actions feed.
    'when' => [['path' => 'dataFeedElement', 'type' => ['Book', 'LibrarySystem']]],
    'notice' => 'Book actions have limited access: Google only takes feeds from book providers it accepted.',
    'required' => ['dataFeedElement', 'dateModified'],
    'dates' => ['dateModified'],
    'nested' => ['dataFeedElement' => [$work, $system]],
];
