<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

/**
 * Applies the rules of a profile to a node.
 *
 * @internal
 */
final class RuleEvaluator
{
    /** @var list<Issue> */
    private array $issues = [];

    private function __construct(
        private readonly Document $document,
        private readonly Profile $profile,
        private readonly bool $secondary,
    ) {}

    /**
     * @param array<array-key, mixed> $node
     *
     * @param bool $secondary whether only the errors are wanted, to be told as notices
     *
     * @return list<Issue>
     */
    public static function evaluate(
        Profile $profile,
        array $node,
        Document $document,
        string $prefix,
        bool $secondary = false,
    ): array {
        $evaluator = new self($document, $profile, $secondary);
        $evaluator->apply($profile->rules, $node, $prefix);

        foreach ($profile->notices as $notice) {
            $evaluator->add(Level::Notice, 'notice', rtrim($prefix, '.'), $notice);
        }

        return $evaluator->issues;
    }

    /**
     * @param array<array-key, mixed> $node
     */
    private function apply(RuleSet $rules, array $node, string $prefix, bool $last = true): void
    {
        $this->presence($rules->required, $node, $prefix, Level::Error, 'required');

        if (! $last) {
            $this->presence($rules->requiredExceptLast, $node, $prefix, Level::Error, 'required');
        }

        $this->presence($rules->recommended, $node, $prefix, Level::Warning, 'recommended');

        $this->oneOf($rules->oneOf, $node, $prefix);

        foreach ($rules->recommendedOneOf as $group) {
            if (! $this->hasAny($group, $node)) {
                $this->add(Level::Warning, 'missing_recommended', self::groupPath($group, $prefix), sprintf(
                    'At least one of "%s" is recommended.',
                    implode('", "', $group),
                ));
            }
        }

        $this->minItems($rules->minItems, $node, $prefix);
        $this->maxItems($rules->maxItems, $node, $prefix);
        $this->unique($rules->unique, $node, $prefix);
        $this->sameType($rules->sameType, $node, $prefix);
        $this->formats($rules, $node, $prefix);

        foreach ($rules->conditional as [$condition, $then]) {
            if ($condition->matches($node, $this->document)) {
                $this->apply($then, $node, $prefix, $last);
            }
        }

        foreach ($rules->nested as $path => $sets) {
            foreach ($this->document->lookup($node, $path, $prefix) as [$found, $value]) {
                if ($value !== null) {
                    $items = Document::items($value, $found);

                    foreach ($items as $position => [$itemPath, $item]) {
                        $this->nested($sets, $item, $itemPath, $position === count($items) - 1);
                    }
                }
            }
        }
    }

    /**
     * @param list<RuleSet> $sets
     */
    private function nested(array $sets, mixed $value, string $path, bool $last): void
    {
        if ($this->document->isTruncated()) {
            return;
        }

        if (! is_array($value)) {
            // Plain text where a node is expected: everything the node would require is missing.
            if (! $sets[0]->allowText) {
                $required = [...$sets[0]->required, ...($last ? [] : $sets[0]->requiredExceptLast)];
                $this->presence($required, [], $path . '.', Level::Error, 'required');
                $this->oneOf($sets[0]->oneOf, [], $path . '.');
            }

            return;
        }

        $value = $this->document->resolve($value);

        if ($value === null) {
            return;
        }

        foreach (self::select($sets, Types::of($value)) as $set) {
            $this->apply($set, $value, $path . '.', $last);
        }
    }

    /**
     * The sets without types, plus those for the most specific types of the value. A value without type gets the
     * first set.
     *
     * @param list<RuleSet> $sets
     * @param list<string> $types
     *
     * @return list<RuleSet>
     */
    private static function select(array $sets, array $types): array
    {
        if ($types === []) {
            return [$sets[0]];
        }

        $matching = array_map(static fn(RuleSet $set): array => Types::matching($set->types, $types), $sets);
        $selected = [];

        foreach ($sets as $position => $set) {
            if ($set->types === [] || Types::isMostSpecific($matching[$position], $matching)) {
                $selected[] = $set;
            }
        }

        return $selected;
    }

    /**
     * @param list<list<string>> $groups
     * @param array<array-key, mixed> $node
     */
    private function oneOf(array $groups, array $node, string $prefix): void
    {
        foreach ($groups as $group) {
            if (! $this->hasAny($group, $node)) {
                $this->add(Level::Error, 'missing_one_of', self::groupPath($group, $prefix), sprintf(
                    'At least one of "%s" is required.',
                    implode('", "', $group),
                ));
            }
        }
    }

    /**
     * @param list<string> $paths
     * @param array<array-key, mixed> $node
     */
    private function presence(array $paths, array $node, string $prefix, Level $level, string $kind): void
    {
        foreach ($paths as $path) {
            foreach ($this->document->lookup($node, $path, $prefix) as [$found, $value]) {
                if ($value === null) {
                    $this->add($level, 'missing_' . $kind, $found, sprintf('Missing %s property "%s".', $kind, $path));
                }
            }
        }
    }

    /**
     * @param list<string> $paths
     * @param array<array-key, mixed> $node
     */
    private function hasAny(array $paths, array $node): bool
    {
        foreach ($paths as $path) {
            $found = $this->document->lookup($node, $path);

            // Nothing found means the value is behind an unknown reference and cannot be checked.
            if ($found === [] || array_filter($found, static fn(array $match): bool => $match[1] !== null) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string, int> $minItems
     * @param array<array-key, mixed> $node
     */
    private function minItems(array $minItems, array $node, string $prefix): void
    {
        foreach ($minItems as $path => $minimum) {
            foreach ($this->document->lookup($node, $path, $prefix) as [$found, $value]) {
                $count = $value === null ? 0 : count(Document::items($value, $found));

                // A missing property is the business of "required".
                if ($count > 0 && $count < $minimum) {
                    $this->add(Level::Error, 'min_items', $found, sprintf(
                        '"%s" needs at least %d items, got %d.',
                        $path,
                        $minimum,
                        $count,
                    ));
                }
            }
        }
    }

    /**
     * @param array<string, int> $maxItems
     * @param array<array-key, mixed> $node
     */
    private function maxItems(array $maxItems, array $node, string $prefix): void
    {
        foreach ($maxItems as $path => $maximum) {
            foreach ($this->document->lookup($node, $path, $prefix) as [$found, $value]) {
                $count = $value === null ? 0 : count(Document::items($value, $found));

                if ($count > $maximum) {
                    $this->add(Level::Error, 'max_items', $found, sprintf(
                        '"%s" takes at most %d items, got %d.',
                        $path,
                        $maximum,
                        $count,
                    ));
                }
            }
        }
    }

    /**
     * @param list<string> $paths
     * @param array<array-key, mixed> $node
     */
    private function unique(array $paths, array $node, string $prefix): void
    {
        foreach ($paths as $path) {
            $seen = [];

            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_string($value)) {
                    continue;
                }

                if (isset($seen[$value])) {
                    $this->add(Level::Error, 'duplicate_value', $found, sprintf(
                        '"%s" repeats a value that has to be unique: "%s".',
                        $found,
                        Format::excerpt($value),
                    ));
                }

                $seen[$value] = true;
            }
        }
    }

    /**
     * The values of a path have to be of the same one of the listed types; subtypes count as their type.
     *
     * @param array<string, list<string>> $sameType
     * @param array<array-key, mixed> $node
     */
    private function sameType(array $sameType, array $node, string $prefix): void
    {
        foreach ($sameType as $path => $types) {
            $typed = [];
            $seen = [];

            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                $value = is_array($value) ? $this->document->resolve($value) : null;
                $matching = $value === null ? [] : Types::matching($types, Types::of($value));

                if ($matching !== []) {
                    $typed[] = $found;
                    $seen[implode(' ', $matching)] = true;
                }
            }

            if (count($seen) > 1) {
                foreach ($typed as $found) {
                    $this->add(Level::Error, 'mixed_types', $found . '.@type', sprintf(
                        'All items of "%s" have to be of the same type.',
                        $path,
                    ));
                }
            }
        }
    }

    /**
     * @param array<array-key, mixed> $node
     */
    private function formats(RuleSet $rules, array $node, string $prefix): void
    {
        $this->matching($rules->patterns, $node, $prefix, Level::Error);
        $this->matching($rules->recommendedPatterns, $node, $prefix, Level::Warning);

        foreach ($rules->forbidden as $path) {
            foreach ($this->values($node, $path, $prefix) as [$found]) {
                $this->add(Level::Error, 'not_allowed', $found, sprintf('"%s" must not be used here.', $found));
            }
        }

        foreach ($rules->greaterThan as $path => $limit) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_numeric($value) || $value <= $limit) {
                    $this->add(Level::Error, 'invalid_value', $found, sprintf(
                        '"%s" has to be a number greater than %s: "%s".',
                        $found,
                        $limit,
                        Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
                    ));
                }
            }
        }

        foreach ($rules->numbers as $path) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_numeric($value)) {
                    $this->add(Level::Error, 'invalid_value', $found, sprintf(
                        '"%s" has to be a number: "%s".',
                        $found,
                        Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
                    ));
                }
            }
        }

        foreach ($rules->wholeNumbers as $path) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_numeric($value) || $value < 0 || (float) $value !== floor((float) $value)) {
                    $this->add(Level::Error, 'invalid_value', $found, sprintf(
                        '"%s" has to be a whole number, zero or more: "%s".',
                        $found,
                        Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
                    ));
                }
            }
        }

        foreach ($rules->between as $path => [$lowest, $highest]) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_numeric($value) || $value < $lowest || $value > $highest) {
                    $this->add(Level::Error, 'invalid_value', $found, sprintf(
                        '"%s" has to be a number from %s to %s: "%s".',
                        $found,
                        $lowest,
                        $highest,
                        Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
                    ));
                }
            }
        }

        foreach ($rules->dates as $path) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! Format::isDate($value)) {
                    $this->keep(NodeInspector::invalidDate($found, $value, $this->profile));
                }
            }
        }

        foreach ($rules->urls as $path) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (is_string($value) && ! Format::isAbsoluteUrl($value)) {
                    $this->keep(NodeInspector::invalidUrl($found, $value, $this->profile));
                }
            }
        }
    }

    /**
     * @param array<string, string> $patterns
     * @param array<array-key, mixed> $node
     */
    private function matching(array $patterns, array $node, string $prefix, Level $level): void
    {
        foreach ($patterns as $path => $pattern) {
            foreach ($this->values($node, $path, $prefix) as [$found, $value]) {
                if (! is_string($value) || preg_match($pattern, $value) !== 1) {
                    $this->add($level, 'invalid_format', $found, sprintf(
                        '"%s" is not in the expected format: "%s".',
                        $found,
                        Format::excerpt(is_scalar($value) ? (string) $value : get_debug_type($value)),
                    ));
                }
            }
        }
    }

    /**
     * @param array<array-key, mixed> $node
     *
     * @return list<array{string, mixed}>
     */
    private function values(array $node, string $path, string $prefix): array
    {
        $values = [];

        foreach ($this->document->lookup($node, $path, $prefix) as [$found, $value]) {
            if ($value !== null) {
                array_push($values, ...Document::items($value, $found));
            }
        }

        return $values;
    }

    /**
     * @param list<string> $group
     */
    private static function groupPath(array $group, string $prefix): string
    {
        return implode('|', array_map(static fn(string $path): string => $prefix . $path, $group));
    }

    private function add(Level $level, string $code, string $path, string $message): void
    {
        $this->keep(new Issue($level, $code, $path, $message, $this->profile->name, $this->profile->source));
    }

    private function keep(Issue $issue): void
    {
        // What a secondary profile finds is reported, if at all, as a notice: it must not use up the errors.
        if ($this->secondary && $issue->level !== Level::Error) {
            return;
        }

        if ($this->document->takeIssue($this->secondary ? Level::Notice : $issue->level)) {
            $this->issues[] = $issue;
        }
    }
}
