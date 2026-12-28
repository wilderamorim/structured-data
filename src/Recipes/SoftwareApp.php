<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasSoftwareApp;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Offers;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Software app: https://developers.google.com/search/docs/appearance/structured-data/software-app
 *
 * A free app is offer(0).
 *
 * @extends Recipe<Schema\SoftwareApplication>
 */
final class SoftwareApp extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use Offers;
    use Ratings;
    use Reviews;

    public const PROFILE = 'software-app';

    /**
     * Another type of the app: "MobileApplication", "WebApplication" or "VideoGame". Google shows nothing for a
     * VideoGame alone, so give it with one of the others.
     */
    public function type(?string ...$types): static
    {
        foreach ($types as $type) {
            $this->node->addType((string) $type);
        }

        return $this;
    }

    /**
     * @param string|null $category such as "GameApplication" or "BusinessApplication"
     */
    public function applicationCategory(?string $category): static
    {
        return $this->put('applicationCategory', $category);
    }

    /**
     * Such as "Android 14" or "Windows 11".
     */
    public function operatingSystem(string|Stringable|null ...$systems): static
    {
        return $this->append('operatingSystem', ...$systems);
    }

    protected static function contract(): string
    {
        return HasSoftwareApp::class;
    }

    protected function createNode(): Node
    {
        return Schema::softwareApplication();
    }
}
