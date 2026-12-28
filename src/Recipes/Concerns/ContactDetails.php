<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * email(), telephone(), address() and contactPoint() of an organization or a business.
 */
trait ContactDetails
{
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
     * @param string|null $addressCountry ISO 3166-1 alpha-2 code
     */
    #[Repeatable]
    public function address(
        string|Node|null $streetAddress = null,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        ?string $addressCountry = null,
    ): static {
        if ($streetAddress instanceof Node) {
            if ($addressLocality !== null || $addressRegion !== null || $postalCode !== null || $addressCountry !== null) {
                throw new InvalidArgumentException('address() takes a node alone.');
            }

            return $this->append('address', $streetAddress);
        }

        return $this->append('address', self::filled(Schema::postalAddress(), [
            'streetAddress' => $streetAddress,
            'addressLocality' => $addressLocality,
            'addressRegion' => $addressRegion,
            'postalCode' => $postalCode,
            'addressCountry' => $addressCountry,
        ]));
    }

    /**
     * Call it once per way of contact.
     */
    #[Repeatable]
    public function contactPoint(?string $telephone = null, ?string $email = null, ?string $contactType = null): static
    {
        return $this->append('contactPoint', self::filled(Schema::contactPoint(), [
            'telephone' => $telephone,
            'email' => $email,
            'contactType' => $contactType,
        ]));
    }
}
