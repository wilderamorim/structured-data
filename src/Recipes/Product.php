<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasProduct;
use ElePHPant\StructuredData\Contracts\HasProductGroup;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Offers;
use ElePHPant\StructuredData\Recipes\Concerns\ProductDetails;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\ProductGroupContract;
use Stringable;

/**
 * Product, for a page about one product.
 *
 * It is checked as a product snippet (https://developers.google.com/search/docs/appearance/structured-data/product-snippet).
 * On a page where the product is bought, call merchantListing() to check the stricter rules of
 * https://developers.google.com/search/docs/appearance/structured-data/merchant-listing
 *
 * @extends Recipe<Schema\Product>
 */
final class Product extends Recipe
{
    use Breadcrumbs;
    use Images;
    use Names;
    use Offers;
    use ProductDetails;
    use Ratings;
    use Reviews;

    public const PROFILE = 'product-snippet';

    private bool $merchantListing = false;

    /**
     * Makes this recipe's own validate() apply the merchant listing rules. It does not travel with the data:
     * graph()->validate(), or a graph this product is added to, still judges it as a product snippet.
     */
    public function merchantListing(bool $merchantListing = true): static
    {
        $this->merchantListing = $merchantListing;

        return $this;
    }

    /**
     * Without spaces.
     */
    public function sku(string|int|Stringable|null $sku): static
    {
        return $this->put('sku', $sku === null ? null : (string) $sku);
    }

    public function mpn(string|Stringable|null $mpn): static
    {
        return $this->put('mpn', $mpn);
    }

    public function gtin(string|Stringable|null $gtin): static
    {
        return $this->put('gtin', $gtin);
    }

    public function gtin8(string|Stringable|null $gtin): static
    {
        return $this->put('gtin8', $gtin);
    }

    public function gtin12(string|Stringable|null $gtin): static
    {
        return $this->put('gtin12', $gtin);
    }

    public function gtin13(string|Stringable|null $gtin): static
    {
        return $this->put('gtin13', $gtin);
    }

    public function gtin14(string|Stringable|null $gtin): static
    {
        return $this->put('gtin14', $gtin);
    }

    /**
     * ISBN-13 of a book for sale; the node then also has the type Book.
     */
    public function isbn(string|Stringable|null $isbn): static
    {
        if ((string) $isbn !== '') {
            $this->node->addType('Book');
        }

        return $this->put('isbn', $isbn);
    }

    /**
     * @param string|Node|null $size text such as "XL", or a SizeSpecification node
     * @param string|null $group such as "WearableSizeGroupPlus"
     * @param string|null $system such as "WearableSizeSystemBR"
     */
    public function size(string|Node|null $size = null, ?string $group = null, ?string $system = null): static
    {
        if ($size instanceof Node || (($group === null || $group === '') && ($system === null || $system === ''))) {
            return $this->put('size', $size);
        }

        return $this->put('size', Commerce::filled(Schema::sizeSpecification(), [
            'name' => $size,
            'sizeGroup' => Commerce::term($group),
            'sizeSystem' => Commerce::term($system),
        ]));
    }

    /**
     * Several offers of the same product by different sellers. Not for variants: see ProductGroup.
     *
     * @param int|float|string|null $lowPrice
     * @param int|float|string|null $highPrice
     */
    public function aggregateOffer(
        int|float|string|null $lowPrice = null,
        int|float|string|null $highPrice = null,
        ?string $priceCurrency = null,
        int|float|string|null $offerCount = null,
    ): static {
        return $this->put('offers', Commerce::filled(Schema::aggregateOffer(), [
            'lowPrice' => $lowPrice,
            'highPrice' => $highPrice,
            'priceCurrency' => $priceCurrency,
            'offerCount' => $offerCount,
        ]));
    }

    /**
     * The id of the group of variants the product belongs to.
     */
    public function inProductGroupWithID(string|int|Stringable|null $id): static
    {
        return $this->put('inProductGroupWithID', $id === null ? null : (string) $id);
    }

    /**
     * @param string|object|null $group the id of the group's node, or a reference, a node, a recipe or a model
     */
    public function isVariantOf(string|object|null $group): static
    {
        $this->links('isVariantOf');

        if (is_string($group)) {
            $group = $group === '' ? null : new Reference($group);
        } elseif ($group !== null) {
            $group = $this->resolveEntity('isVariantOf', $group, [
                HasProductGroup::class => ProductGroup::class,
            ], [ProductGroupContract::class]);
        }

        return $this->put('isVariantOf', $group);
    }

    /**
     * Call it once per certification, such as an EU energy label.
     *
     * @param int|float|string|null $ratingValue a class, such as "A+"
     */
    #[Repeatable]
    public function certification(
        ?string $name = null,
        ?string $issuedBy = null,
        ?string $identification = null,
        int|float|string|null $ratingValue = null,
        int|float|string|null $bestRating = null,
        int|float|string|null $worstRating = null,
    ): static {
        return $this->append('hasCertification', Commerce::filled(Schema::certification(), [
            'issuedBy' => Commerce::filled(Schema::organization(), ['name' => $issuedBy]),
            'name' => $name,
            'certificationIdentification' => $identification,
            'certificationRating' => Commerce::rating($ratingValue, $bestRating, $worstRating),
        ]));
    }

    /**
     * @param string|null $url of a .gltf or .glb file
     */
    public function model3d(?string $url): static
    {
        return $this->put('subjectOf', $url === null || $url === '' ? null : Schema::threeDModel()
            ->set('encoding', Schema::mediaObject()->set('contentUrl', $url)));
    }

    protected function profile(): string
    {
        return $this->merchantListing ? 'merchant-listing' : self::PROFILE;
    }

    protected static function contract(): string
    {
        return HasProduct::class;
    }

    protected function createNode(): Node
    {
        return Schema::product();
    }
}
