<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Docs;

use ElePHPant\StructuredData\Build\Generator\Vocabulary;
use ElePHPant\StructuredData\Validation\NodeInspector;
use ElePHPant\StructuredData\Validation\Profile;
use LogicException;
use ReflectionClass;

/**
 * Describes a rule file in Markdown: one table for the node and one for each property of it that has rules inside.
 *
 * It fails when a rule, a pattern or a property has no words for it, so that a new rule cannot reach the
 * documentation half described.
 */
final class RuleTable
{
    /** @var array<string, array{levels: list<string>, notes: list<string>}> */
    private array $rows = [];

    /** @var list<string> what the current table says about several properties at once, such as "at least one of" */
    private array $groups = [];

    /** @var list<string> */
    private array $sections = [];

    /** @var array<string, string> the path of each set of nested rules already described, by its signature */
    private array $described = [];

    /**
     * @param array<string, array{en: string, pt: string}> $properties
     */
    private function __construct(
        private readonly string $profile,
        private readonly Language $language,
        private readonly array $properties,
        private readonly Vocabulary $vocabulary,
    ) {}

    /**
     * @param array<array-key, mixed> $definition the contents of the rule file
     * @param array<string, array{en: string, pt: string}> $properties what each property means
     */
    public static function render(
        string $profile,
        array $definition,
        Language $language,
        array $properties,
        Vocabulary $vocabulary,
    ): string {
        // A definition the validator would refuse must not be documented.
        $loaded = Profile::fromArray($profile, $definition);
        $table = new self($profile, $language, $properties, $vocabulary);
        $table->collect($definition, '', []);
        $main = $table->rows('');
        $table->sections($definition, '');
        $lines = [$language->text('source', $profile, $loaded->source, $language->date($loaded->checked))];

        if ($main !== '') {
            $lines[] = $main;
        } elseif ($table->sections === []) {
            $lines[] = $language->text('no_rules');
        }

        return implode("\n\n", [...$lines, ...$table->sections]) . "\n";
    }

    /**
     * The rows collected, as a table. The prefix is what comes before their paths.
     */
    private function rows(string $prefix): string
    {
        $lines = [];

        foreach ($this->rows as $path => $row) {
            $notes = array_values(array_unique([...$this->format($path), ...$row['notes']]));
            $lines[] = sprintf(
                '| `%s` | %s | %s | %s |',
                $path,
                implode('<br>', array_unique($row['levels'])) ?: $this->language->text('optional'),
                $this->meaning($prefix . $path),
                implode('<br>', $notes === [] ? [$this->values($path)] : $notes),
            );
        }

        if ($lines !== []) {
            array_unshift($lines, $this->language->text('columns'), '|---|---|---|---|');
        }

        return implode("\n\n", array_filter([implode("\n", $this->groups), implode("\n", $lines)]));
    }

    /**
     * @param array<array-key, mixed> $rules
     * @param string $base what precedes the paths, for rules nested in a condition
     * @param list<array{path: string|null, text: string}> $when the conditions these rules depend on, in words; the
     *                                                           path is the property the condition says is missing
     */
    private function collect(array $rules, string $base, array $when): void
    {
        $qualified = function (string $path, string $text) use ($when, $base): string {
            // "Required when missing" says nothing about the missing property itself.
            $conditions = array_filter($when, static fn(array $condition): bool => $condition['path'] !== $base . $path);

            return $conditions === [] ? $text : $text . ' ' . $this->language->text(
                'when',
                implode($this->language->text('and'), array_column($conditions, 'text')),
            );
        };

        foreach (['required', 'requiredExceptLast', 'recommended', 'forbidden'] as $key) {
            foreach (self::strings($rules[$key] ?? []) as $path) {
                $this->level($base . $path, $qualified($path, $this->language->text($key)));
            }
        }

        foreach (['oneOf', 'recommendedOneOf'] as $key) {
            foreach (self::sets($rules[$key] ?? []) as $group) {
                $group = self::strings($group);

                $names = array_map(static fn(string $path): string => '`' . $base . $path . '`', $group);
                $last = array_pop($names);
                $list = implode(', ', $names) . $this->language->text('or') . $last;
                $this->groups[] = '- ' . $qualified('', $this->language->text($key, $list)) . '.';

                foreach ($group as $path) {
                    $this->level($base . $path, $this->language->text($key . 'Row'));
                }
            }
        }

        foreach (['dates' => 'full_date', 'urls' => 'url', 'numbers' => 'number', 'wholeNumbers' => 'whole_number', 'unique' => 'unique'] as $key => $text) {
            foreach (self::strings($rules[$key] ?? []) as $path) {
                $this->note($base . $path, $qualified($path, $this->language->text($text)));
            }
        }

        foreach (self::map($rules['between'] ?? []) as $path => $range) {
            $this->note($base . $path, $qualified($path, $this->language->text('between', ...self::limits($range))));
        }

        foreach (['minItems' => 'min_items', 'maxItems' => 'max_items', 'greaterThan' => 'greater_than'] as $key => $text) {
            foreach (self::map($rules[$key] ?? []) as $path => $limit) {
                $words = $key === 'maxItems' && $limit === 1 ? 'one_item' : $text;
                $this->note($base . $path, $qualified($path, $this->language->text($words, is_scalar($limit) ? (string) $limit : '')));
            }
        }

        foreach (array_keys(self::map($rules['sameType'] ?? [])) as $path) {
            $this->note($base . $path, $qualified($path, $this->language->text('same_type')));
        }

        foreach (['patterns', 'recommendedPatterns'] as $key) {
            foreach (self::map($rules[$key] ?? []) as $path => $pattern) {
                $this->note($base . $path, $qualified($path, $this->pattern(is_string($pattern) ? $pattern : '')));
            }
        }

        foreach (self::sets($rules['conditional'] ?? []) as $rule) {
            $if = self::map($rule['if'] ?? []);
            $then = self::map($rule['then'] ?? []);

            // "Only these types, when it is of none of them" is said by the types alone.
            if (self::restrictsType($if, $then)) {
                $this->collect($then, $base, $when);

                continue;
            }

            $both = [...$when, [
                'path' => ($if['present'] ?? null) === false && is_string($if['path'] ?? null) ? $base . $if['path'] : null,
                'text' => $this->condition($if),
            ]];
            $this->collect($then, $base, $both);

            foreach (self::map($then['nested'] ?? []) as $path => $set) {
                $this->collect(self::map($set), $base . $path . '.', $both);
            }
        }
    }

    /**
     * @param array<string, mixed> $if
     * @param array<string, mixed> $then
     */
    private static function restrictsType(array $if, array $then): bool
    {
        $path = $if['path'] ?? null;

        return isset($if['lacksType']) && is_string($path)
            && array_keys($then) === ['patterns'] && array_keys(self::map($then['patterns'])) === [$path . '.@type'];
    }

    /**
     * A section for each property of the node that has rules inside.
     *
     * @param array<array-key, mixed> $rules
     */
    private function sections(array $rules, string $prefix): void
    {
        foreach (self::map($rules['nested'] ?? []) as $path => $sets) {
            foreach (self::alternatives($sets) as $set) {
                $this->section($set, $prefix . $path);
            }
        }
    }

    /**
     * @param array<array-key, mixed> $set
     */
    private function section(array $set, string $path): void
    {
        if ($this->isRepeated($set, $path)) {
            return;
        }

        $types = self::strings($set['types'] ?? []);
        $title = $this->language->text($types === [] ? 'inside' : 'inside_type', $path, implode('`, `', $types));
        $position = count($this->sections);
        [$rows, $groups] = [$this->rows, $this->groups];
        [$this->rows, $this->groups] = [[], []];
        $this->collect($set, '', []);
        $this->deeper($set, $path . '.', '');
        $table = $this->rows($path . '.');
        [$this->rows, $this->groups] = [$rows, $groups];

        if (($set['allowText'] ?? false) === true) {
            $table = $this->language->text('allow_text') . ($table === '' ? '' : "\n\n" . $table);
        }

        if ($table !== '') {
            array_splice($this->sections, $position, 0, ["::: details {$title}\n\n{$table}\n\n:::"]);
        }
    }

    /**
     * What is nested further down goes to the table of its section, unless it depends on the type of the value.
     *
     * @param array<array-key, mixed> $rules
     * @param string $prefix the path of the section
     * @param string $base the path inside the section
     */
    private function deeper(array $rules, string $prefix, string $base): void
    {
        foreach (self::map($rules['nested'] ?? []) as $path => $sets) {
            $sets = self::alternatives($sets);

            foreach ($sets as $set) {
                if (count($sets) > 1) {
                    $this->section($set, $prefix . $base . $path);
                } elseif (! $this->isRepeated($set, $prefix . $base . $path)) {
                    if (($set['allowText'] ?? false) === true) {
                        $this->note($base . $path, $this->language->text('or_text'));
                    }

                    $this->collect($set, $base . $path . '.', []);
                    $this->deeper($set, $prefix, $base . $path . '.');
                }
            }
        }
    }

    /**
     * Whether a large set was already described, and then says where: comments of comments, sections of sections.
     *
     * @param array<array-key, mixed> $set
     */
    private function isRepeated(array $set, string $path): bool
    {
        $own = array_diff_key($set, ['nested' => true, 'source' => true]);
        $name = substr($path, (int) strrpos('.' . $path, '.'));
        $signature = serialize([$own, $name]);

        $this->described[$signature] ??= $path;

        // The same path comes back when it depends on the type: then it belongs to another table.
        if ($this->described[$signature] !== $path && count($own, COUNT_RECURSIVE) > 4) {
            $same = $this->language->text('same', $path, $this->described[$signature]);

            if (! in_array($same, $this->sections, true)) {
                $this->sections[] = $same;
            }

            return true;
        }

        return false;
    }

    /**
     * @return list<array<array-key, mixed>>
     */
    private static function alternatives(mixed $sets): array
    {
        return is_array($sets) && array_is_list($sets) ? self::sets($sets) : [self::map($sets)];
    }

    private function level(string $path, string $level): void
    {
        $this->rows[$path] ??= ['levels' => [], 'notes' => []];
        $this->rows[$path]['levels'][] = $level;
    }

    private function note(string $path, string $note): void
    {
        $this->rows[$path] ??= ['levels' => [], 'notes' => []];
        $this->rows[$path]['notes'][] = $note;
    }

    /**
     * What the validator checks in this property in any node.
     *
     * @return list<string>
     */
    private function format(string $path): array
    {
        $constants = (new ReflectionClass(NodeInspector::class))->getConstants();
        $name = substr($path, (int) strrpos('.' . $path, '.'));
        $rows = $this->rows[$path]['notes'] ?? [];

        return match (true) {
            in_array($name, self::strings($constants['DATE_PROPERTIES'] ?? []), true) => in_array($this->language->text('full_date'), $rows, true)
                ? []
                : [$this->language->text('date')],
            in_array($name, self::strings($constants['URL_PROPERTIES'] ?? []), true) => [$this->language->text('url')],
            default => [],
        };
    }

    /**
     * What schema.org takes in this property, for the ones no rule says more about.
     */
    private function values(string $path): string
    {
        $name = substr($path, (int) strrpos('.' . $path, '.'));

        if (str_starts_with($name, '@')) {
            return $this->language->text($name);
        }

        $values = array_map(
            fn(string $range): string => $this->language->kind($range) ?? '`' . $range . '`',
            ($this->vocabulary->properties[$name] ?? null)->ranges ?? ['Text'],
        );
        $values = array_values(array_unique($values));
        $last = array_pop($values);

        return ucfirst($values === [] ? (string) $last : implode(', ', $values) . $this->language->text('or') . $last);
    }

    /**
     * The meaning written for the longest end of the path: "offers.price" before "price".
     */
    private function meaning(string $path): string
    {
        $keys = [$this->profile . ':' . $path];

        for ($rest = $path; $rest !== ''; $rest = str_contains($rest, '.') ? substr($rest, strpos($rest, '.') + 1) : '') {
            $keys[] = $rest;
        }

        foreach ($keys as $key) {
            if (isset($this->properties[$key])) {
                return $this->properties[$key][$this->language->value];
            }
        }

        throw new LogicException(sprintf('build/Docs/properties.php does not say what "%s" is (%s).', $path, $this->profile));
    }

    /**
     * @param array<array-key, mixed> $condition
     */
    private function condition(array $condition): string
    {
        $path = is_string($condition['path'] ?? null) ? $condition['path'] : '';
        $operator = (string) array_key_first(array_diff_key($condition, ['path' => true]));
        $expected = $condition[$operator] ?? null;

        if ($operator === 'lacksItem') {
            return $this->language->text('lacks_active_price');
        }

        if ($operator === 'present') {
            return $this->language->text($expected === true ? 'present' : 'absent', $path);
        }

        $values = array_values(array_unique(array_map(
            static fn(mixed $value): string => '`' . (is_string($value)
                // Another spelling of the same value is not worth listing.
                ? strtolower(preg_replace('~^https?://schema\.org/~', '', $value) ?? '') === strtolower($value) && $operator === 'equals'
                    ? strtolower($value)
                    : preg_replace('~^https?://schema\.org/~', '', $value)
                : json_encode($value, JSON_THROW_ON_ERROR)) . '`',
            is_array($expected) ? $expected : [$expected],
        )));

        return $this->language->text('is_' . $operator, $path, implode($this->language->text('or'), $values));
    }

    /**
     * A pattern in words. A list of values is read from the pattern itself; any other pattern has its own text.
     */
    private function pattern(string $pattern): string
    {
        $text = $this->language->pattern($pattern);

        if ($text !== null) {
            return $text;
        }

        $body = (string) preg_replace(['~^\~\^~', '~\$\~[a-zA-Z]*$~D', '~^\(?https\??://schema\\\\\.org/(\)\?)?~'], '', $pattern);

        if (preg_match('~^([A-Za-z]*)\(([A-Za-z0-9_|\- ]+)\)([A-Za-z]*)$~D', $body, $parts) === 1) {
            $values = array_map(static fn(string $value): string => $parts[1] . $value . $parts[3], explode('|', $parts[2]));
        } elseif (preg_match('~^[A-Za-z]+$~D', $body) === 1) {
            $values = [$body];
        } else {
            throw new LogicException(sprintf('Language::PATTERNS has no words for the pattern %s (%s).', $pattern, $this->profile));
        }

        return $this->language->text(count($values) === 1 ? 'value' : 'values', '`' . implode('`, `', $values) . '`');
    }

    /**
     * @return list<string>
     */
    private static function limits(mixed $range): array
    {
        return array_values(array_map(
            static fn(mixed $limit): string => is_scalar($limit) ? (string) $limit : '',
            is_array($range) ? $range : [],
        ));
    }

    /**
     * @return list<string>
     */
    private static function strings(mixed $values): array
    {
        return array_values(array_filter(is_array($values) ? $values : [], is_string(...)));
    }

    /**
     * @return list<array<array-key, mixed>>
     */
    private static function sets(mixed $values): array
    {
        return array_values(array_filter(is_array($values) ? $values : [], is_array(...)));
    }

    /**
     * @return array<string, mixed>
     */
    private static function map(mixed $values): array
    {
        $map = [];

        foreach (is_array($values) ? $values : [] as $key => $value) {
            $map[(string) $key] = $value;
        }

        return $map;
    }
}
