<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use InvalidArgumentException;

/**
 * The rules of one Google format, loaded from a rule file. The format is described in Rules/README.md.
 */
final readonly class Profile
{
    private const KEYS = ['additive', 'auto', 'when', 'notice', 'source', 'checked'];

    /**
     * @param list<Condition> $when
     * @param list<string> $notices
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
    ) {}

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

            return new self(
                name: $name,
                rules: $rules,
                additive: (bool) ($definition['additive'] ?? false),
                auto: (bool) ($definition['auto'] ?? true),
                when: array_map(Condition::fromArray(...), $when),
                notices: array_values(array_filter($notices, is_string(...))),
                source: $source,
                checked: $checked,
            );
        } catch (InvalidArgumentException $exception) {
            throw new InvalidArgumentException(
                sprintf('Invalid profile "%s": %s.', $name, $exception->getMessage()),
                previous: $exception,
            );
        }
    }
}
