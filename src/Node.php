<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use DateTimeInterface;
use ElePHPant\StructuredData\Support\Normalizer;
use ElePHPant\StructuredData\Support\Renderer;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\ValidationException;
use ElePHPant\StructuredData\Validation\Validator;
use InvalidArgumentException;
use LogicException;
use Stringable;

/**
 * A JSON-LD node. Values are stored as given and normalized when the node is rendered.
 *
 * @phpstan-consistent-constructor
 */
abstract class Node implements Stringable
{
    /** Past this many levels, a value is taken for one that contains itself, as an array with a reference to it. */
    private const MAX_DEPTH = 100;

    /** @var string The schema.org type, overridden by each subclass. */
    public const TYPE = '';

    /** @var list<string> */
    private array $types;

    private ?string $id = null;

    /** @var array<string, mixed> */
    private array $properties = [];

    public function __construct()
    {
        $this->types = static::TYPE === '' ? [] : [static::TYPE];
    }

    public static function make(): static
    {
        return new static();
    }

    /**
     * An empty string removes the id.
     */
    public function id(string $id): static
    {
        $this->id = $id === '' ? null : $id;

        return $this;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function addType(string $type): static
    {
        if ($type !== '' && ! in_array($type, $this->types, true)) {
            $this->types[] = $type;
        }

        return $this;
    }

    /**
     * Replaces the types, for a more specific one such as "Dentist". Empty names are ignored; with none left, the
     * types are kept.
     */
    public function replaceTypes(string ...$types): static
    {
        $types = array_values(array_unique(array_filter($types, static fn(string $type): bool => $type !== '')));

        if ($types !== []) {
            $this->types = $types;
        }

        return $this;
    }

    /**
     * @throws InvalidArgumentException for a reserved name, a value that contains this node or one nested too deeply
     */
    public function set(string $name, mixed $value): static
    {
        if (in_array($name, ['', '@context', '@type', '@id'], true)) {
            throw new InvalidArgumentException(sprintf(
                'Property name "%s" is reserved; use addType() for types and id() for the identifier.',
                $name,
            ));
        }

        if (self::contains($value, $this)) {
            throw new InvalidArgumentException(sprintf(
                'Property "%s" would make the node contain itself; use reference() instead.',
                $name,
            ));
        }

        $this->properties[$name] = $value;

        return $this;
    }

    public function get(string $name): mixed
    {
        return $this->properties[$name] ?? null;
    }

    /**
     * Whether the property has a value that would be rendered.
     */
    public function has(string $name): bool
    {
        return Normalizer::normalize($this->get($name)) !== null;
    }

    /**
     * A copy of this node with the other node's types added and its non-empty properties applied over this one's.
     * Neither node is changed.
     */
    public function mergedWith(self $other): static
    {
        $merged = clone $this;

        foreach ($other->types as $type) {
            $merged->addType($type);
        }

        foreach ($other->properties as $name => $value) {
            if ($other->has($name)) {
                $merged->properties[$name] = self::copy($value);
            }
        }

        return $merged;
    }

    /**
     * @return array<string, mixed> without "@context"
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->types !== []) {
            $data['@type'] = count($this->types) === 1 ? $this->types[0] : $this->types;
        }

        if ($this->id !== null) {
            $data['@id'] = $this->id;
        }

        foreach ($this->properties as $name => $value) {
            $value = Normalizer::normalize($value);

            if ($value !== null) {
                $data[$name] = $value;
            }
        }

        return $data;
    }

    /**
     * @param string|null $profile the rule profile to apply, instead of the one chosen by type
     */
    public function validate(?string $profile = null): Report
    {
        return (new Validator())->validate($this, $profile);
    }

    /**
     * @throws ValidationException when the validation finds errors
     */
    public function assertValid(?string $profile = null): static
    {
        $report = $this->validate($profile);

        if (! $report->passes()) {
            throw new ValidationException($report);
        }

        return $this;
    }

    public function toJson(): string
    {
        return Renderer::json($this->toArray());
    }

    public function toScript(?string $nonce = null): string
    {
        return Renderer::script($this->toArray(), $nonce);
    }

    /**
     * @throws LogicException when the node has no id
     */
    public function reference(): Reference
    {
        if ($this->id === null) {
            throw new LogicException('A node needs an id() before it can be referenced.');
        }

        return new Reference($this->id);
    }

    public function __toString(): string
    {
        return $this->toScript();
    }

    public function __clone()
    {
        foreach ($this->properties as $name => $value) {
            $this->properties[$name] = self::copy($value);
        }
    }

    private static function copy(mixed $value): mixed
    {
        if (is_array($value)) {
            return array_map(self::copy(...), $value);
        }

        return $value instanceof self || $value instanceof DateTimeInterface ? clone $value : $value;
    }

    private static function contains(mixed $value, self $node, int $depth = 0): bool
    {
        if ($value === $node) {
            return true;
        }

        if ($value instanceof self) {
            $value = $value->properties;
        }

        if (! is_array($value)) {
            return false;
        }

        if ($depth >= self::MAX_DEPTH) {
            throw new InvalidArgumentException('The value is nested too deeply; does it contain itself?');
        }

        foreach ($value as $item) {
            if (self::contains($item, $node, $depth + 1)) {
                return true;
            }
        }

        return false;
    }
}
