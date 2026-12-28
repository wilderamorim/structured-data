<?php

declare(strict_types=1);

// A local web server for ValidateCommandTest, run with "php -S".

$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = (string) parse_url(is_string($uri) ? $uri : '', PHP_URL_PATH);

if (preg_match('#^/redirect/(\d+)$#', $path, $matches) === 1) {
    $left = (int) $matches[1];
    header('Location: ' . ($left > 1 ? '/redirect/' . ($left - 1) : '/page'), true, 302);
    // Longer than the page: would be reported if any of it were left in the response.
    echo str_repeat(' ', 1000), '<script type="application/ld+json">{broken</script>';
} elseif ($path === '/ftp') {
    header('Location: ftp://127.0.0.1/file', true, 302);
} elseif ($path === '/page') {
    readfile(__DIR__ . '/valid.html');
} elseif ($path === '/huge') {
    // Over the limit, then silence: only a client that gives up at the limit gets an answer before its timeout.
    for ($i = 0; $i < 110; $i++) {
        echo str_repeat('a', 100_000);
    }

    flush();
    sleep(60);
} else {
    http_response_code(404);
}
