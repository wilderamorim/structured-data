<?php

declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
    ->in(__DIR__)
    // The examples are shown in the documentation, without what a reader does not need.
    ->exclude(['vendor', 'docs', 'examples/recipes'])
    ->append([__DIR__ . '/bin/generate', __DIR__ . '/bin/docs-rules']);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PER-CS' => true,
        'declare_strict_types' => true,
        'no_unused_imports' => true,
        'ordered_imports' => true,
    ])
    ->setFinder($finder);
