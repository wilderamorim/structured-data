<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Breadcrumb;
use ElePHPant\StructuredData\Schema\Contracts\WebPageContract;

/**
 * breadcrumb(): the trail of the page, rendered as a BreadcrumbList node of its own.
 */
trait Breadcrumbs
{
    private ?Breadcrumb $trail = null;

    /**
     * @param array<array-key, string|null>|null $trail names and URLs in order, the current page last with null
     */
    public function breadcrumb(?array $trail): static
    {
        $this->trail = $trail === null || $trail === [] ? null : Breadcrumb::make()->trail($trail);
        $this->provides('breadcrumbNodes');

        return $this;
    }

    protected function detachTrail(): void
    {
        $this->trail = $this->trail === null ? null : clone $this->trail;
    }

    /**
     * @return list<Node>
     */
    protected function breadcrumbNodes(Node $main): array
    {
        if ($this->trail === null) {
            return [];
        }

        $list = clone $this->trail->node();
        $list->id($this->pageId('BreadcrumbList') ?? '');

        // Only web pages have a "breadcrumb" property to point at it.
        if ($list->getId() !== null && $main instanceof WebPageContract) {
            $main->set('breadcrumb', $list->reference());
        }

        return [$list];
    }
}
