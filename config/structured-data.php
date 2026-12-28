<?php

declare(strict_types=1);

return [

    /*
     * Who runs the site. It fills StructuredData::organization() and StructuredData::publisher() when they are called
     * without data; nothing is added to a page on its own. The keys are the methods of the Organization recipe, and
     * the empty ones are ignored.
     */
    'organization' => [
        'name' => null,
        'url' => null,
        'logo' => null,
        'sameAs' => [],
    ],

    /*
     * The site, for StructuredData::website() called without data. The keys are the methods of the WebSite recipe.
     */
    'website' => [
        'name' => null,
        'url' => null,
        'language' => null,
    ],

    /*
     * What happens when the page is rendered with invalid structured data: "off" does not check, "log" writes the
     * problems to the log and renders anyway, "throw" throws a ValidationException. When null, "log" in the local
     * environment and "off" elsewhere.
     */
    'validation' => env('STRUCTURED_DATA_VALIDATION'),

];
