<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData;

use ElePHPant\StructuredData\Support\Renderer;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\ValidationException;
use ElePHPant\StructuredData\Validation\Validator;
use Stringable;

/**
 * Several nodes rendered as one JSON-LD document. Nodes sharing an id are merged when the graph is read,
 * so the objects added to it are never changed.
 */
final class Graph implements Stringable
{
    /** @var list<Node> */
    private array $added = [];

    public static function make(): static
    {
        return new static();
    }

    public function add(Node ...$nodes): static
    {
        array_push($this->added, ...array_values($nodes));

        return $this;
    }

    /**
     * One node per id, at the position of its first occurrence; a later non-empty value wins.
     *
     * @return list<Node>
     */
    public function nodes(): array
    {
        $nodes = [];
        $positions = [];

        foreach ($this->added as $node) {
            $id = $node->getId();

            if ($id !== null && isset($positions[$id])) {
                $nodes[$positions[$id]] = $nodes[$positions[$id]]->mergedWith($node);

                continue;
            }

            if ($id !== null) {
                $positions[$id] = count($nodes);
            }

            $nodes[] = $node;
        }

        return array_values($nodes);
    }

    /**
     * Looks up the nodes added to the graph, not the ones nested inside them.
     */
    public function find(string $id): ?Node
    {
        foreach ($this->nodes() as $node) {
            if ($node->getId() === $id) {
                return $node;
            }
        }

        return null;
    }

    public function isEmpty(): bool
    {
        return $this->added === [];
    }

    /**
     * @param string|null $profile the rule profile to apply to the nodes of its types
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

    /**
     * @return array<string, mixed> without "@context"; "@graph" is used only for two or more nodes
     */
    public function toArray(): array
    {
        $nodes = array_map(static fn(Node $node): array => $node->toArray(), $this->nodes());

        return match (count($nodes)) {
            0 => [],
            1 => $nodes[0],
            default => ['@graph' => $nodes],
        };
    }

    /**
     * An empty string for an empty graph.
     */
    public function toJson(): string
    {
        return $this->isEmpty() ? '' : Renderer::json($this->toArray());
    }

    /**
     * An empty string for an empty graph.
     */
    public function toScript(?string $nonce = null): string
    {
        return $this->isEmpty() ? '' : Renderer::script($this->toArray(), $nonce);
    }

    public function __toString(): string
    {
        return $this->toScript();
    }
}
