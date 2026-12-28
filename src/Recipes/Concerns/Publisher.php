<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Organization;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;

/**
 * publisher(): an organization given by its name, or as a node, recipe or model.
 */
trait Publisher
{
    /**
     * @param string|object|null $name the name, or a node, a reference, a recipe or an object with HasOrganization
     * @param string|null $url only with a name
     * @param string|null $logo only with a name
     */
    public function publisher(string|object|null $name = null, ?string $url = null, ?string $logo = null): static
    {
        $this->links('publisher');

        if (is_object($name)) {
            if ($url !== null || $logo !== null) {
                throw new InvalidArgumentException('publisher() takes "url" and "logo" only with a name.');
            }

            $publisher = match (true) {
                $name instanceof Node, $name instanceof Recipe, $name instanceof Reference => $this->entity($name),
                $name instanceof HasOrganization => $this->entity(Organization::from($name)),
                default => throw new InvalidArgumentException(sprintf(
                    'publisher() does not take %s; implement %s.',
                    get_debug_type($name),
                    HasOrganization::class,
                )),
            };
        } else {
            $publisher = self::filled(Schema::organization(), ['name' => $name, 'url' => $url, 'logo' => $logo]);
        }

        return $this->put('publisher', $publisher);
    }
}
