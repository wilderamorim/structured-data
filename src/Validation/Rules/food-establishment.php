<?php

declare(strict_types=1);

/** @var array{recommended: list<string>} $business */
$business = require __DIR__ . '/local-business.php';

// The local business page asks food establishments for their menu and cuisine.
return [
    'types' => ['FoodEstablishment'],
    'recommended' => [...$business['recommended'], 'menu', 'servesCuisine'],
] + $business;
