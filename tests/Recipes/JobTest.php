<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use DateTimeImmutable;
use ElePHPant\StructuredData\Recipes\JobPosting;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class JobTest extends RecipeTestCase
{
    private const DESCRIPTION = '<p>Google aspires to be an organization that reflects the globally diverse audience that our products and technology serve. We believe that in addition to hiring the best talent, a diversity of perspectives, ideas and cultures leads to the creation of better products and services.</p>';

    private static function posting(): JobPosting
    {
        return StructuredData::jobPosting()
            ->title('Software Engineer')
            ->description(self::DESCRIPTION)
            ->identifier('1234567', 'Google')
            ->datePosted('2024-01-18')
            ->validThrough('2024-03-18T00:00');
    }

    private static function google(JobPosting $posting): JobPosting
    {
        return $posting->hiringOrganization('Google', 'https://www.google.com', 'https://www.example.com/images/logo.png');
    }

    /** The standard example of the job posting page. */
    public function testRendersGoogleExample(): void
    {
        $job = self::google(self::posting()->employmentType('CONTRACTOR'))
            ->jobLocation('1600 Amphitheatre Pkwy', 'Mountain View', 'CA', '94043', 'US')
            ->baseSalary(40.00, 'USD', 'HOUR');

        self::assertRenders(sprintf(<<<'JSON'
            {"@context": "https://schema.org", "@type": "JobPosting", "title": "Software Engineer",
             "description": %s,
             "identifier": {"@type": "PropertyValue", "name": "Google", "value": "1234567"},
             "datePosted": "2024-01-18", "validThrough": "2024-03-18T00:00", "employmentType": "CONTRACTOR",
             "hiringOrganization": {"@type": "Organization", "name": "Google", "sameAs": "https://www.google.com",
               "logo": "https://www.example.com/images/logo.png"},
             "jobLocation": {"@type": "Place", "address": {"@type": "PostalAddress",
               "streetAddress": "1600 Amphitheatre Pkwy", "addressLocality": "Mountain View", "addressRegion": "CA",
               "postalCode": "94043", "addressCountry": "US"}},
             "baseSalary": {"@type": "MonetaryAmount", "currency": "USD",
               "value": {"@type": "QuantitativeValue", "value": 40.0, "unitText": "HOUR"}}}
            JSON, json_encode(self::DESCRIPTION)), $job);
        self::assertSame([], self::errors($job->validate()));
    }

    /** The work from home example: no job location, only where applicants may live. */
    public function testRendersGoogleRemoteExample(): void
    {
        $job = self::google(self::posting()->applicantLocationRequirements('USA')->remote()->employmentType('FULL_TIME'))
            ->baseSalary(40.00, 'USD', 'HOUR');

        self::assertRenders(sprintf(<<<'JSON'
            {"@context": "https://schema.org", "@type": "JobPosting", "title": "Software Engineer",
             "description": %s,
             "identifier": {"@type": "PropertyValue", "name": "Google", "value": "1234567"},
             "datePosted": "2024-01-18", "validThrough": "2024-03-18T00:00",
             "applicantLocationRequirements": {"@type": "Country", "name": "USA"},
             "jobLocationType": "TELECOMMUTE", "employmentType": "FULL_TIME",
             "hiringOrganization": {"@type": "Organization", "name": "Google", "sameAs": "https://www.google.com",
               "logo": "https://www.example.com/images/logo.png"},
             "baseSalary": {"@type": "MonetaryAmount", "currency": "USD",
               "value": {"@type": "QuantitativeValue", "value": 40.0, "unitText": "HOUR"}}}
            JSON, json_encode(self::DESCRIPTION)), $job);
        self::assertSame([], self::errors($job->validate()));
    }

    public function testOtherEducationStaysText(): void
    {
        $job = self::google(self::posting())->jobLocation(addressCountry: 'BR')->educationRequirements('Superior completo');

        self::assertSame('Superior completo', self::at($job, 'educationRequirements'));
        self::assertSame([], self::errors($job->validate()));
    }

    /** "At least one country is required": states alone only refine a country or a job location. */
    public function testARemoteJobNeedsACountry(): void
    {
        $state = Schema::state()->set('name', 'Minas Gerais, BR');
        $remote = static fn(): JobPosting => self::google(self::posting())->remote();

        self::assertSame(
            ['missing_required jobLocation'],
            self::errors($remote()->applicantLocationRequirements($state)->validate()),
        );
        self::assertSame([], self::errors($remote()->applicantLocationRequirements('BR', $state)->validate()));
        self::assertSame([], self::errors($remote()->applicantLocationRequirements($state)->jobLocation(addressCountry: 'BR')->validate()));
    }

    public function testEducationAndExperience(): void
    {
        $job = self::google(self::posting())
            ->remote()
            ->applicantLocationRequirements('BR', Schema::state()->set('name', 'Minas Gerais, BR'))
            ->educationRequirements('bachelor degree')
            ->experienceRequirements(36)
            ->experienceInPlaceOfEducation(true)
            ->directApply(false);

        self::assertSame('bachelor degree', self::at($job, 'educationRequirements.credentialCategory'));
        self::assertSame(36, self::at($job, 'experienceRequirements.monthsOfExperience'));
        self::assertSame('State', self::at($job, 'applicantLocationRequirements.1.@type'));
        self::assertFalse(self::at($job, 'directApply'));
        self::assertSame([], self::errors($job->validate()));

        $none = self::google(self::posting())->remote()->applicantLocationRequirements('BR')
            ->educationRequirements('no requirements')->experienceRequirements('no requirements');

        self::assertSame('no requirements', self::at($none, 'educationRequirements'));
        self::assertSame('no requirements', self::at($none, 'experienceRequirements'));
        self::assertSame([], self::errors($none->validate()));
    }

    public function testReportsMissingValues(): void
    {
        self::assertSame(
            ['missing_required datePosted', 'missing_required description', 'missing_required hiringOrganization', 'missing_required title', 'missing_required jobLocation'],
            self::errors(StructuredData::jobPosting()->title('')->hiringOrganization(null)->baseSalary(null, 'BRL', 'MONTH')->identifier('', 'A')->remote(false)->validate()),
        );
        // A remote job still needs a country, from the applicants' requirements or from a job location.
        self::assertSame(
            ['missing_required jobLocation'],
            self::errors(self::google(self::posting())->remote()->validate()),
        );
        self::assertSame(
            ['missing_required jobLocation'],
            self::errors(self::google(self::posting())->applicantLocationRequirements('BR')->validate()),
        );
        self::assertSame(
            ['missing_required jobLocation.address.addressCountry'],
            self::errors(self::google(self::posting())->jobLocation(addressLocality: 'Ubá', addressRegion: 'MG')->validate()),
        );
        self::assertSame(
            ['missing_required experienceRequirements', 'missing_required educationRequirements'],
            self::errors(self::google(self::posting())->jobLocation(addressCountry: 'BR')->experienceInPlaceOfEducation(true)->validate()),
        );
    }

    public function testASalaryWithoutAnAmountIsLeftOut(): void
    {
        $job = StructuredData::jobPosting()->baseSalary(null, 'BRL', 'MONTH', '', null);

        self::assertNull(self::at($job, 'baseSalary'));
        self::assertContains('missing_recommended baseSalary', self::warnings($job->validate()));
    }

    public function testSalaryRange(): void
    {
        $job = StructuredData::jobPosting(['baseSalary' => ['currency' => 'BRL', 'unitText' => 'MONTH', 'minValue' => 3000, 'maxValue' => 4500]]);

        self::assertSame(3000, self::at($job, 'baseSalary.value.minValue'));
        self::assertSame(4500, self::at($job, 'baseSalary.value.maxValue'));
    }

    public function testRejectsWrongValues(): void
    {
        $job = self::google(self::posting())
            ->datePosted('18/01/2024')
            ->validThrough(new DateTimeImmutable('2026-12-31'))
            ->employmentType('FULL_TIME', 'CLT')
            ->jobLocation(addressCountry: 'BR')
            ->baseSalary('R$ 3.000', 'BRL', 'month')
            ->educationRequirements(Schema::educationalOccupationalCredential()->set('credentialCategory', 'Superior'))
            ->with(static fn($node) => $node->set('jobLocationType', 'REMOTE'))
            ->applicantLocationRequirements('BR');

        self::assertSame(
            [
                'invalid_format employmentType[1]',
                'invalid_format jobLocationType',
                'invalid_date datePosted',
                'invalid_format baseSalary.value.unitText',
                'invalid_value baseSalary.value.value',
                'invalid_format educationRequirements.credentialCategory',
            ],
            self::errors($job->validate()),
        );
    }

    public function testFromArrays(): void
    {
        $job = StructuredData::jobPosting([
            'title' => 'Atendente',
            'remote' => false,
            'employmentType' => ['FULL_TIME', 'PART_TIME'],
            'jobLocation' => [['addressLocality' => 'Ubá', 'addressCountry' => 'BR'], ['addressLocality' => 'Viçosa', 'addressCountry' => 'BR']],
            'hiringOrganization' => ['name' => 'Padaria'],
            'applicantLocationRequirements' => null,
        ]);

        self::assertNull(self::at($job, 'jobLocationType'));
        self::assertSame('Viçosa', self::at($job, 'jobLocation.1.address.addressLocality'));
        self::assertSame('PART_TIME', self::at($job, 'employmentType.1'));
    }

    public function testHiringOrganizationTakesUrlsOnlyWithAName(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::jobPosting()->hiringOrganization(Schema::organization(), 'https://site.com/');
    }

    /** The example of the employer rating page. */
    public function testRendersGoogleEmployerRatingExample(): void
    {
        $rating = StructuredData::employerRating()
            ->itemReviewed('World\'s Best Coffee Shop', 'https://example.com')
            ->ratingValue(91)
            ->bestRating(100)
            ->worstRating(1)
            ->ratingCount('10561');

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "EmployerAggregateRating",
             "itemReviewed": {"@type": "Organization", "name": "World's Best Coffee Shop", "sameAs": "https://example.com"},
             "ratingValue": 91, "bestRating": 100, "worstRating": 1, "ratingCount": "10561"}
            JSON, $rating);
        self::assertSame([], self::errors($rating->validate()));
        self::assertSame([], self::warnings($rating->validate()));
    }

    public function testReportsAnIncompleteEmployerRating(): void
    {
        self::assertSame(
            ['missing_required itemReviewed', 'missing_required ratingValue', 'missing_one_of ratingCount|reviewCount'],
            self::errors(StructuredData::employerRating()->itemReviewed('')->ratingValue(null)->validate()),
        );
        self::assertSame(
            ['invalid_value reviewCount', 'missing_required itemReviewed.name'],
            self::errors(StructuredData::employerRating()->itemReviewed(Schema::organization()->set('url', 'https://site.com/'))->ratingValue('60%')->reviewCount('many')->validate()),
        );
    }
}
