<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Validation;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Profile;
use ElePHPant\StructuredData\Validation\Profiles;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\Validator;
use PHPUnit\Framework\TestCase;

abstract class ValidatorTestCase extends TestCase
{
    /**
     * @param Node|Graph|array<mixed> $data
     * @param array<string, array<string, mixed>> $rules
     */
    protected static function check(Node|Graph|array $data, array $rules = [], ?string $profile = null): Report
    {
        $profiles = [];

        foreach ($rules as $name => $definition) {
            $profiles[] = Profile::fromArray($name, $definition + [
                'source' => 'https://example.com/' . $name,
                'checked' => '2026-12-28',
            ]);
        }

        return (new Validator(new Profiles(...$profiles)))->validate($data, $profile);
    }

    /**
     * @param list<Issue> $issues
     *
     * @return list<string> "code path" of each issue
     */
    protected static function summary(array $issues): array
    {
        return array_map(static fn(Issue $issue): string => $issue->code . ' ' . $issue->path, $issues);
    }
}
