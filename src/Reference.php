<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use InvalidArgumentException;

/**
 * Points to a node described elsewhere: {"@id": "..."}.
 */
final readonly class Reference
{
    public function __construct(public string $id)
    {
        if ($id === '') {
            throw new InvalidArgumentException('A reference needs a non-empty id.');
        }
    }
}
