<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use InvalidArgumentException;

/**
 * A node for any type, including several at once.
 */
final class GenericNode extends Node
{
    public static function of(string ...$types): self
    {
        if (array_filter($types, static fn(string $type): bool => $type !== '') === []) {
            throw new InvalidArgumentException('GenericNode::of() needs at least one type.');
        }

        $node = new self();

        foreach ($types as $type) {
            $node->addType($type);
        }

        return $node;
    }
}
