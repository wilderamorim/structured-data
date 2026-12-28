<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Authors;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Publisher;
use ElePHPant\StructuredData\Recipes\Concerns\Speakables;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * What articles, blog posts and news have in common:
 * https://developers.google.com/search/docs/appearance/structured-data/article
 *
 * @template T of Node
 *
 * @extends Recipe<T>
 */
abstract class ArticleRecipe extends Recipe
{
    use Authors;
    use Breadcrumbs;
    use Images;
    use Publisher;
    use Speakables;

    public const PROFILE = 'article';

    public function headline(string|Stringable|null $headline): static
    {
        return $this->put('headline', $headline);
    }

    public function description(string|Stringable|null $description): static
    {
        return $this->put('description', $description);
    }

    /**
     * @param DateTimeInterface|Stringable|string|null $date a string has to be ISO 8601
     */
    public function datePublished(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('datePublished', $date);
    }

    public function dateModified(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateModified', $date);
    }

    public function section(string|Stringable|null ...$sections): static
    {
        return $this->append('articleSection', ...$sections);
    }

    public function keywords(string|Stringable|null ...$keywords): static
    {
        return $this->append('keywords', ...$keywords);
    }

    /**
     * @param string|null $language a BCP 47 code such as "pt-BR"
     */
    public function language(?string $language): static
    {
        return $this->put('inLanguage', $language);
    }

    public function wordCount(int|string|null $words): static
    {
        return $this->put('wordCount', $words);
    }

    public function mainEntityOfPage(string|Stringable|null $url): static
    {
        $url = (string) $url;

        return $this->put('mainEntityOfPage', $url === '' ? null : Schema::webPage()->id($url));
    }

    /**
     * CSS selectors of the parts to be read aloud (BETA); use this or speakableXPath().
     */
    public function speakable(string|Stringable|null ...$cssSelectors): static
    {
        return $this->selectors('cssSelector', ...$cssSelectors);
    }

    public function speakableXPath(string|Stringable|null ...$xPaths): static
    {
        return $this->selectors('xPath', ...$xPaths);
    }
}
