<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasImageMetadata;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Creators;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Image licence and credit for Google Images:
 * https://developers.google.com/search/docs/appearance/structured-data/image-license-metadata
 *
 * One recipe per image; put several in one Graph. The Licensable badge needs license().
 *
 * @extends Recipe<Schema\ImageObject>
 */
final class ImageMetadata extends Recipe
{
    use Creators;

    public const PROFILE = 'image-metadata';

    /**
     * The address of the image file the licence is about.
     */
    public function contentUrl(string|Stringable|null $url): static
    {
        return $this->put('contentUrl', $url);
    }

    /**
     * The page with the terms of the licence.
     */
    public function license(string|Stringable|null $url): static
    {
        return $this->put('license', $url);
    }

    /**
     * The page where someone can ask for or buy a licence.
     */
    public function acquireLicensePage(string|Stringable|null $url): static
    {
        return $this->put('acquireLicensePage', $url);
    }

    public function creditText(string|Stringable|null $credit): static
    {
        return $this->put('creditText', $credit);
    }

    public function copyrightNotice(string|Stringable|null $notice): static
    {
        return $this->put('copyrightNotice', $notice);
    }

    protected static function contract(): string
    {
        return HasImageMetadata::class;
    }

    protected function createNode(): Node
    {
        return Schema::imageObject();
    }
}
