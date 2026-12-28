<?php

declare(strict_types=1);

/** @var array{required: list<string>} $review */
$review = require __DIR__ . '/shared/review.php';

// The values the page lists for "amenityFeature.name".
$amenities = 'ac|airportShuttle|balcony|beachAccess|childFriendly|crib|elevator|fireplace|freeBreakfast|'
    . 'gymFitnessEquipment|heating|hotTub|instantBookable|ironingBoard|kitchen|microwave|outdoorGrill|ovenStove|patio|'
    . 'petsAllowed|pool|privateBeachAccess|selfCheckinCheckout|smokingAllowed|tv|washerDryer|wheelchairAccessible|wifi|'
    . 'internetType|parkingType|poolType|licenseNum';

return [
    'types' => ['VacationRental'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/vacation-rental',
    'checked' => '2026-12-28',
    'notice' => 'Google only shows vacation rentals from sites connected to Hotel Center that meet its eligibility criteria.',
    'required' => ['containsPlace', 'containsPlace.occupancy', 'containsPlace.occupancy.value', 'identifier', 'image', 'name'],
    'oneOf' => [['latitude', 'geo.latitude'], ['longitude', 'geo.longitude']],
    'recommended' => [
        'additionalType', 'address', 'aggregateRating', 'brand', 'checkinTime', 'checkoutTime',
        'containsPlace.additionalType', 'containsPlace.amenityFeature', 'containsPlace.bed', 'containsPlace.floorSize',
        'containsPlace.numberOfBathroomsTotal', 'containsPlace.numberOfBedrooms', 'containsPlace.numberOfRooms',
        'description', 'knowsLanguage', 'review',
    ],
    'minItems' => ['image' => 8],
    'numbers' => ['latitude', 'longitude', 'geo.latitude', 'geo.longitude'],
    'patterns' => [
        'containsPlace.additionalType' => '~^(EntirePlace|PrivateRoom|SharedRoom)$~D',
        'containsPlace.amenityFeature.name' => '~^(' . $amenities . ')$~D',
        'containsPlace.floorSize.unitCode' => '~^(FTK|SQFT|MTK|SQM)$~D',
    ],
    'conditional' => [[
        // The day the stay started is required for listings in France.
        'if' => ['path' => 'address.addressCountry', 'equals' => 'FR'],
        'then' => ['nested' => ['review' => ['required' => ['contentReferenceTime']]]],
    ]],
    'nested' => [
        'address' => ['recommended' => ['addressCountry', 'addressLocality', 'addressRegion', 'postalCode', 'streetAddress']],
        'containsPlace.bed' => ['recommended' => ['numberOfBeds', 'typeOfBed'], 'numbers' => ['numberOfBeds']],
        'aggregateRating' => require __DIR__ . '/shared/aggregate-rating.php',
        // Unlike other reviews, these have to be dated.
        'review' => [
            'required' => [...$review['required'], 'datePublished'],
            'recommended' => [],
            'dates' => ['datePublished', 'contentReferenceTime'],
        ] + $review,
    ],
];
