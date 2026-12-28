<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasSpeakable;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Speakables;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * A web page with speakable parts (BETA): https://developers.google.com/search/docs/appearance/structured-data/speakable
 *
 * For news read by Google Assistant in the United States, in English. Articles have speakable() themselves.
 *
 * @extends Recipe<Schema\WebPage>
 */
final class Speakable extends Recipe
{
    use Breadcrumbs;
    use Names;
    use Speakables;

    public const PROFILE = 'speakable';

    public function cssSelector(string|Stringable|null ...$selectors): static
    {
        return $this->selectors('cssSelector', ...$selectors);
    }

    public function xPath(string|Stringable|null ...$paths): static
    {
        return $this->selectors('xPath', ...$paths);
    }

    protected static function contract(): string
    {
        return HasSpeakable::class;
    }

    protected function createNode(): Node
    {
        return Schema::webPage();
    }
}
