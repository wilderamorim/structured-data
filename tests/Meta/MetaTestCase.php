<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Meta;

use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\Validation\Issue;
use PHPUnit\Framework\TestCase;

abstract class MetaTestCase extends TestCase
{
    /**
     * @return list<string> the content, href or text of every tag with this name, property or rel
     */
    protected static function values(Meta $meta, string $name): array
    {
        $values = [];

        foreach ($meta->toArray() as $tag) {
            $attributes = $tag['attributes'];

            if (($attributes['name'] ?? $attributes['property'] ?? $attributes['rel'] ?? $tag['tag']) === $name) {
                $value = $attributes['content'] ?? $attributes['href'] ?? $tag['content'] ?? '';
                $values[] = (string) $value;
            }
        }

        return $values;
    }

    /**
     * @param list<Issue> $issues
     *
     * @return list<string> "code path" of each
     */
    protected static function summary(array $issues): array
    {
        return array_map(static fn(Issue $issue): string => $issue->code . ' ' . $issue->path, $issues);
    }
}
