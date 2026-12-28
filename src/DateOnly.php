<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use DateTimeInterface;
use InvalidArgumentException;
use Stringable;

/**
 * A date without time, rendered as Y-m-d.
 */
final readonly class DateOnly implements Stringable
{
    private function __construct(private string $date) {}

    /**
     * @throws InvalidArgumentException for a string that is not a real date in Y-m-d
     */
    public static function from(DateTimeInterface|string $date): self
    {
        if ($date instanceof DateTimeInterface) {
            return new self($date->format('Y-m-d'));
        }

        if (
            preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $date, $parts) !== 1
            || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])
        ) {
            throw new InvalidArgumentException(sprintf('Expected a date in Y-m-d format, got "%s".', $date));
        }

        return new self($date);
    }

    public function __toString(): string
    {
        return $this->date;
    }
}
