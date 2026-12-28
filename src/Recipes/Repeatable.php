<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use Attribute;

/**
 * Marks a setter with several parameters that adds on each call, so that from() may call it once per item of a list.
 * For a setter without the mark, from() rejects a list: the calls would replace each other.
 *
 * @internal
 */
#[Attribute(Attribute::TARGET_METHOD)]
final class Repeatable {}
