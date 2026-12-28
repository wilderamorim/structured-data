<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * The parts of the page to be read aloud, given by CSS selectors or by XPaths, never both:
 * https://developers.google.com/search/docs/appearance/structured-data/speakable
 */
trait Speakables
{
    private function selectors(string $property, string|Stringable|null ...$values): static
    {
        $values = array_values(array_filter(
            array_map(strval(...), $values),
            static fn(string $value): bool => $value !== '',
        ));

        if ($values === []) {
            return $this;
        }

        $speakable = $this->node->get('speakable');

        if (! $speakable instanceof Schema\SpeakableSpecification) {
            $speakable = Schema::speakableSpecification();
            $this->put('speakable', $speakable);
        }

        $current = $speakable->get($property);
        $all = [...(is_array($current) ? $current : ($current === null ? [] : [$current])), ...$values];
        $speakable->set($property, count($all) === 1 ? $all[0] : $all);

        return $this;
    }
}
