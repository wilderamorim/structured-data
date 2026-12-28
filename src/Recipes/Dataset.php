<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use ElePHPant\StructuredData\Contracts\HasDataset;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Creators;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Publisher;
use ElePHPant\StructuredData\Recipes\Concerns\SameAs;
use ElePHPant\StructuredData\Reference;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;
use Stringable;

/**
 * Dataset: https://developers.google.com/search/docs/appearance/structured-data/dataset
 *
 * Google reads it in Dataset Search only. A description has 50 to 5000 characters.
 *
 * @extends Recipe<Schema\Dataset>
 */
final class Dataset extends Recipe
{
    use Breadcrumbs;
    use Creators;
    use Names;
    use Publisher;
    use SameAs;

    public const PROFILE = 'dataset';

    /**
     * A DOI, a compact identifier, a text or a PropertyValue node.
     */
    public function identifier(string|Node|Stringable|null ...$identifiers): static
    {
        return $this->append('identifier', ...$identifiers);
    }

    public function keywords(string|Stringable|null ...$keywords): static
    {
        return $this->append('keywords', ...$keywords);
    }

    /**
     * The address of the licence, or a CreativeWork node.
     */
    public function license(string|Node|Stringable|null $license): static
    {
        return $this->put('license', $license);
    }

    public function isAccessibleForFree(?bool $free = true): static
    {
        return $this->put('isAccessibleForFree', $free);
    }

    /**
     * A work to cite along with the dataset.
     */
    public function citation(string|Node|Stringable|null ...$citations): static
    {
        return $this->append('citation', ...$citations);
    }

    /**
     * Call it once per funder.
     *
     * @param string|object|null $name the name of an organization, or a node, a reference, a recipe or a model
     * @param string|null $url only with a name
     * @param string|null $sameAs only with a name, such as a ROR ID
     */
    #[Repeatable]
    public function funder(string|object|null $name = null, ?string $url = null, ?string $sameAs = null): static
    {
        $this->links('funder');

        if (is_object($name)) {
            if ($url !== null || $sameAs !== null) {
                throw new InvalidArgumentException('funder() takes "url" and "sameAs" only with a name.');
            }

            return $this->append('funder', $this->resolveEntity('funder', $name, [
                HasOrganization::class => Organization::class,
                HasPerson::class => Person::class,
            ], [OrganizationContract::class, PersonContract::class]));
        }

        return $this->append('funder', self::filled(Schema::organization(), [
            'name' => $name,
            'url' => $url,
            'sameAs' => $sameAs,
        ]));
    }

    public function variableMeasured(string|Node|Stringable|null ...$variables): static
    {
        return $this->append('variableMeasured', ...$variables);
    }

    public function measurementTechnique(string|Stringable|null ...$techniques): static
    {
        return $this->append('measurementTechnique', ...$techniques);
    }

    public function version(int|float|string|null $version): static
    {
        return $this->put('version', $version);
    }

    /**
     * The period the data is about, such as "2008", "1950-01-01/2013-12-18" or "2013-12-19/..".
     */
    public function temporalCoverage(string|Stringable|null $period): static
    {
        return $this->put('temporalCoverage', $period);
    }

    /**
     * A place name, or a Place node with coordinates or a shape.
     */
    public function spatialCoverage(string|Node|Stringable|null ...$places): static
    {
        return $this->append('spatialCoverage', ...$places);
    }

    /**
     * Parts of this dataset: URLs, or datasets with their own name and description.
     */
    public function hasPart(string|Node|Dataset|Reference|null ...$datasets): static
    {
        return $this->related('hasPart', $datasets);
    }

    /**
     * The larger datasets this one belongs to.
     */
    public function isPartOf(string|Node|Dataset|Reference|null ...$datasets): static
    {
        return $this->related('isPartOf', $datasets);
    }

    /**
     * @param string|Node|Stringable|null $catalog the name of the catalog, or a DataCatalog node
     */
    public function includedInDataCatalog(string|Node|Stringable|null $catalog): static
    {
        if (! $catalog instanceof Node) {
            $catalog = self::filled(Schema::dataCatalog(), ['name' => $catalog]);
        }

        return $this->put('includedInDataCatalog', $catalog);
    }

    /**
     * A way to download the data; call it once per file.
     *
     * @param string|null $encodingFormat such as "CSV"
     */
    #[Repeatable]
    public function distribution(?string $contentUrl = null, ?string $encodingFormat = null): static
    {
        return $this->append('distribution', self::filled(Schema::dataDownload(), [
            'encodingFormat' => $encodingFormat,
            'contentUrl' => $contentUrl,
        ]));
    }

    protected static function contract(): string
    {
        return HasDataset::class;
    }

    protected function createNode(): Node
    {
        return Schema::dataset();
    }

    /**
     * @param array<array-key, string|Node|Dataset|Reference|null> $datasets
     */
    private function related(string $property, array $datasets): static
    {
        // Kept inside this dataset: each part is described where it is mentioned.
        return $this->append($property, ...array_values(array_map(
            static fn(mixed $dataset): mixed => $dataset instanceof self ? $dataset->node() : $dataset,
            $datasets,
        )));
    }
}
