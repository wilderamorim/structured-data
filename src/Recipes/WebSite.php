<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasWebSite;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Publisher;
use ElePHPant\StructuredData\Schema;

/**
 * WebSite, for the site name in search results. It belongs on the home page:
 * https://developers.google.com/search/docs/appearance/site-names
 *
 * @extends Recipe<Schema\WebSite>
 */
final class WebSite extends Recipe
{
    use Names;
    use Publisher;

    public const PROFILE = 'website';

    /**
     * @param string|null $language a BCP 47 code such as "pt-BR"
     */
    public function language(?string $language): static
    {
        return $this->put('inLanguage', $language);
    }

    protected static function contract(): string
    {
        return HasWebSite::class;
    }

    protected function createNode(): Node
    {
        return Schema::webSite();
    }
}
