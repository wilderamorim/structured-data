<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\CommercePolicies;
use ElePHPant\StructuredData\Recipes\Concerns\ContactDetails;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\InteractionStatistics;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\SameAs;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Organization: https://developers.google.com/search/docs/appearance/structured-data/organization
 *
 * For a more specific type, add it: ->with(fn ($node) => $node->addType('OnlineStore')).
 *
 * @extends Recipe<Schema\Organization>
 */
final class Organization extends Recipe
{
    use CommercePolicies;
    use ContactDetails;
    use Images;
    use InteractionStatistics;
    use Names;
    use SameAs;

    public const PROFILE = 'organization';

    public function legalName(string|Stringable|null $name): static
    {
        return $this->put('legalName', $name);
    }

    /**
     * @param string|Node|Stringable|null $logo a URL or an ImageObject, at least 112x112 pixels
     */
    public function logo(string|Node|Stringable|null $logo): static
    {
        return $this->put('logo', $logo);
    }

    public function foundingDate(DateTimeInterface|Stringable|string|null $date): static
    {
        // A founding date has no time of day.
        return $this->put('foundingDate', $date instanceof DateTimeInterface ? $date->format('Y-m-d') : $date);
    }

    /**
     * Give the exact number, or a range.
     */
    public function numberOfEmployees(
        int|string|null $value = null,
        int|string|null $minValue = null,
        int|string|null $maxValue = null,
    ): static {
        return $this->put('numberOfEmployees', self::filled(Schema::quantitativeValue(), [
            'value' => $value,
            'minValue' => $minValue,
            'maxValue' => $maxValue,
        ]));
    }

    public function vatId(string|Stringable|null $id): static
    {
        return $this->put('vatID', $id);
    }

    public function taxId(string|Stringable|null $id): static
    {
        return $this->put('taxID', $id);
    }

    /**
     * @param string|null $code "ICD:identifier", such as "0199:724500PMK2A2M1SQQ228"
     */
    public function iso6523Code(string|Stringable|null $code): static
    {
        return $this->put('iso6523Code', $code);
    }

    public function duns(string|Stringable|null $duns): static
    {
        return $this->put('duns', $duns);
    }

    public function leiCode(string|Stringable|null $code): static
    {
        return $this->put('leiCode', $code);
    }

    public function naics(string|Stringable|null $code): static
    {
        return $this->put('naics', $code);
    }

    public function globalLocationNumber(string|Stringable|null $number): static
    {
        return $this->put('globalLocationNumber', $number);
    }

    protected static function contract(): string
    {
        return HasOrganization::class;
    }

    protected function createNode(): Node
    {
        return Schema::organization();
    }
}
