<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use Stringable;

/**
 * The result of a validation.
 */
final readonly class Report implements Stringable
{
    /**
     * @param list<Issue> $issues
     */
    public function __construct(private array $issues = []) {}

    /**
     * @return list<Issue>
     */
    public function issues(): array
    {
        return $this->issues;
    }

    /**
     * @return list<Issue>
     */
    public function errors(): array
    {
        return $this->only(Level::Error);
    }

    /**
     * @return list<Issue>
     */
    public function warnings(): array
    {
        return $this->only(Level::Warning);
    }

    /**
     * @return list<Issue>
     */
    public function notices(): array
    {
        return $this->only(Level::Notice);
    }

    /**
     * True when there are no errors; warnings and notices do not count.
     */
    public function passes(): bool
    {
        return $this->errors() === [];
    }

    /**
     * One issue per line.
     */
    public function __toString(): string
    {
        return implode("\n", $this->issues);
    }

    /**
     * @return list<Issue>
     */
    private function only(Level $level): array
    {
        return array_values(array_filter($this->issues, static fn(Issue $issue): bool => $issue->level === $level));
    }
}
