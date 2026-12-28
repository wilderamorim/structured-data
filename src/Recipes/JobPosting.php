<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasJobPosting;
use ElePHPant\StructuredData\Contracts\HasLocalBusiness;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasRestaurant;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PlaceContract;
use InvalidArgumentException;
use Stringable;

/**
 * Job posting: https://developers.google.com/search/docs/appearance/structured-data/job-posting
 *
 * One job per page, never on a list of jobs. When the job is filled, remove the page or set validThrough() in the past.
 * For a fully remote job call remote() and applicantLocationRequirements() with at least one country; without a
 * country among them, Google needs a jobLocation(), and validate() reports it as missing.
 *
 * @extends Recipe<Schema\JobPosting>
 */
final class JobPosting extends Recipe
{
    use Breadcrumbs;

    public const PROFILE = 'job-posting';

    private const CREDENTIAL_CATEGORIES = [
        'high school', 'associate degree', 'bachelor degree', 'professional certificate', 'postgraduate degree',
    ];

    /**
     * The title of the job only, without company, place or salary.
     */
    public function title(string|Stringable|null $title): static
    {
        return $this->put('title', $title);
    }

    /**
     * The whole description of the job, in HTML.
     */
    public function description(string|Stringable|null $description): static
    {
        return $this->put('description', $description);
    }

    /**
     * The number of the job at the hiring organization.
     *
     * @param string|null $name the name of the organization
     */
    public function identifier(string|int|null $value = null, ?string $name = null): static
    {
        return $this->put('identifier', $value === null || $value === '' ? null : self::filled(Schema::propertyValue(), [
            'name' => $name,
            'value' => (string) $value,
        ]));
    }

    public function datePosted(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('datePosted', $date);
    }

    /**
     * When the job expires; leave it out for a job without an end.
     */
    public function validThrough(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('validThrough', $date);
    }

    /**
     * "FULL_TIME", "PART_TIME", "CONTRACTOR", "TEMPORARY", "INTERN", "VOLUNTEER", "PER_DIEM" or "OTHER".
     */
    public function employmentType(string|Stringable|null ...$types): static
    {
        return $this->append('employmentType', ...$types);
    }

    /**
     * The company offering the job; "confidential" when it is not disclosed.
     *
     * @param string|object|null $name the name, or a node, a reference, a recipe or a model
     * @param string|null $sameAs its website, only with a name
     * @param string|null $logo only with a name
     */
    public function hiringOrganization(string|object|null $name = null, ?string $sameAs = null, ?string $logo = null): static
    {
        $this->links('hiringOrganization');

        if (is_object($name)) {
            if ($sameAs !== null || $logo !== null) {
                throw new InvalidArgumentException('hiringOrganization() takes "sameAs" and "logo" only with a name.');
            }

            return $this->put('hiringOrganization', $this->resolveEntity('hiringOrganization', $name, [
                HasOrganization::class => Organization::class,
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
            ], [OrganizationContract::class]));
        }

        return $this->put('hiringOrganization', self::filled(Schema::organization(), [
            'name' => $name,
            'sameAs' => $sameAs,
            'logo' => $logo,
        ]));
    }

    /**
     * Where the employee reports to work; call it once per place.
     *
     * @param string|object|null $streetAddress the street, or a Place node, a reference, a local business or a model
     * @param string|null $addressCountry ISO 3166-1 alpha-2 code
     */
    #[Repeatable]
    public function jobLocation(
        string|object|null $streetAddress = null,
        ?string $addressLocality = null,
        ?string $addressRegion = null,
        ?string $postalCode = null,
        ?string $addressCountry = null,
    ): static {
        $this->links('jobLocation');

        if (is_object($streetAddress)) {
            if ($addressLocality !== null || $addressRegion !== null || $postalCode !== null || $addressCountry !== null) {
                throw new InvalidArgumentException('jobLocation() takes an object alone.');
            }

            return $this->append('jobLocation', $this->resolveEntity('jobLocation', $streetAddress, [
                HasLocalBusiness::class => LocalBusiness::class,
                HasRestaurant::class => Restaurant::class,
            ], [PlaceContract::class]));
        }

        return $this->append('jobLocation', self::filled(Schema::place(), [
            'address' => self::filled(Schema::postalAddress(), [
                'streetAddress' => $streetAddress,
                'addressLocality' => $addressLocality,
                'addressRegion' => $addressRegion,
                'postalCode' => $postalCode,
                'addressCountry' => $addressCountry,
            ]),
        ]));
    }

    /**
     * Marks a job that is done remotely all the time. false removes the mark.
     */
    public function remote(?bool $remote = true): static
    {
        return $this->put('jobLocationType', $remote === true ? 'TELECOMMUTE' : null);
    }

    /**
     * Where applicants of a remote job may live: names of countries, or nodes such as Schema::state().
     */
    public function applicantLocationRequirements(string|Node|null ...$places): static
    {
        foreach ($places as $place) {
            $this->append('applicantLocationRequirements', is_string($place)
                ? self::filled(Schema::country(), ['name' => $place])
                : $place);
        }

        return $this;
    }

    /**
     * The salary the employer pays: one value, or a range with min and max. Without an amount nothing is added.
     *
     * @param int|float|string|null $value
     * @param string|null $currency ISO 4217 code, such as "BRL"
     * @param string|null $unitText "HOUR", "DAY", "WEEK", "MONTH" or "YEAR"
     * @param int|float|string|null $minValue
     * @param int|float|string|null $maxValue
     */
    public function baseSalary(
        int|float|string|null $value = null,
        ?string $currency = null,
        ?string $unitText = null,
        int|float|string|null $minValue = null,
        int|float|string|null $maxValue = null,
    ): static {
        $amounts = array_filter([$value, $minValue, $maxValue], static fn(mixed $amount): bool => $amount !== null && $amount !== '');

        return $this->put('baseSalary', $amounts === [] ? null : self::filled(Schema::monetaryAmount(), [
            'currency' => $currency,
            'value' => self::filled(Schema::quantitativeValue(), [
                'value' => $value,
                'minValue' => $minValue,
                'maxValue' => $maxValue,
                'unitText' => $unitText,
            ]),
        ]));
    }

    /**
     * Whether applicants can apply on this page without further steps.
     */
    public function directApply(?bool $directApply): static
    {
        return $this->put('directApply', $directApply);
    }

    /**
     * "high school", "associate degree", "bachelor degree", "professional certificate", "postgraduate degree" or
     * "no requirements". Any other text is kept as text.
     */
    public function educationRequirements(string|Node|null ...$requirements): static
    {
        foreach ($requirements as $requirement) {
            $this->append('educationRequirements', in_array($requirement, self::CREDENTIAL_CATEGORIES, true)
                ? self::filled(Schema::educationalOccupationalCredential(), ['credentialCategory' => $requirement])
                : $requirement);
        }

        return $this;
    }

    /**
     * @param int|float|string|Node|null $months the months of experience needed, or "no requirements"
     */
    public function experienceRequirements(int|float|string|Node|null $months): static
    {
        return $this->put('experienceRequirements', is_numeric($months)
            ? Schema::occupationalExperienceRequirements()->set('monthsOfExperience', $months)
            : $months);
    }

    /**
     * Whether experience is accepted instead of the education asked for.
     */
    public function experienceInPlaceOfEducation(?bool $accepted): static
    {
        return $this->put('experienceInPlaceOfEducation', $accepted);
    }

    protected static function contract(): string
    {
        return HasJobPosting::class;
    }

    protected function createNode(): Node
    {
        return Schema::jobPosting();
    }
}
