<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * The rules of one Google format, loaded from a rule file. The format is described in Rules/README.md.
 */
final readonly class Profile
{
    private const KEYS = ['additive', 'auto', 'when', 'stub', 'notice', 'source', 'checked'];

    /**
     * @param list<Condition> $when
     * @param list<string> $notices
     * @param list<string> $stub
     */
    private function __construct(
        public string $name,
        public RuleSet $rules,
        public bool $additive,
        public bool $auto,
        public array $when,
        public array $notices,
        public string $source,
        public string $checked,
        public array $stub = [],
    ) {}

    /**
     * Whether the node has exactly the "stub" properties: it only points to what is described elsewhere.
     *
     * @param array<array-key, mixed> $node
     */
    public function isStub(array $node): bool
    {
        $properties = array_filter(array_keys($node), static fn(int|string $name): bool => ! str_starts_with((string) $name, '@'));

        return $this->stub !== [] && array_diff($properties, $this->stub) === [] && array_diff($this->stub, $properties) === [];
    }

    /**
     * @param array<array-key, mixed> $definition
     *
     * @throws InvalidArgumentException for a definition that is not well formed
     */
    public static function fromArray(string $name, array $definition): self
    {
        try {
            $rules = RuleSet::fromArray(array_diff_key($definition, array_flip(self::KEYS)));
            $source = $definition['source'] ?? null;
            $checked = $definition['checked'] ?? null;
            $when = $definition['when'] ?? [];
            $notices = (array) ($definition['notice'] ?? []);
            $stub = $definition['stub'] ?? [];

            if ($rules->requiredExceptLast !== []) {
                throw new InvalidArgumentException('"requiredExceptLast" only works inside "nested"');
            }

            if ($rules->types === []) {
                throw new InvalidArgumentException('"types" is required');
            }

            if (! is_string($source) || $source === '') {
                throw new InvalidArgumentException('"source" is required');
            }

            if (! is_string($checked) || strlen($checked) !== 10 || ! Format::isDate($checked)) {
                throw new InvalidArgumentException('"checked" is a date in Y-m-d');
            }

            if (! is_array($when) || ! array_is_list($when)) {
                throw new InvalidArgumentException('"when" is a list of conditions');
            }

            if (! is_array($stub) || ! array_is_list($stub) || array_filter($stub, is_string(...)) !== $stub) {
                throw new InvalidArgumentException('"stub" is a list of properties');
            }

            return new self(
                name: $name,
                rules: $rules,
                additive: (bool) ($definition['additive'] ?? false),
                auto: (bool) ($definition['auto'] ?? true),
                when: array_map(Condition::fromArray(...), $when),
                notices: array_values(array_filter($notices, is_string(...))),
                source: $source,
                checked: $checked,
                stub: $stub,
            );
        } catch (InvalidArgumentException $exception) {
            throw new InvalidArgumentException(
                sprintf('Invalid profile "%s": %s.', $name, $exception->getMessage()),
                previous: $exception,
            );
        }
    }
}
