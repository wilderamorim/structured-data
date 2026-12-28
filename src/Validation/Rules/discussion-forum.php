<?php

declare(strict_types=1);

/** @var array<string, mixed> $discussion */
$discussion = require __DIR__ . '/shared/discussion.php';

return [
    'types' => ['DiscussionForumPosting'],
    'source' => 'https://developers.google.com/search/docs/appearance/structured-data/discussion-forum',
    'checked' => '2026-12-28',
] + $discussion;
