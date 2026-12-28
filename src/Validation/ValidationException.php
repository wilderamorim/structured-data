<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

use RuntimeException;

/**
 * Thrown by assertValid() when the report has errors.
 */
final class ValidationException extends RuntimeException
{
    public function __construct(public readonly Report $report)
    {
        parent::__construct("Structured data is not valid:\n" . implode("\n", $report->errors()));
    }
}
