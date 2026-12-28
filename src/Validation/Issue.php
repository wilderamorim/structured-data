<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use Stringable;

/**
 * One finding of the validator.
 */
final readonly class Issue implements Stringable
{
    /**
     * @param string $path where the problem is, such as "offers[1].price"; "" for the whole document
     * @param string|null $profile the rule profile that found it, null for checks that apply to any node
     * @param string|null $source the Google page behind the rule
     */
    public function __construct(
        public Level $level,
        public string $code,
        public string $path,
        public string $message,
        public ?string $profile = null,
        public ?string $source = null,
    ) {}

    public function __toString(): string
    {
        return sprintf(
            '[%s] %s%s%s',
            $this->level->value,
            $this->path === '' ? '' : $this->path . ': ',
            $this->message,
            $this->profile === null ? '' : ' (' . $this->profile . ')',
        );
    }
}
