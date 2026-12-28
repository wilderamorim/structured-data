<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Reader;
use ElePHPant\StructuredData\Support\Normalizer;
use InvalidArgumentException;
use JsonException;
use LengthException;
use UnexpectedValueException;

/**
 * Checks structured data against the vocabulary and against the rule profiles of Google's formats.
 *
 * Each top-level node gets one main profile: the one asked for, or else the least demanding of the most specific
 * ones for its type, with what the others require reported as notices. Additive profiles apply on top of it.
 * Nested nodes only follow the rules of the node that contains them.
 *
 * A top-level node that another one references, the first one aside, is there to support it: unless its profile was
 * asked for, it reports errors and no recommendations.
 */
final readonly class Validator
{
    /** The most JSON values, nested ones included, that are validated from HTML or JSON text. */
    public const MAX_VALUES = 50_000;

    /** Past this many blocks that cannot be read, the others are not listed. */
    private const MAX_BLOCK_ISSUES = 100;

    private Profiles $profiles;

    public function __construct(?Profiles $profiles = null)
    {
        $this->profiles = $profiles ?? Profiles::bundled();
    }

    /**
     * Never throws for bad data: problems are reported as issues.
     *
     * @param Node|Graph|array<mixed> $data a node, a graph or decoded JSON-LD
     * @param string|null $profile the profile to apply to the top-level nodes of its types
     */
    public function validate(Node|Graph|array $data, ?string $profile = null): Report
    {
        $forced = $profile === null ? null : $this->profiles->get($profile);

        if ($profile !== null && $forced === null) {
            return new Report([new Issue(Level::Error, 'unknown_profile', '', sprintf('Unknown profile "%s".', Format::excerpt($profile)))]);
        }

        try {
            $data = Normalizer::normalize($data instanceof Graph ? $data->toArray() : $data);
        } catch (InvalidArgumentException $exception) {
            return new Report([new Issue(Level::Error, 'unsupported_value', '', $exception->getMessage())]);
        }

        $document = new Document(is_array($data) ? $data : []);
        $issues = [];
        $matched = false;
        $referenced = self::referencedIds($document->nodes);
        $hasSubject = $forced !== null && array_filter(
            $document->nodes,
            fn(array $node): bool => self::matchingTypes($forced, $node) !== [] && ! $this->isBystander($forced, $node, $document),
        ) !== [];

        foreach ($document->nodes as $position => $node) {
            $prefix = $document->prefix($position);
            $applies = $forced !== null && self::matchingTypes($forced, $node) !== []
                && ! ($hasSubject && $this->isBystander($forced, $node, $document));
            $matched = $matched || $applies;

            $id = $node['@id'] ?? null;
            $supporting = $position > 0 && is_string($id) && isset($referenced[$id]);

            array_push($issues, ...$this->validateNode($node, $document, $prefix, $applies ? $forced : null, $supporting));
        }

        if ($forced !== null && ! $matched) {
            $issues[] = new Issue(Level::Error, 'profile_mismatch', '', sprintf(
                'Profile "%s" applies to %s, which the data does not have.',
                $forced->name,
                implode(', ', $forced->rules->types),
            ), $forced->name, $forced->source);
        }

        if ($document->isTruncated()) {
            $issues[] = new Issue(Level::Error, 'too_many_issues', '', 'Not everything was checked: there is too much to check.');
        }

        if ($document->hasOmittedWarnings()) {
            $issues[] = new Issue(Level::Notice, 'warnings_omitted', '', sprintf(
                'Only the first %d warnings and notices are listed.',
                Document::MAX_ISSUES,
            ));
        }

        if ($document->typesDropped) {
            $issues[] = new Issue(Level::Notice, 'types_omitted', '', sprintf(
                'A node has more than %d types; the others were not checked.',
                Document::MAX_TYPES,
            ));
        }

        if ($document->prefixedProperties) {
            $issues[] = new Issue(Level::Notice, 'prefixed_property', '', 'Properties written with a "schema:" or '
                . '"schema.org/" prefix are not interpreted: they are read as unknown ones.');
        }

        return new Report(self::unique($issues));
    }

    /**
     * Validates all the JSON-LD of a page as one document, reporting the blocks that cannot be read.
     *
     * A page without JSON-LD gets the "no_json_ld" notice, which is not an error, and a page that is not UTF-8 the
     * "converted_encoding" one.
     *
     * @param string|null $profile the profile to apply to the top-level nodes of its types
     */
    public function validateHtml(string $html, ?string $profile = null): Report
    {
        try {
            [$blocks, $charset] = Reader::read($html);
        } catch (LengthException $exception) {
            return new Report([new Issue(Level::Error, 'input_too_large', '', $exception->getMessage())]);
        } catch (UnexpectedValueException $exception) {
            return new Report([new Issue(Level::Error, 'unsupported_encoding', '', $exception->getMessage())]);
        }

        $notices = $charset === null ? [] : [new Issue(Level::Notice, 'converted_encoding', '', sprintf(
            'The page is not UTF-8; it was read as %s.',
            $charset,
        ))];

        if ($blocks === []) {
            $notices[] = new Issue(Level::Notice, 'no_json_ld', '', 'No JSON-LD found in the HTML.');
            // An unknown profile is a mistake even when there is nothing to apply it to.
            $issues = $profile === null ? [] : $this->validate([], $profile)->issues();

            return new Report([...$notices, ...$issues]);
        }

        return new Report([...$notices, ...$this->validateBlocks($blocks, 'script[%d]', $profile)->issues()]);
    }

    /**
     * Validates a JSON-LD text. Text that cannot be read is reported as an issue.
     *
     * @param string|null $profile the profile to apply to the top-level nodes of its types
     */
    public function validateJson(string $json, ?string $profile = null): Report
    {
        return $this->validateBlocks([$json], '', $profile);
    }

    /**
     * @param non-empty-list<string> $blocks
     * @param string $path the path of a block, given its position
     */
    private function validateBlocks(array $blocks, string $path, ?string $profile): Report
    {
        $issues = [];
        $documents = [];
        $values = 0;

        foreach ($blocks as $position => $json) {
            // One issue past the limit is enough to know that there are more.
            if (count($issues) > self::MAX_BLOCK_ISSUES) {
                break;
            }

            try {
                $found = Reader::decode($json);
            } catch (LengthException $exception) {
                $issues[] = new Issue(Level::Error, 'input_too_large', sprintf($path, $position), $exception->getMessage());

                continue;
            } catch (JsonException $exception) {
                $issues[] = new Issue(Level::Error, 'invalid_json', sprintf($path, $position), sprintf(
                    'Invalid JSON-LD: %s.',
                    $exception->getMessage(),
                ));

                continue;
            }

            if (! self::hasNodes($found)) {
                $issues[] = new Issue(Level::Error, 'empty_json_ld', sprintf($path, $position), 'The JSON-LD has no node.');

                continue;
            }

            $values += count($found, COUNT_RECURSIVE);

            if ($values > self::MAX_VALUES) {
                return new Report([...$issues, new Issue(Level::Error, 'input_too_large', '', sprintf(
                    'The JSON-LD has more than %d values.',
                    self::MAX_VALUES,
                ))]);
            }

            array_push($documents, ...$found);
        }

        if (count($issues) > self::MAX_BLOCK_ISSUES) {
            $issues = array_slice($issues, 0, self::MAX_BLOCK_ISSUES);
            $issues[] = new Issue(Level::Error, 'too_many_issues', '', 'There are more blocks that cannot be read.');
        }

        if ($documents !== []) {
            array_push($issues, ...$this->validate($documents, $profile)->issues());
        }

        return new Report($issues);
    }

    /**
     * Whether there is something to validate: anything but empty values and a lone "@context".
     *
     * @param list<array<array-key, mixed>> $documents
     */
    private static function hasNodes(array $documents): bool
    {
        $data = Normalizer::normalize($documents);

        foreach ((new Document(is_array($data) ? $data : []))->nodes as $node) {
            if (array_diff_key($node, ['@context' => true]) !== []) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<array-key, mixed> $node
     *
     * @return list<Issue>
     */
    private function validateNode(
        array $node,
        Document $document,
        string $prefix,
        ?Profile $forced,
        bool $supporting,
    ): array {
        $issues = [];
        $omitted = false;

        if (Types::of($node) === []) {
            $issues[] = new Issue(Level::Warning, 'missing_type', $prefix . '@type', 'The node has no type.');
        }

        $candidates = $this->candidates($node, $document);
        $additive = array_filter($candidates, static fn(Profile $profile): bool => $profile->additive);
        $others = [];

        if ($forced !== null && $forced->additive) {
            $additive[$forced->name] = $forced;
        }

        if ($forced !== null && ! $forced->additive) {
            $main = $forced;
        } else {
            $others = self::mostSpecific(
                array_filter($candidates, static fn(Profile $profile): bool => ! $profile->additive),
                $node,
            );
            $main = array_shift($others);
        }

        foreach ($main === null ? $additive : [$main, ...array_values($additive)] as $profile) {
            foreach (RuleEvaluator::evaluate($profile, $node, $document, $prefix) as $issue) {
                if ($supporting && $profile !== $forced && $issue->level === Level::Warning) {
                    $omitted = true;
                } else {
                    $issues[] = $issue;
                }
            }
        }

        if ($omitted) {
            $issues[] = new Issue(Level::Notice, 'supporting_node', rtrim($prefix, '.'), sprintf(
                'Recommendations for this %s are not listed because another node refers to it; validate it on its own to see them.',
                Format::excerpt(implode(', ', Types::of($node))),
            ));
        }

        array_push($issues, ...NodeInspector::inspect($node, $prefix, $document));

        // What another profile would require is only worth knowing when the main one does not already ask for it.
        $reported = array_map(static fn(Issue $issue): string => $issue->path, $issues);

        foreach ($others as $profile) {
            foreach (RuleEvaluator::evaluate($profile, $node, $document, $prefix, secondary: true) as $issue) {
                if ($issue->level === Level::Error && ! in_array($issue->path, $reported, true)) {
                    $reported[] = $issue->path;
                    $issues[] = new Issue(Level::Notice, $issue->code, $issue->path, sprintf(
                        'For "%s": %s',
                        $profile->name,
                        $issue->message,
                    ), $issue->profile, $issue->source);
                }
            }
        }

        return $issues;
    }

    /**
     * The ids each node is referred to by from another node.
     *
     * @param list<array<array-key, mixed>> $nodes
     *
     * @return array<string, true>
     */
    private static function referencedIds(array $nodes): array
    {
        $referenced = [];

        foreach ($nodes as $node) {
            $own = $node['@id'] ?? null;
            $values = array_values($node);

            while ($values !== []) {
                $value = array_pop($values);

                if (! is_array($value)) {
                    continue;
                }

                $id = $value['@id'] ?? null;

                if (is_string($id) && $id !== $own && array_diff(array_keys($value), ['@id', '@type']) === []) {
                    $referenced[$id] = true;
                }

                array_push($values, ...array_values($value));
            }
        }

        return $referenced;
    }

    /**
     * The profiles that can be chosen automatically for a node.
     *
     * @param array<array-key, mixed> $node
     *
     * @return array<string, Profile>
     */
    private function candidates(array $node, Document $document): array
    {
        return array_filter($this->profiles->all(), static function (Profile $profile) use ($node, $document): bool {
            if (! $profile->auto || self::matchingTypes($profile, $node) === [] || $profile->isStub($node)) {
                return false;
            }

            foreach ($profile->when as $condition) {
                if (! $condition->matches($node, $document)) {
                    return false;
                }
            }

            return true;
        });
    }

    /**
     * Whether an asked-for profile should leave a node alone when the data has a node it is really about: a stub, or a
     * node that has a profile of its own for a more specific type (a ProductGroup next to its products).
     *
     * @param array<array-key, mixed> $node
     */
    private function isBystander(Profile $forced, array $node, Document $document): bool
    {
        if ($forced->isStub($node)) {
            return true;
        }

        $types = self::matchingTypes($forced, $node);

        foreach ($this->candidates($node, $document) as $candidate) {
            $own = self::matchingTypes($candidate, $node);

            if (! $candidate->additive && $own !== [] && Types::isMostSpecific($own, [$own, $types])
                && ! Types::isMostSpecific($types, [$own, $types])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Drops the profiles whose types are all supertypes of another candidate's, then orders from the least demanding.
     *
     * @param array<string, Profile> $profiles
     * @param array<array-key, mixed> $node
     *
     * @return list<Profile>
     */
    private static function mostSpecific(array $profiles, array $node): array
    {
        $types = array_map(static fn(Profile $profile): array => self::matchingTypes($profile, $node), $profiles);

        $specific = array_values(array_filter(
            $profiles,
            static fn(Profile $profile): bool => Types::isMostSpecific($types[$profile->name], $types),
        ));

        usort(
            $specific,
            static fn(Profile $a, Profile $b): int => [$a->rules->demand(), $a->name] <=> [$b->rules->demand(), $b->name],
        );

        return $specific;
    }

    /**
     * The types of the profile that the node has, directly or through a subtype.
     *
     * @param array<array-key, mixed> $node
     *
     * @return list<string>
     */
    private static function matchingTypes(Profile $profile, array $node): array
    {
        return Types::matching($profile->rules->types, Types::of($node));
    }

    /**
     * One issue per problem and path, keeping the most serious one.
     *
     * @param list<Issue> $issues
     *
     * @return list<Issue>
     */
    private static function unique(array $issues): array
    {
        $rank = [Level::Error->value => 2, Level::Warning->value => 1, Level::Notice->value => 0];
        $unique = [];

        foreach ($issues as $issue) {
            $key = implode("\0", [
                str_replace(['missing_required', 'missing_recommended'], 'missing', $issue->code),
                $issue->path,
                $issue->code === 'notice' ? $issue->message : '',
            ]);

            if (! isset($unique[$key]) || $rank[$issue->level->value] > $rank[$unique[$key]->level->value]) {
                $unique[$key] = $issue;
            }
        }

        return array_values($unique);
    }
}
