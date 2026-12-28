<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Contracts;

/**
 * An object, such as a model, that can describe itself as a job posting.
 */
interface HasJobPosting
{
    /**
     * @return array<string, mixed> indexed by the method names of Recipes\JobPosting
     */
    public function toJobPosting(): array;
}
