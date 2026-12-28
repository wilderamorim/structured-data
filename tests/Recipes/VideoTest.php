<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use DateInterval;
use ElePHPant\StructuredData\Contracts\HasVideo;
use ElePHPant\StructuredData\StructuredData;
use InvalidArgumentException;

final class VideoTest extends RecipeTestCase
{
    public function testGoogleVideoExample(): void
    {
        $video = StructuredData::video()
            ->name('Introducing the self-driving bicycle in the Netherlands')
            ->description('This spring, Google is introducing the self-driving bicycle.')
            ->thumbnailUrl(
                'https://example.com/photos/1x1/photo.jpg',
                'https://example.com/photos/4x3/photo.jpg',
            )
            ->uploadDate('2024-03-31T08:00:00+08:00')
            ->duration('PT1M54S')
            ->contentUrl('https://www.example.com/video/123/file.mp4')
            ->embedUrl('https://www.example.com/embed/123')
            ->interactionStatistic('WatchAction', 5647018)
            ->creator(StructuredData::organization()->name('Google Netherlands')->node()->set('url', 'https://www.example.com'))
            ->regionsAllowed('US', 'NL');

        self::assertRenders(<<<'JSON'
            {
              "@context": "https://schema.org",
              "@type": "VideoObject",
              "name": "Introducing the self-driving bicycle in the Netherlands",
              "description": "This spring, Google is introducing the self-driving bicycle.",
              "thumbnailUrl": ["https://example.com/photos/1x1/photo.jpg", "https://example.com/photos/4x3/photo.jpg"],
              "uploadDate": "2024-03-31T08:00:00+08:00",
              "duration": "PT1M54S",
              "contentUrl": "https://www.example.com/video/123/file.mp4",
              "embedUrl": "https://www.example.com/embed/123",
              "interactionStatistic": {
                "@type": "InteractionCounter",
                "interactionType": "https://schema.org/WatchAction",
                "userInteractionCount": 5647018
              },
              "creator": {"@type": "Organization", "name": "Google Netherlands", "url": "https://www.example.com"},
              "regionsAllowed": ["US", "NL"]
            }
            JSON, $video);

        self::assertSame([], self::errors($video->validate()));
        self::assertSame([], self::warnings($video->validate()));
    }

    public function testLiveClipsAndSeek(): void
    {
        $video = StructuredData::video()
            ->liveBroadcast('2024-10-27T14:00:00+00:00', '2024-10-27T14:37:14+00:00')
            ->liveBroadcast('2024-10-27T18:00:00+00:00', '2024-10-27T18:37:14+00:00')
            ->clip('Cat jumps', 30, 'https://www.example.com/example?t=30', 45)
            ->clip('Cat misses the fence', '111', 'https://www.example.com/example?t=111')
            ->seekToAction('https://video.example.com/watch/videoID?t={seek_to_second_number}');

        self::assertTrue(self::at($video, 'publication.1.isLiveBroadcast'));
        self::assertSame('111', self::at($video, 'hasPart.1.startOffset'));
        self::assertSame('required name=seek_to_second_number', self::at($video, 'potentialAction.startOffset-input'));
        self::assertSame(
            ['missing_required name', 'missing_required thumbnailUrl', 'missing_required uploadDate'],
            self::errors($video->validate()),
        );
    }

    public function testDurationIsSecondsWhenNumeric(): void
    {
        self::assertSame('PT1M54S', self::at(StructuredData::video()->duration(114), 'duration'));
        self::assertSame('PT1H0M5S', self::at(StructuredData::video()->duration('3605'), 'duration'));
        self::assertSame('PT2M', self::at(StructuredData::video()->duration(new DateInterval('PT2M')), 'duration'));
        self::assertNull(self::at(StructuredData::video()->name('A')->duration(''), 'duration'));
        self::assertNull(self::at(StructuredData::video()->name('A')->duration(null), 'duration'));
    }

    public function testABroadcastWithOnlyANameIsKeptAndReported(): void
    {
        $video = StructuredData::video()->liveBroadcast(name: 'First');

        self::assertSame('First', self::at($video, 'publication.name'));
        self::assertContains('missing_required publication.startDate', self::errors($video->validate()));
        self::assertNull(self::at(StructuredData::video()->name('A')->liveBroadcast('', null), 'publication'));
    }

    public function testReportsBadValues(): void
    {
        $video = StructuredData::video()
            ->name('A')
            ->thumbnailUrl('/thumb.jpg')
            ->uploadDate('28/12/2026')
            ->duration('2 minutes')
            ->clip('Part', 'soon', null)
            ->seekToAction('https://example.com/watch?t=30');

        self::assertEqualsCanonicalizing([
            'invalid_url thumbnailUrl',
            'invalid_date uploadDate',
            'invalid_format duration',
            'missing_required hasPart.url',
            'invalid_value hasPart.startOffset',
            'invalid_format potentialAction.target',
        ], array_values(array_intersect(self::errors($video->validate()), [
            'invalid_url thumbnailUrl', 'invalid_date uploadDate', 'invalid_format duration',
            'missing_required hasPart.url', 'invalid_value hasPart.startOffset', 'invalid_format potentialAction.target',
        ])));
    }

    public function testFromArrayAndModel(): void
    {
        $model = new class implements HasVideo {
            public function toVideo(): array
            {
                return ['name' => 'A', 'clip' => [['name' => 'One', 'startOffset' => 0, 'url' => 'https://e.com/v?t=0']]];
            }
        };

        self::assertSame(0, self::at(StructuredData::video($model), 'hasPart.startOffset'));

        $this->expectException(InvalidArgumentException::class);
        StructuredData::video(['creator' => ['name' => StructuredData::person(), 'url' => 'https://e.com']]);
    }
}
