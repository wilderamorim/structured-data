<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\ValidationException;
use InvalidArgumentException;
use ReflectionMethod;
use ReflectionNamedType;
use Stringable;
use TypeError;

/**
 * A ready-made page description: a main node with named setters, plus the nodes it brings along.
 *
 * Every public method returning static, with() and assertValid() aside, is a setter, and its name is an accepted key of from().
 * How to add a recipe is described in README.md.
 *
 * @template T of Node
 *
 * @phpstan-consistent-constructor
 */
abstract class Recipe implements Stringable
{
    /** @var string|null the rule profile used by validate() */
    public const PROFILE = null;

    /** @var T */
    protected readonly Node $node;

    /** @var array<string, true> properties holding entities that become separate nodes when they have an id */
    private array $entities = [];

    /** @var list<Recipe<covariant Node>> recipes whose node was attached; read when rendering */
    private array $attached = [];

    private bool $explicitId = false;

    /** @var array<string, true> methods returning more top-level nodes; names, so that a recipe stays serializable */
    private array $providers = [];

    public function __construct()
    {
        $this->node = $this->createNode();
    }

    /**
     * A clone shares nothing with the original: changing one leaves the other as it was.
     */
    public function __clone()
    {
        $this->node = clone $this->node;

        // Traits keep their private properties in the class that uses them, out of reach from here.
        if (method_exists($this, 'detachTrail')) {
            $this->detachTrail();
        }
    }

    /**
     * @return T
     */
    abstract protected function createNode(): Node;

    /**
     * The interface "Has<Name>" an object given to from() has to implement; its method is "to<Name>".
     *
     * @return class-string
     */
    abstract protected static function contract(): string;

    public static function make(): static
    {
        // PHPStan loses the template type of "new static()".
        return new static(); // @phpstan-ignore return.type
    }

    /**
     * @param array<array-key, mixed>|object|null $data values indexed by method name, or an object with the contract
     *                                                  of the recipe
     *
     * @throws InvalidArgumentException for an unknown key or an object without the contract
     */
    public static function from(array|object|null $data = null): static
    {
        if (is_object($data)) {
            $contract = static::contract();

            if (! $data instanceof $contract) {
                throw new InvalidArgumentException(sprintf(
                    '%s must implement %s to be used as %s.',
                    get_debug_type($data),
                    $contract,
                    static::class,
                ));
            }

            // HasPerson is described by toPerson().
            $data = $data->{'to' . substr($contract, (int) strrpos($contract, '\\') + 4)}();
        }

        $recipe = static::make();

        foreach (is_array($data) ? $data : [] as $key => $value) {
            $recipe->call((string) $key, $value);
        }

        return $recipe;
    }

    /**
     * Sets the identifier of the main node; it is then no longer taken from url().
     */
    public function id(?string $id): static
    {
        $this->explicitId = $id !== null && $id !== '';
        $this->node->id($id ?? '');

        return $this;
    }

    /**
     * The address of what is described. It also gives the main node the id "url#type".
     */
    public function url(string|Stringable|null $url): static
    {
        $url = (string) $url;
        $this->node->set('url', $url);

        if (! $this->explicitId) {
            $this->node->id($url === '' ? '' : self::fragment($url, $this->node::TYPE));
        }

        return $this;
    }

    /**
     * The main node, for everything the recipe has no method for.
     *
     * @return T
     */
    public function node(): Node
    {
        return $this->node;
    }

    /**
     * @param callable(T): mixed $configure receives the main node
     */
    public function with(callable $configure): static
    {
        $configure($this->node);

        return $this;
    }

    /**
     * The main node first, then the entities that have an id, then the other nodes of the recipe.
     */
    public function graph(): Graph
    {
        $lifted = [];
        $main = $this->lift($this->node, $this->entityProperties(), $lifted);
        $extra = [];

        foreach (array_keys($this->providers) as $method) {
            /** @var list<Node> $nodes */
            $nodes = $this->{$method}($main);
            array_push($extra, ...$nodes);
        }

        return Graph::make()->add($main, ...$lifted, ...$extra);
    }

    /**
     * The tags of the head element for the page this recipe describes; nothing of it is written otherwise. Each call
     * gives a new object, so set what you need on the one you render.
     */
    public function meta(): Meta
    {
        return new Meta($this);
    }

    public function validate(?string $profile = null): Report
    {
        return $this->graph()->validate($profile ?? $this->validationProfile());
    }

    /**
     * @throws ValidationException when validate() finds errors
     */
    public function assertValid(?string $profile = null): static
    {
        $report = $this->validate($profile);

        if (! $report->passes()) {
            throw new ValidationException($report);
        }

        return $this;
    }

    /**
     * The profile validate() applies when none is asked for, for validating the recipe together with other nodes.
     */
    public function validationProfile(): ?string
    {
        return $this->profile();
    }

    /**
     * @return array<string, mixed> without "@context"
     */
    public function toArray(): array
    {
        return $this->graph()->toArray();
    }

    public function toJson(): string
    {
        return $this->graph()->toJson();
    }

    public function toScript(?string $nonce = null): string
    {
        return $this->graph()->toScript($nonce);
    }

    public function __toString(): string
    {
        return $this->toScript();
    }

    /**
     * The profile validate() applies when none is asked for.
     */
    protected function profile(): ?string
    {
        return static::PROFILE;
    }

    /**
     * Registers a protected method that returns nodes to render next to the main one. It receives a copy of the main
     * node, which it may complete with references. Registering the same method again changes nothing.
     */
    protected function provides(string $method): void
    {
        $this->providers[$method] = true;
    }

    /**
     * The id of a node that belongs to this page, or null when there is no url().
     */
    protected function pageId(string $type): ?string
    {
        $url = $this->node->get('url');

        return is_string($url) && $url !== '' ? self::fragment($url, $type) : null;
    }

    protected function put(string $property, mixed $value): static
    {
        $this->node->set($property, $value);

        return $this;
    }

    /**
     * Adds to a property: one value is kept as it is, several become a list. Empty values are ignored.
     */
    protected function append(string $property, mixed ...$values): static
    {
        foreach ($values as $value) {
            if ($value === null || $value === '' || $value === []) {
                continue;
            }

            $current = $this->node->get($property);

            if ($current !== null && $current !== '' && $current !== []) {
                $value = [...(is_array($current) && array_is_list($current) ? $current : [$current]), $value];
            }

            $this->node->set($property, $value);
        }

        return $this;
    }

    /**
     * Declares that a property holds entities, which become separate nodes when they have an id.
     */
    protected function links(string $property): void
    {
        $this->entities[$property] = true;
    }

    /**
     * The node behind what was given for an entity such as an author. A recipe is read when rendering.
     *
     * @param Node|Recipe<covariant Node>|Reference $entity
     */
    protected function entity(Node|self|Reference $entity): Node|Reference
    {
        if (! $entity instanceof self) {
            return $entity;
        }

        if (! in_array($entity, $this->attached, true)) {
            $this->attached[] = $entity;
        }

        return $entity->node;
    }

    /**
     * The entity behind an object given to a method such as author().
     *
     * @param object $entity a node, a reference, a recipe or a model
     * @param array<class-string, class-string<Recipe<covariant Node>>> $models recipe built for each model contract
     * @param list<class-string> $types what the node of a recipe has to be one of
     *
     * @throws InvalidArgumentException for any other object
     */
    protected function resolveEntity(string $method, object $entity, array $models, array $types): Node|Reference
    {
        if ($entity instanceof Node || $entity instanceof Reference) {
            return $entity;
        }

        if ($entity instanceof self) {
            foreach ($types as $type) {
                if ($entity->node instanceof $type) {
                    return $this->entity($entity);
                }
            }
        }

        foreach ($models as $contract => $recipe) {
            if ($entity instanceof $contract) {
                return $this->entity($recipe::from($entity));
            }
        }

        throw new InvalidArgumentException(sprintf(
            '%s() does not take %s; give a node, a reference, a matching recipe or an object with %s.',
            $method,
            get_debug_type($entity),
            implode(' or ', array_keys($models)),
        ));
    }

    /**
     * A node built from the arguments of a method, or null when all of them are empty.
     *
     * @template N of Node
     *
     * @param N $node
     * @param array<string, mixed> $properties
     *
     * @return N|null
     */
    protected static function filled(Node $node, array $properties): ?Node
    {
        $filled = false;

        foreach ($properties as $name => $value) {
            $node->set($name, $value);
            $filled = $filled || $node->has($name);
        }

        return $filled ? $node : null;
    }

    /**
     * The entity properties of this recipe and of the ones attached to it, however late they were set.
     *
     * @param list<Recipe<covariant Node>> $seen
     *
     * @return array<string, true>
     */
    private function entityProperties(array &$seen = []): array
    {
        $seen[] = $this;
        $properties = $this->entities;

        foreach ($this->attached as $recipe) {
            if (! in_array($recipe, $seen, true)) {
                $properties += $recipe->entityProperties($seen);
            }
        }

        return $properties;
    }

    /**
     * Replaces entities that have an id with references and collects their nodes.
     *
     * @param array<string, true> $entities
     * @param list<Node> $lifted
     */
    private function lift(Node $node, array $entities, array &$lifted): Node
    {
        $copy = clone $node;

        foreach (array_keys($entities) as $property) {
            $value = $copy->get($property);

            if ($value !== null) {
                $copy->set($property, $this->liftValue($value, $entities, $lifted));
            }
        }

        return $copy;
    }

    /**
     * @param array<string, true> $entities
     * @param list<Node> $lifted
     */
    private function liftValue(mixed $value, array $entities, array &$lifted): mixed
    {
        if (is_array($value)) {
            foreach ($value as $key => $item) {
                $value[$key] = $this->liftValue($item, $entities, $lifted);
            }

            return $value;
        }

        if (! $value instanceof Node) {
            return $value;
        }

        // Collected apart so that an entity comes before the ones it mentions.
        $nested = [];
        $node = $this->lift($value, $entities, $nested);

        if ($node->getId() === null) {
            array_push($lifted, ...$nested);

            return $node;
        }

        array_push($lifted, $node, ...$nested);

        return $node->reference();
    }

    private static function fragment(string $url, string $type): string
    {
        // "Web site" is one word in the address of its node; other types are split, as in "qa-page".
        $name = $type === 'WebSite'
            ? 'website'
            : strtolower((string) preg_replace('/(?<=[a-z0-9])(?=[A-Z])|(?<=[A-Z])(?=[A-Z][a-z])/', '-', $type));

        return explode('#', $url, 2)[0] . '#' . $name;
    }

    /**
     * Calls the setter named by a key of from(). An array indexed by parameter names is passed as named arguments,
     * and a list given to a Repeatable method, or to one with several parameters, calls it once per item.
     *
     * @throws InvalidArgumentException
     */
    private function call(string $key, mixed $value): void
    {
        $method = method_exists($this, $key) ? new ReflectionMethod($this, $key) : null;
        $return = $method?->getReturnType();

        if (
            $method === null || $method->getName() !== $key || $key === 'with' || $key === 'assertValid'
            || ! $method->isPublic() || $method->isStatic()
            || ! $return instanceof ReflectionNamedType || $return->getName() !== 'static'
        ) {
            throw new InvalidArgumentException(sprintf('Unknown key "%s" for %s.', $key, static::class));
        }

        $parameters = [];
        $variadic = false;

        foreach ($method->getParameters() as $parameter) {
            $parameters[$parameter->getName()] = true;
            $variadic = $variadic || $parameter->isVariadic();
        }

        $repeatable = ($method->getAttributes(Repeatable::class)[0] ?? null)?->newInstance();

        if (is_array($value) && array_is_list($value) && ($variadic || count($parameters) > 1 || $repeatable !== null)) {
            if ($variadic) {
                $this->invoke($method, $value);

                return;
            }

            if ($value !== [] && $repeatable === null) {
                throw new InvalidArgumentException(sprintf(
                    '"%s" of %s takes one set of values, not a list: give them by name, as in ["%s" => ...].',
                    $key,
                    static::class,
                    array_key_first($parameters),
                ));
            }

            if ($repeatable?->scalarItems === false && array_filter($value, is_scalar(...)) !== []) {
                throw new InvalidArgumentException(sprintf(
                    'A list given to "%s" of %s has one array, node or reference per item. For a single one, give its '
                    . 'values by name, as in ["%s" => ["%s" => ...]].',
                    $key,
                    static::class,
                    $key,
                    array_key_first($parameters),
                ));
            }

            foreach ($value as $item) {
                $this->call($key, $item);
            }

            return;
        }

        if (is_array($value) && count($parameters) > 1) {
            $unknown = array_diff_key($value, $parameters);

            if ($unknown !== []) {
                throw new InvalidArgumentException(sprintf(
                    'Unknown key "%s" in "%s" for %s.',
                    implode('", "', array_keys($unknown)),
                    $key,
                    static::class,
                ));
            }

            $this->invoke($method, $value);

            return;
        }

        $this->invoke($method, [$value]);
    }

    /**
     * @param array<array-key, mixed> $arguments
     *
     * @throws InvalidArgumentException for a value the setter cannot take
     */
    private function invoke(ReflectionMethod $method, array $arguments): void
    {
        try {
            $method->invokeArgs($this, $arguments);
        } catch (TypeError|InvalidArgumentException $exception) {
            throw new InvalidArgumentException(sprintf(
                'Invalid value for "%s" of %s: %s',
                $method->getName(),
                static::class,
                $exception->getMessage(),
            ), previous: $exception);
        }
    }
}
