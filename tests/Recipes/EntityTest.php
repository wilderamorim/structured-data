<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\StructuredData;

final class EntityTest extends RecipeTestCase
{
    public function testOrganizationGoogleExample(): void
    {
        $organization = StructuredData::organization()
            ->url('https://www.example.com')
            ->sameAs('https://example.net/profile/example1234', 'https://example.org/example1234')
            ->logo('https://www.example.com/images/logo.png')
            ->name('Example Corporation')
            ->description('The example corporation is well-known for producing high-quality widgets')
            ->email('contact@example.com')
            ->telephone('+47-99-999-9999')
            ->address(
                streetAddress: 'Rue Improbable 99',
                addressLocality: 'Paris',
                addressCountry: 'FR',
                addressRegion: 'Ile-de-France',
                postalCode: '75001',
            )
            ->vatId('FR12345678901')
            ->iso6523Code('0199:724500PMK2A2M1SQQ228');

        // Google's example, plus the @id that url() gives.
        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "Organization",
              "@id": "https://www.example.com#organization",
              "url": "https://www.example.com",
              "sameAs": ["https://example.net/profile/example1234", "https://example.org/example1234"],
              "logo": "https://www.example.com/images/logo.png",
              "name": "Example Corporation",
              "description": "The example corporation is well-known for producing high-quality widgets",
              "email": "contact@example.com",
              "telephone": "+47-99-999-9999",
              "address": {
                "@type": "PostalAddress",
                "streetAddress": "Rue Improbable 99",
                "addressLocality": "Paris",
                "addressRegion": "Ile-de-France",
                "postalCode": "75001",
                "addressCountry": "FR"
              },
              "vatID": "FR12345678901",
              "iso6523Code": "0199:724500PMK2A2M1SQQ228"
            }
            JSON, $organization);

        $report = $organization->validate();

        self::assertTrue($report->passes());
        self::assertContains('missing_recommended contactPoint', self::warnings($report));
        self::assertNotContains('missing_recommended name', self::warnings($report));
        self::assertNotContains('missing_recommended iso6523Code|duns|leiCode', self::warnings($report));
    }

    public function testOrganizationHasNoRequiredPropertyButReportsBadValues(): void
    {
        $report = StructuredData::organization()->url('/about')->logo('logo.png')->foundingDate('28/12/2026')->validate();

        self::assertSame(['invalid_url url', 'invalid_url logo', 'invalid_date foundingDate'], self::errors($report));
        self::assertContains('missing_recommended name', self::warnings($report));
    }

    public function testOrganizationContactsAndSize(): void
    {
        $organization = StructuredData::organization()
            ->alternateName('Ex', 'EC')
            ->legalName('Example SA')
            ->contactPoint(telephone: '+47-99-999-9900', email: 'support@example.com', contactType: 'Customer Service')
            ->numberOfEmployees(minValue: 100, maxValue: 999)
            ->taxId('1')
            ->duns('2')
            ->leiCode('3')
            ->naics('4')
            ->globalLocationNumber('5')
            ->image('https://example.com/a.png');

        self::assertStringContainsString(
            '"contactPoint":{"@type":"ContactPoint","telephone":"+47-99-999-9900","email":"support@example.com",'
            . '"contactType":"Customer Service"},"numberOfEmployees":{"@type":"QuantitativeValue","minValue":100,"maxValue":999}',
            $organization->toJson(),
        );
        self::assertNotContains('unknown_property', array_column($organization->validate()->warnings(), 'code'));
    }

    public function testEmptyPartsCreateNoNode(): void
    {
        $organization = StructuredData::organization()
            ->address(streetAddress: '', addressCountry: null)
            ->contactPoint()
            ->numberOfEmployees();

        self::assertSame('{"@context":"https://schema.org","@type":"Organization"}', $organization->toJson());
        self::assertStringContainsString(
            '"value":0',
            StructuredData::organization()->numberOfEmployees(0)->toJson(),
        );
    }

    public function testPerson(): void
    {
        $person = StructuredData::person()
            ->name('Ann')
            ->jobTitle('Editor')
            ->email('ann@example.com')
            ->url('https://example.com/ann')
            ->worksFor('Acme', 'https://example.com/')
            ->interactionStatistic('FollowAction', 0);

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "Person",
              "@id": "https://example.com/ann#person",
              "name": "Ann",
              "jobTitle": "Editor",
              "email": "ann@example.com",
              "url": "https://example.com/ann",
              "worksFor": {"@type": "Organization", "name": "Acme", "url": "https://example.com/"},
              "interactionStatistic": {
                "@type": "InteractionCounter",
                "interactionType": "https://schema.org/FollowAction",
                "userInteractionCount": 0
              }
            }
            JSON, $person);
        self::assertSame([], $person->validate()->issues());
    }

    public function testEmptyStringsInNumbersAreLeftOut(): void
    {
        self::assertSame(
            '{"@context":"https://schema.org","@type":"Organization"}',
            StructuredData::organization(['numberOfEmployees' => ['value' => '', 'minValue' => '', 'maxValue' => '']])->toJson(),
        );
        self::assertSame(
            '{"@context":"https://schema.org","@type":"Organization"}',
            StructuredData::organization()->numberOfEmployees('')->toJson(),
        );
        self::assertSame(
            '{"@context":"https://schema.org","@type":"BlogPosting"}',
            StructuredData::blogPost(['wordCount' => ''])->wordCount('')->toJson(),
        );
    }
}
