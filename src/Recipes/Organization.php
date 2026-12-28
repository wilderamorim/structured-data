<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\InteractionStatistics;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\SameAs;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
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

    public function email(string|Stringable|null $email): static
    {
        return $this->put('email', $email);
    }

    /**
     * @param string|null $telephone with country and area code
     */
    public function telephone(string|Stringable|null $telephone): static
    {
        return $this->put('telephone', $telephone);
    }

    /**
     * Call it once per address.
     *
     * @param string|Node|null $streetAddress the street, or a whole PostalAddress node
     * @param string|null $country ISO 3166-1 alpha-2 code
     */
    public function address(
        string|Node|null $streetAddress = null,
        ?string $locality = null,
        ?string $region = null,
        ?string $postalCode = null,
        ?string $country = null,
    ): static {
        if ($streetAddress instanceof Node) {
            if ($locality !== null || $region !== null || $postalCode !== null || $country !== null) {
                throw new InvalidArgumentException('address() takes a node alone.');
            }

            return $this->append('address', $streetAddress);
        }

        return $this->append('address', self::filled(Schema::postalAddress(), [
            'streetAddress' => $streetAddress,
            'addressLocality' => $locality,
            'addressRegion' => $region,
            'postalCode' => $postalCode,
            'addressCountry' => $country,
        ]));
    }

    /**
     * Call it once per way of contact.
     */
    public function contactPoint(?string $telephone = null, ?string $email = null, ?string $contactType = null): static
    {
        return $this->append('contactPoint', self::filled(Schema::contactPoint(), [
            'telephone' => $telephone,
            'email' => $email,
            'contactType' => $contactType,
        ]));
    }

    public function foundingDate(DateTimeInterface|Stringable|string|null $date): static
    {
        // A founding date has no time of day.
        return $this->put('foundingDate', $date instanceof DateTimeInterface ? $date->format('Y-m-d') : $date);
    }

    /**
     * Give the exact number, or a range.
     */
    public function numberOfEmployees(?int $value = null, ?int $min = null, ?int $max = null): static
    {
        return $this->put('numberOfEmployees', self::filled(Schema::quantitativeValue(), [
            'value' => $value,
            'minValue' => $min,
            'maxValue' => $max,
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
