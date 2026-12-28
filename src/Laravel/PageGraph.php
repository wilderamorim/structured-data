<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel;

use BadMethodCallException;
use Closure;
use ElePHPant\StructuredData\Graph;
use ElePHPant\StructuredData\Meta\Meta;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Support\Renderer;
use ElePHPant\StructuredData\Validation\Issue;
use ElePHPant\StructuredData\Validation\Level;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\ValidationException;
use InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Stringable;
use Throwable;

/**
 * The structured data of the current page: what is added is rendered by @structuredData, as one graph. Its head tags,
 * set with meta(), are apart and rendered by @metaTags.
 *
 * It also has one method for each recipe of StructuredData, such as article(); calling one adds nothing to the page.
 * Use it through the facade, which documents them.
 */
final class PageGraph implements Stringable
{
    /** Past this many, the log says how many issues there are instead of listing them. */
    private const MAX_LOGGED = 50;

    /** @var list<Node|Recipes\Recipe<covariant Node>> */
    private array $items = [];

    private ?Meta $head = null;

    /**
     * @param array<array-key, mixed> $organization values for Organization::from()
     * @param array<array-key, mixed> $website values for WebSite::from()
     * @param string $validation "off", "log" or "throw"
     * @param Closure(): LoggerInterface $logger
     * @param Closure(): ?string $nonce the Content Security Policy nonce of the request
     * @param (Closure(): Meta)|null $defaults new head tags with what the configuration says
     */
    public function __construct(
        private readonly array $organization,
        private readonly array $website,
        private readonly string $validation,
        private readonly Closure $logger,
        private readonly Closure $nonce,
        private readonly ?Closure $defaults = null,
    ) {}

    /**
     * A recipe of StructuredData.
     *
     * @param array<array-key, mixed> $arguments
     */
    public function __call(string $method, array $arguments): mixed
    {
        $recipe = [StructuredData::class, $method];

        if (! is_callable($recipe)) {
            throw new BadMethodCallException(sprintf('Call to undefined method %s::%s().', self::class, $method));
        }

        return $recipe(...$arguments);
    }

    /**
     * Without data, the organization of the configuration.
     *
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public function organization(array|object|null $data = null): Recipes\Organization
    {
        return Recipes\Organization::from($data ?? self::filled($this->organization));
    }

    /**
     * The configured organization, as in ->publisher(StructuredData::publisher()).
     */
    public function publisher(): Recipes\Organization
    {
        return $this->organization();
    }

    /**
     * Without data, the site of the configuration.
     *
     * @param array<array-key, mixed>|object|null $data see Recipe::from()
     */
    public function website(array|object|null $data = null): Recipes\WebSite
    {
        return Recipes\WebSite::from($data ?? self::filled($this->website));
    }

    /**
     * The head tags of the page, the same object during the whole request. A recipe is what the page is about, read
     * when the tags are rendered and never changed; an array is indexed by method name of Meta. What was set before
     * stays.
     *
     * @param Recipes\Recipe<covariant Node>|array<array-key, mixed>|null $data
     *
     * @throws InvalidArgumentException for an array with an unknown key or a value its method cannot take
     */
    public function meta(Recipes\Recipe|array|null $data = null): Meta
    {
        $this->head ??= $this->defaults === null ? new Meta() : ($this->defaults)();

        if ($data instanceof Recipes\Recipe) {
            $this->head->about($data);
        } elseif ($data !== null) {
            MetaData::fill($this->head, $data);
        }

        return $this->head;
    }

    /**
     * Puts nodes and recipes on the page. They are read when it is rendered, so they can still be changed.
     *
     * @param Node|Recipes\Recipe<covariant Node> ...$items
     */
    public function add(Node|Recipes\Recipe ...$items): static
    {
        array_push($this->items, ...array_values($items));

        return $this;
    }

    public function isEmpty(): bool
    {
        return $this->items === [];
    }

    /**
     * The graph of the page: one node per id, and a reference wherever a node that is already at the top level was
     * nested; what only the nested copy said goes to the top-level node. It is made of copies; the added objects are
     * not changed.
     */
    public function graph(): Graph
    {
        return self::referencing($this->merged());
    }

    /**
     * @return array<string, mixed> without "@context"
     */
    public function toArray(): array
    {
        return $this->graph()->toArray();
    }

    /**
     * An empty string for an empty page.
     */
    public function toJson(): string
    {
        return $this->graph()->toJson();
    }

    /**
     * The script element, validated first as configured. An empty string for an empty page.
     *
     * @param string|null $nonce instead of the one of the request
     *
     * @throws ValidationException when validation is "throw" and finds errors
     */
    public function toScript(?string $nonce = null): string
    {
        if ($this->isEmpty()) {
            return '';
        }

        $this->check();

        $data = $this->toArray();

        return $data === [] ? '' : Renderer::script($data, $nonce ?? ($this->nonce)());
    }

    public function __toString(): string
    {
        return $this->toScript();
    }

    private function check(): void
    {
        if ($this->validation === 'off') {
            return;
        }

        if ($this->validation === 'throw') {
            $report = $this->report();

            if (! $report->passes()) {
                throw new ValidationException($report);
            }

            return;
        }

        try {
            $this->log($this->report());
        } catch (Throwable $exception) {
            try {
                ($this->logger)()->error('Structured data could not be validated.', ['exception' => $exception]);
            } catch (Throwable) {
                // Nowhere left to say it, and the page matters more.
            }
        }
    }

    private function log(Report $report): void
    {
        $errors = $report->errors();
        $warnings = $report->warnings();

        if ($errors === [] && $warnings === []) {
            return;
        }

        ($this->logger)()->log($errors === [] ? 'debug' : 'warning', 'Structured data has issues.', [
            'error_count' => count($errors),
            'warning_count' => count($warnings),
            'errors' => self::lines($errors),
            'warnings' => self::lines($warnings),
        ]);
    }

    /**
     * @param list<Issue> $issues
     *
     * @return list<string>
     */
    private static function lines(array $issues): array
    {
        return array_map(strval(...), array_slice($issues, 0, self::MAX_LOGGED));
    }

    /**
     * Each recipe is validated with its own profile, together with what other items say about its nodes; the other
     * nodes are validated together.
     */
    private function report(): Report
    {
        $page = $this->merged()->nodes();
        $covered = [];
        $reports = [];

        foreach ($this->items as $position => $item) {
            if (! $item instanceof Recipes\Recipe) {
                continue;
            }

            $own = $item->graph()->nodes();
            $ids = [];

            foreach ($own as $node) {
                $id = $node->getId();

                if ($id !== null) {
                    $ids[$id] = true;
                }
            }

            $covered += $ids;
            $same = array_filter($page, static fn(Node $node): bool => isset($ids[$node->getId() ?? '']));
            // After its own nodes, so that the values of the page win.
            $report = self::referencing(Graph::make()->add(...$own, ...$same))->validate($item->validationProfile());
            // Which item it is, so that the same problem in two of them is not taken for one.
            $reports[] = self::labelled($report, ($own[0] ?? null)?->getId() ?? 'item ' . ($position + 1));
        }

        $others = [];
        $byId = [];

        foreach ($page as $node) {
            $byId[$node->getId() ?? ''] = $node;
        }

        foreach ($this->items as $item) {
            if ($item instanceof Node && ! isset($covered[$item->getId() ?? ''])) {
                // As the page renders it.
                $id = $item->getId();
                $others[] = $id === null ? $item : $byId[$id];
            }
        }

        if ($others !== []) {
            $reports[] = self::referencing(Graph::make()->add(...$others))->validate();
        }

        $issues = [];

        foreach ($reports as $report) {
            foreach ($report->issues() as $issue) {
                if ($issue->level !== Level::Notice) {
                    $issues[(string) $issue] = $issue;
                }
            }
        }

        return new Report(array_values($issues));
    }

    private static function labelled(Report $report, string $label): Report
    {
        return new Report(array_map(static fn(Issue $issue): Issue => new Issue(
            $issue->level,
            $issue->code,
            $issue->path,
            sprintf('%s [%s]', $issue->message, $label),
            $issue->profile,
            $issue->source,
        ), $report->issues()));
    }

    private function merged(): Graph
    {
        $graph = Graph::make();

        foreach ($this->items as $item) {
            $graph->add(...($item instanceof Node ? [$item] : $item->graph()->nodes()));
        }

        return self::completed($graph);
    }

    /**
     * Gives each top-level node what only its nested copies say, before they become references. The values of the
     * top-level node win, then those of the first copy that has one.
     */
    private static function completed(Graph $graph): Graph
    {
        $nodes = $graph->nodes();
        $top = [];

        foreach ($nodes as $position => $node) {
            $id = $node->getId();

            if ($id !== null) {
                $top[$id] = $position;
            }
        }

        $copies = [];

        foreach ($nodes as $node) {
            foreach (array_keys($node->toArray()) as $name) {
                self::collect($node->get((string) $name), $top, $copies);
            }
        }

        foreach ($copies as [$position, $types, $properties]) {
            $node = clone $nodes[$position];

            foreach ($types as $type) {
                $node->addType($type);
            }

            foreach ($properties as $name => $value) {
                $name = (string) $name;

                if ($name !== '' && ! str_starts_with($name, '@') && ! $node->has($name)) {
                    $node->set($name, $value);
                }
            }

            $nodes[$position] = $node;
        }

        return Graph::make()->add(...$nodes);
    }

    /**
     * Finds the nested copies of top-level nodes, however deep.
     *
     * @param array<string, int> $top the position of each top-level id
     * @param list<array{int, list<string>, array<mixed>}> $copies the position, types and properties of each
     */
    private static function collect(mixed $value, array $top, array &$copies): void
    {
        if ($value instanceof Node) {
            $id = $value->getId();
            $data = $value->toArray();
            $types = $data['@type'] ?? [];
            $properties = [];

            foreach (array_keys($data) as $name) {
                $properties[(string) $name] = $value->get((string) $name);
            }
        } elseif (is_array($value)) {
            $id = $value['@id'] ?? null;
            $types = $value['@type'] ?? [];
            $properties = $value;
        } else {
            return;
        }

        if (is_string($id) && isset($top[$id])) {
            $copies[] = [$top[$id], array_values(array_filter((array) $types, is_string(...))), $properties];
        }

        foreach ($properties as $item) {
            self::collect($item, $top, $copies);
        }
    }

    private static function referencing(Graph $graph): Graph
    {
        $nodes = $graph->nodes();
        $top = [];

        foreach ($nodes as $node) {
            $id = $node->getId();

            if ($id !== null) {
                $top[$id] = true;
            }
        }

        return Graph::make()->add(...array_map(static fn(Node $node): Node => self::copy($node, $top), $nodes));
    }

    /**
     * @param array<string, true> $top the ids of the top-level nodes
     */
    private static function copy(Node $node, array $top): Node
    {
        $copy = clone $node;

        foreach (array_keys($copy->toArray()) as $name) {
            $name = (string) $name;

            if ($name !== '@type' && $name !== '@id') {
                $copy->set($name, self::nested($copy->get($name), $top));
            }
        }

        return $copy;
    }

    /**
     * @param array<string, true> $top
     */
    private static function nested(mixed $value, array $top): mixed
    {
        if ($value instanceof Node) {
            $id = $value->getId();

            return $id !== null && isset($top[$id]) ? new Reference($id) : self::copy($value, $top);
        }

        if (! is_array($value)) {
            return $value;
        }

        $id = $value['@id'] ?? null;

        if (is_string($id) && isset($top[$id])) {
            return new Reference($id);
        }

        return array_map(static fn(mixed $item): mixed => self::nested($item, $top), $value);
    }

    /**
     * @param array<array-key, mixed> $values
     *
     * @return array<array-key, mixed> without the values left empty in the configuration
     */
    private static function filled(array $values): array
    {
        return array_filter($values, static fn(mixed $value): bool => $value !== null && $value !== '' && $value !== []);
    }
}
