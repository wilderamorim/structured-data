<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Validation;

/**
 * How serious an issue is.
 */
enum Level: string
{
    /** The data is wrong or a required property is missing. */
    case Error = 'error';

    /** A recommended property is missing, or something is not in the vocabulary. */
    case Warning = 'warning';

    /** Information about eligibility; nothing has to be fixed. */
    case Notice = 'notice';
}
