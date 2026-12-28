<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasProduct;
use ElePHPant\StructuredData\Contracts\HasProductGroup;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\ProductDetails;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\ProductContract;
use Stringable;

/**
 * ProductGroup, for a product sold in variants: https://developers.google.com/search/docs/appearance/structured-data/product-variants
 *
 * @extends Recipe<Schema\ProductGroup>
 */
final class ProductGroup extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use ProductDetails;
    use Ratings;
    use Reviews;

    public const PROFILE = 'product-group';

    private bool $merchantListing = false;

    /**
     * Makes this recipe's own validate() check every variant as a merchant listing too. graph()->validate() does not.
     */
    public function merchantListing(bool $merchantListing = true): static
    {
        $this->merchantListing = $merchantListing;

        return $this;
    }

    /**
     * The id of the group, also known as the parent SKU.
     */
    public function productGroupID(string|int|Stringable|null $id): static
    {
        return $this->put('productGroupID', $id === null ? null : (string) $id);
    }

    /**
     * What tells the variants apart: "color", "size", "material", "pattern", "suggestedAge" or "suggestedGender".
     */
    public function variesBy(?string ...$properties): static
    {
        return $this->append('variesBy', ...array_map(Commerce::term(...), $properties));
    }

    /**
     * The variants, one or several. Each is a Product recipe, node, model or array, or only the URL of a variant
     * described on another page.
     *
     * @param object|array<array-key, mixed>|string|null ...$variants
     */
    public function variant(object|array|string|null ...$variants): static
    {
        foreach ($variants as $variant) {
            if (is_string($variant)) {
                $variant = Commerce::filled(Schema::product(), ['url' => $variant]);
            } elseif (is_array($variant)) {
                $variant = $variant === [] ? null : Product::from($variant);
            }

            $this->append('hasVariant', $variant === null ? null : $this->resolveEntity('variant', $variant, [
                HasProduct::class => Product::class,
            ], [ProductContract::class]));
        }

        return $this;
    }

    protected function profile(): string
    {
        return $this->merchantListing ? 'product-group-merchant-listing' : self::PROFILE;
    }

    protected static function contract(): string
    {
        return HasProductGroup::class;
    }

    protected function createNode(): Node
    {
        return Schema::productGroup();
    }
}
