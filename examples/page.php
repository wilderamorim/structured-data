<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ElePHPant\StructuredData\StructuredData;

// What a real site would load from its database.
$post = [
    'title' => 'What I learned from my first marathon',
    'summary' => 'Five months of training, one bad pair of socks & the finish line.',
    'url' => 'https://example.com/blog/first-marathon',
    'image' => 'https://example.com/images/marathon.jpg',
    'published_at' => new DateTimeImmutable('2026-12-10 09:00', new DateTimeZone('America/Sao_Paulo')),
    'author' => 'Ann Lee',
];

$page = StructuredData::blogPost()
    ->url($post['url'])
    ->headline($post['title'])
    ->description($post['summary'])
    ->image($post['image'])
    ->datePublished($post['published_at'])
    ->author($post['author'], 'https://example.com/authors/ann-lee')
    ->breadcrumb(['Home' => 'https://example.com/', 'Blog' => 'https://example.com/blog', $post['title'] => null]);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <?= $page ?>

</head>
<body>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p>By <?= htmlspecialchars($post['author']) ?>, <?= $post['published_at']->format('F j, Y') ?></p>
    <p><?= htmlspecialchars($post['summary']) ?></p>
</body>
</html>
