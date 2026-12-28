<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use DateTimeImmutable;
use ElePHPant\StructuredData\Recipes\Event;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class EventTest extends RecipeTestCase
{
    private static function kira(): Event
    {
        return StructuredData::event()
            ->name('The Adventures of Kira and Morrison')
            ->startDate('2025-07-21T19:00-05:00')
            ->endDate('2025-07-21T23:00-05:00')
            ->eventStatus('EventScheduled')
            ->location('Snickerpark Stadium', '100 West Snickerpark Dr', 'Snickertown', 'PA', '19019', 'US')
            ->image(
                'https://example.com/photos/1x1/photo.jpg',
                'https://example.com/photos/4x3/photo.jpg',
                'https://example.com/photos/16x9/photo.jpg',
            )
            ->description('The Adventures of Kira and Morrison is coming to Snickertown in a can\'t miss performance.')
            ->offer(30, 'USD', 'InStock', 'https://www.example.com/event_offer/12345_202403180430', validFrom: '2024-05-21T12:00')
            ->performer('Kira and Morrison', 'PerformingGroup')
            ->organizer('Kira and Morrison Music', 'https://kiraandmorrisonmusic.com');
    }

    /** The standard example of the event page; the keys of the offer are in the order offer() writes them. */
    public function testRendersGoogleExample(): void
    {
        $event = self::kira();

        self::assertRenders(<<<'JSON'
            {"@context": "https://schema.org", "@type": "Event", "name": "The Adventures of Kira and Morrison",
             "startDate": "2025-07-21T19:00-05:00", "endDate": "2025-07-21T23:00-05:00",
             "eventStatus": "https://schema.org/EventScheduled",
             "location": {"@type": "Place", "name": "Snickerpark Stadium", "address": {"@type": "PostalAddress",
               "streetAddress": "100 West Snickerpark Dr", "addressLocality": "Snickertown", "addressRegion": "PA",
               "postalCode": "19019", "addressCountry": "US"}},
             "image": ["https://example.com/photos/1x1/photo.jpg", "https://example.com/photos/4x3/photo.jpg",
                       "https://example.com/photos/16x9/photo.jpg"],
             "description": "The Adventures of Kira and Morrison is coming to Snickertown in a can't miss performance.",
             "offers": {"@type": "Offer", "url": "https://www.example.com/event_offer/12345_202403180430",
               "availability": "https://schema.org/InStock", "price": 30, "priceCurrency": "USD",
               "validFrom": "2024-05-21T12:00"},
             "performer": {"@type": "PerformingGroup", "name": "Kira and Morrison"},
             "organizer": {"@type": "Organization", "name": "Kira and Morrison Music", "url": "https://kiraandmorrisonmusic.com"}}
            JSON, $event);
        self::assertSame([], self::errors($event->validate()));
        self::assertSame([], self::warnings($event->validate()));
    }

    public function testRescheduledEvent(): void
    {
        $event = self::kira()->eventStatus('EventRescheduled')->previousStartDate('2025-03-21T19:00-05:00', null);

        self::assertSame('https://schema.org/EventRescheduled', self::at($event, 'eventStatus'));
        self::assertSame('2025-03-21T19:00-05:00', self::at($event, 'previousStartDate'));
        self::assertSame([], self::errors($event->validate()));
    }

    public function testAPreviousDateNeedsTheRescheduledStatus(): void
    {
        self::assertSame(
            ['invalid_format eventStatus'],
            self::errors(self::kira()->previousStartDate('2025-03-21')->validate()),
        );
        self::assertSame(
            ['missing_required eventStatus'],
            self::errors(self::kira()->eventStatus(null)->previousStartDate('2025-03-21')->validate()),
        );
    }

    public function testReportsMissingValues(): void
    {
        self::assertSame(
            ['missing_required location', 'missing_required location.address', 'missing_required name', 'missing_required startDate'],
            self::errors(StructuredData::event()->name('')->location('', null)->startDate(null)->organizer(null)->performer('')->validate()),
        );
        self::assertSame(
            ['missing_required location.address'],
            self::errors(StructuredData::event()->name('A')->startDate('2026-12-28')->location('Praça 28 de Setembro')->validate()),
        );
    }

    /** "If the ticket is not yet on sale to the general public, you can omit availability and specify validFrom." */
    public function testTicketsNotYetOnSale(): void
    {
        $ticket = static fn(?string $validFrom): Event => StructuredData::event()
            ->offer(30, 'USD', url: 'https://site.com/t', validFrom: $validFrom);
        $warning = 'missing_recommended offers.availability|offers.validFrom';

        self::assertNotContains($warning, self::warnings($ticket('2026-01-01')->validate()));
        self::assertContains($warning, self::warnings($ticket(null)->validate()));
    }

    public function testRejectsWrongValues(): void
    {
        $event = StructuredData::event()
            ->name('A')
            ->startDate('28/12/2026')
            ->endDate(new DateTimeImmutable('2026-12-28 22:00 -03:00'))
            ->eventStatus('EventMoved')
            ->location(Schema::virtualLocation()->set('url', 'https://site.com/live'))
            ->offer('R$ 30', 'BRL', 'OutOfStock');

        self::assertSame(
            [
                'missing_required location.address',
                'invalid_format eventStatus',
                'invalid_date startDate',
                'invalid_format offers.availability',
                'invalid_value offers.price',
            ],
            self::errors($event->validate()),
        );
    }

    public function testTypeAndPlaceFromARecipe(): void
    {
        $venue = StructuredData::localBusiness()->type('EventVenue')->name('Cine Brasil')->address('Rua A, 1', 'Ubá', 'MG', addressCountry: 'BR')->url('https://site.com/');
        $event = StructuredData::event(['type' => 'MusicEvent', 'name' => 'Show', 'startDate' => '2027-01-10', 'location' => $venue, 'performer' => ['Ana', 'Bia']]);

        self::assertSame('MusicEvent', self::at($event, '@graph.0.@type'));
        self::assertSame('https://site.com/#local-business', self::at($event, '@graph.0.location.@id'));
        self::assertSame('Person', self::at($event, '@graph.0.performer.1.@type'));
        self::assertSame([], self::errors($event->validate()));
    }

    public function testLocationFromAnArray(): void
    {
        $event = StructuredData::event(['location' => ['name' => 'Ginásio', 'addressLocality' => 'Ubá', 'addressCountry' => 'BR']]);

        self::assertSame('Ubá', self::at($event, 'location.address.addressLocality'));
    }

    public function testLocationTakesANodeAlone(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::event()->location(Schema::place(), 'Rua A');
    }

    public function testPerformerNodeTakesNoType(): void
    {
        $this->expectException(InvalidArgumentException::class);

        StructuredData::event()->performer(Schema::person(), 'PerformingGroup');
    }
}
