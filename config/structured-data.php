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

    /*
     * The head tags of every page, for StructuredData::meta() and @metaTags; nothing is printed without that directive
     * or a call to meta(). The empty values are ignored, and what a page or its recipe says wins.
     */
    'meta' => [
        'site_name' => null,
        // The language of the pages, such as "en_US".
        'locale' => null,
        // How the title element is written, such as "{title} | Acme".
        'title_format' => null,
        'description' => null,
        // An address, or ['url' => ..., 'width' => ..., 'height' => ..., 'alt' => ...]; a path gets "app.url".
        'image' => null,
        // X accounts, such as "@acme".
        'twitter' => [
            'site' => null,
            'creator' => null,
        ],
        // Ownership tokens. Another key is used as the name of the meta tag.
        'verification' => [
            'google' => null,
            'bing' => null,
            'yandex' => null,
            'pinterest' => null,
            'facebook' => null,
        ],
        // The current address as canonical and og:url, without its query, except the parameters kept. Its host is the
        // one of the request, which the client chooses: before turning this on, list your hosts with the TrustHosts
        // middleware ($middleware->trustHosts() in bootstrap/app.php).
        'canonical' => [
            'current_url' => false,
            'keep_query' => ['page'],
        ],
    ],

];
