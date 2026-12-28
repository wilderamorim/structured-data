<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasNewsArticle;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;

/**
 * NewsArticle, with the markup for paywalled content:
 * https://developers.google.com/search/docs/appearance/structured-data/paywalled-content
 *
 * @extends ArticleRecipe<Schema\NewsArticle>
 */
final class NewsArticle extends ArticleRecipe
{
    /**
     * Marks the sections behind a paywall or a registration.
     *
     * @param string|null ...$cssSelectors class selectors such as ".paywall", one per section
     */
    public function paywalled(?string ...$cssSelectors): static
    {
        $parts = [];

        foreach ($cssSelectors as $selector) {
            if ($selector !== null && $selector !== '') {
                $parts[] = Schema::webPageElement()->set('isAccessibleForFree', false)->set('cssSelector', $selector);
            }
        }

        if ($parts === []) {
            return $this;
        }

        return $this->put('isAccessibleForFree', false)->put('hasPart', count($parts) === 1 ? $parts[0] : $parts);
    }

    protected static function contract(): string
    {
        return HasNewsArticle::class;
    }

    protected function createNode(): Node
    {
        return Schema::newsArticle();
    }
}
