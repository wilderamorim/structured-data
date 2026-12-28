<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\InteractionStatistics;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\SameAs;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * Person. Google has no feature for a person alone; it reads one as an author or as the subject of a profile page.
 *
 * @extends Recipe<Schema\Person>
 */
final class Person extends Recipe
{
    use Images;
    use InteractionStatistics;
    use Names;
    use SameAs;

    public function jobTitle(string|Stringable|null $title): static
    {
        return $this->put('jobTitle', $title);
    }

    public function email(string|Stringable|null $email): static
    {
        return $this->put('email', $email);
    }

    /**
     * An identifier used by your site, such as a user number.
     */
    public function identifier(string|int|Stringable|null $identifier): static
    {
        return $this->put('identifier', $identifier === null ? null : (string) $identifier);
    }

    /**
     * @param string|object|null $name the name, or a node, a reference, a recipe or an object with HasOrganization
     * @param string|null $url only with a name
     */
    public function worksFor(string|object|null $name = null, ?string $url = null): static
    {
        $this->links('worksFor');

        if (is_object($name)) {
            if ($url !== null) {
                throw new InvalidArgumentException('worksFor() takes "url" only with a name.');
            }

            $organization = match (true) {
                $name instanceof Node, $name instanceof Recipe, $name instanceof Reference => $this->entity($name),
                $name instanceof HasOrganization => $this->entity(Organization::from($name)),
                default => throw new InvalidArgumentException(sprintf(
                    'worksFor() does not take %s; implement %s.',
                    get_debug_type($name),
                    HasOrganization::class,
                )),
            };
        } else {
            $organization = self::filled(Schema::organization(), ['name' => $name, 'url' => $url]);
        }

        return $this->put('worksFor', $organization);
    }

    protected static function contract(): string
    {
        return HasPerson::class;
    }

    protected function createNode(): Node
    {
        return Schema::person();
    }
}
