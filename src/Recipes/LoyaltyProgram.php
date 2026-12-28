<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use BackedEnum;
use ElePHPant\StructuredData\Contracts\HasLoyaltyProgram;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema;
use Stringable;

/**
 * Loyalty program (MemberProgram): https://developers.google.com/search/docs/appearance/structured-data/loyalty-program
 *
 * Google reads it under the Organization of the business: organization()->loyaltyProgram().
 *
 * @extends Recipe<Schema\MemberProgram>
 */
final class LoyaltyProgram extends Recipe
{
    public const PROFILE = 'loyalty-program';

    public function name(string|Stringable|null $name): static
    {
        return $this->put('name', $name);
    }

    public function description(string|Stringable|null $description): static
    {
        return $this->put('description', $description);
    }

    /**
     * Call it once per tier.
     *
     * @param list<string|BackedEnum|null>|string|null $benefits "TierBenefitLoyaltyPoints", "TierBenefitLoyaltyPrice"
     * @param int|float|string|null $points earned per currency unit spent
     * @param string|Node|null $requirement text, or a CreditCard, MonetaryAmount or UnitPriceSpecification node
     * @param string|null $id lets offers and shipping policies point to the tier
     */
    #[Repeatable]
    public function tier(
        ?string $name = null,
        array|string|null $benefits = null,
        ?string $url = null,
        int|float|string|null $points = null,
        string|Node|null $requirement = null,
        ?string $id = null,
    ): static {
        $benefits = Commerce::terms($benefits);
        $tier = Commerce::filled(Schema::memberProgramTier(), [
            'name' => $name,
            'url' => $url,
            'hasTierRequirement' => $requirement,
            'hasTierBenefit' => $benefits === null ? null : (array) $benefits,
            'membershipPointsEarned' => $points,
        ]);

        return $this->append('hasTiers', $tier?->id($id ?? ''));
    }

    protected static function contract(): string
    {
        return HasLoyaltyProgram::class;
    }

    protected function createNode(): Node
    {
        return Schema::memberProgram();
    }
}
