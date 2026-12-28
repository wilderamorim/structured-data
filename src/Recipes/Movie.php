<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasMovie;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use Stringable;

/**
 * Movie: https://developers.google.com/search/docs/appearance/structured-data/movie
 *
 * Google shows it in a carousel only: put the movies in StructuredData::carousel(). The image needs a 6:9 ratio.
 *
 * @extends Recipe<Schema\Movie>
 */
final class Movie extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use Ratings;
    use Reviews;

    public const PROFILE = 'movie';

    /**
     * The day the movie was released.
     */
    public function dateCreated(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('dateCreated', $date);
    }

    /**
     * Call it once per director.
     *
     * @param string|object|null $name the name, or a node, a reference, a person recipe or a model
     */
    #[Repeatable]
    public function director(string|object|null $name): static
    {
        $this->links('director');

        if (is_object($name)) {
            return $this->append('director', $this->resolveEntity('director', $name, [
                HasPerson::class => Person::class,
            ], [PersonContract::class]));
        }

        return $this->append('director', self::filled(Schema::person(), ['name' => $name]));
    }

    protected static function contract(): string
    {
        return HasMovie::class;
    }

    protected function createNode(): Node
    {
        return Schema::movie();
    }
}
