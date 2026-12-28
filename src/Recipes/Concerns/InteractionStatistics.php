<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Schema;

/**
 * Counters such as followers and posts.
 */
trait InteractionStatistics
{
    /**
     * @param string|null $action "FollowAction", "LikeAction", "BefriendAction" or a full schema.org URL
     */
    #[Repeatable]
    public function interactionStatistic(?string $action = null, int|string|null $count = null): static
    {
        return $this->counter('interactionStatistic', $action, $count);
    }

    /**
     * What the person or organization did, such as "WriteAction" for the number of posts.
     */
    #[Repeatable]
    public function agentInteractionStatistic(?string $action = null, int|string|null $count = null): static
    {
        return $this->counter('agentInteractionStatistic', $action, $count);
    }

    private function counter(string $property, ?string $action, int|string|null $count): static
    {
        if ($count === null || $count === '') {
            return $this;
        }

        if ($action !== null && $action !== '' && ! str_contains($action, '/')) {
            $action = 'https://schema.org/' . $action;
        }

        return $this->append($property, self::filled(Schema::interactionCounter(), [
            'interactionType' => $action,
            'userInteractionCount' => $count,
        ]));
    }
}
