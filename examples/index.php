<?php

declare(strict_types=1);

/*
 * Shows every recipe with its code, its JSON and its validation report:
 *
 *     php -S localhost:8000 -t examples
 */

require __DIR__ . '/../vendor/autoload.php';

use ElePHPant\StructuredData\Validation\Validator;

$recipes = array_map(static fn(string $file): string => basename($file, '.php'), glob(__DIR__ . '/recipes/*.php') ?: []);
$asked = $_GET['recipe'] ?? null;
$recipe = is_string($asked) && in_array($asked, $recipes, true) ? $asked : 'product';
$file = __DIR__ . "/recipes/{$recipe}.php";

ob_start();
require $file;
$output = (string) ob_get_clean();

// The book feed is a JSON file; everything else is a script element.
$isScript = str_starts_with($output, '<script');
$validator = new Validator();
$report = $isScript ? $validator->validateHtml($output) : $validator->validateJson($output);
$json = json_encode(
    json_decode($isScript ? strip_tags($output) : $output, false),
    JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE,
);
$text = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $text($recipe) ?> | Structured Data examples</title>
    <?= $isScript ? $output : '' ?>

    <style>
        :root { color-scheme: light dark; --line: light-dark(#d6dedd, #33403f); --soft: light-dark(#f3f7f6, #18211f); --brand: light-dark(#0f766e, #5eead4); }
        * { box-sizing: border-box; }
        body { margin: 0; font: 16px/1.5 system-ui, sans-serif; display: grid; grid-template-columns: 220px minmax(0, 1fr); min-height: 100vh; }
        nav { border-right: 1px solid var(--line); padding: 24px 16px; }
        nav a { display: block; padding: 4px 8px; border-radius: 6px; color: inherit; text-decoration: none; }
        nav a:hover, nav a[aria-current] { background: var(--soft); color: var(--brand); }
        main { padding: 24px 32px; }
        h1 { margin-top: 0; }
        h2 { font-size: 1.1rem; margin: 32px 0 8px; }
        pre { background: var(--soft); border: 1px solid var(--line); border-radius: 8px; padding: 16px; overflow: auto; font-size: 14px; max-height: 480px; }
        a { color: var(--brand); }
        @media (max-width: 720px) {
            body { display: block; }
            nav { border: 0; border-bottom: 1px solid var(--line); display: flex; overflow-x: auto; white-space: nowrap; padding: 12px; }
            main { padding: 20px 16px; }
        }
    </style>
</head>
<body>
    <nav aria-label="Recipes">
        <?php foreach ($recipes as $name) { ?>
            <a href="?recipe=<?= $text($name) ?>"<?= $name === $recipe ? ' aria-current="page"' : '' ?>><?= $text($name) ?></a>
        <?php } ?>
    </nav>
    <main>
        <h1><?= $text($recipe) ?></h1>
        <p>
            <a href="https://wilderamorim.github.io/structured-data/recipes/<?= $text($recipe) ?>">Documentation</a>.
            See also a <a href="page.php">complete page</a>.
        </p>
        <h2>Code</h2>
        <pre><code><?= $text((string) file_get_contents($file)) ?></code></pre>
        <h2>JSON</h2>
        <pre><code><?= $text((string) $json) ?></code></pre>
        <h2>Report: <?= $report->passes() ? 'no errors' : 'there are errors' ?></h2>
        <pre><code><?= $text((string) $report ?: 'Nothing to say.') ?></code></pre>
    </main>
</body>
</html>
