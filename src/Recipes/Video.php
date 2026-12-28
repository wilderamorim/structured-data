<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateInterval;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasOrganization;
use ElePHPant\StructuredData\Contracts\HasPerson;
use ElePHPant\StructuredData\Contracts\HasVideo;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\InteractionStatistics;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Schema\Contracts\OrganizationContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use InvalidArgumentException;
use Stringable;

/**
 * Video: https://developers.google.com/search/docs/appearance/structured-data/video
 *
 * liveBroadcast() is for the LIVE badge; clip() marks key moments you choose, seekToAction() lets Google find them.
 * Clips of a video need different start times, and key moments need a video of at least 30 seconds.
 *
 * @extends Recipe<Schema\VideoObject>
 */
final class Video extends Recipe
{
    use Breadcrumbs;
    use InteractionStatistics;
    use Names;

    public const PROFILE = 'video';

    /**
     * Image URLs, one per aspect ratio.
     */
    public function thumbnailUrl(string|Stringable|null ...$urls): static
    {
        return $this->append('thumbnailUrl', ...$urls);
    }

    public function uploadDate(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('uploadDate', $date);
    }

    /**
     * When the video stops being available.
     */
    public function expires(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('expires', $date);
    }

    /**
     * @param DateInterval|int|float|string|null $duration seconds as a number, or ISO 8601 such as "PT1M54S"
     */
    public function duration(DateInterval|int|float|string|null $duration): static
    {
        return $this->put('duration', Duration::fromSeconds($duration));
    }

    /**
     * The video file itself; preferred over embedUrl().
     */
    public function contentUrl(string|Stringable|null $url): static
    {
        return $this->put('contentUrl', $url);
    }

    /**
     * The player for this video.
     */
    public function embedUrl(string|Stringable|null $url): static
    {
        return $this->put('embedUrl', $url);
    }

    /**
     * Call it once per creator.
     *
     * @param string|object|null $name the name of a person, or a node, a reference, a recipe or an object with
     *                                 HasPerson or HasOrganization
     * @param string|null $url the page of the person, only with a name
     */
    #[Repeatable]
    public function creator(string|object|null $name = null, ?string $url = null): static
    {
        $this->links('creator');

        if (is_object($name)) {
            if ($url !== null) {
                throw new InvalidArgumentException('creator() takes "url" only with a name.');
            }

            return $this->append('creator', $this->resolveEntity('creator', $name, [
                HasPerson::class => Person::class,
                HasOrganization::class => Organization::class,
            ], [OrganizationContract::class, PersonContract::class]));
        }

        return $this->append('creator', self::filled(Schema::person(), ['name' => $name, 'url' => $url]));
    }

    /**
     * Countries where the video can be watched, as ISO 3166-1 codes.
     */
    public function regionsAllowed(string|Stringable|null ...$countries): static
    {
        return $this->append('regionsAllowed', ...$countries);
    }

    /**
     * Countries where the video cannot be watched; use this or regionsAllowed().
     */
    public function ineligibleRegion(string|Stringable|null ...$countries): static
    {
        return $this->append('ineligibleRegion', ...$countries);
    }

    /**
     * A livestream, past or future; call it once per broadcast. Without an end date the badge is not shown.
     */
    #[Repeatable]
    public function liveBroadcast(
        DateTimeInterface|Stringable|string|null $startDate = null,
        DateTimeInterface|Stringable|string|null $endDate = null,
        ?string $name = null,
    ): static {
        if (((string) ($startDate instanceof DateTimeInterface ? 'x' : $startDate)) === ''
            && ((string) ($endDate instanceof DateTimeInterface ? 'x' : $endDate)) === ''
        ) {
            return $this;
        }

        return $this->append('publication', Schema::broadcastEvent()
            ->set('name', $name)
            ->set('isLiveBroadcast', true)
            ->set('startDate', $startDate)
            ->set('endDate', $endDate));
    }

    /**
     * A key moment; call it once per clip.
     *
     * @param int|float|string|null $startOffset seconds from the beginning of the video
     * @param string|null $url the address that opens the video at that time
     * @param int|float|string|null $endOffset seconds from the beginning
     */
    #[Repeatable]
    public function clip(
        ?string $name = null,
        int|float|string|null $startOffset = null,
        ?string $url = null,
        int|float|string|null $endOffset = null,
    ): static {
        return $this->append('hasPart', self::filled(Schema::clip(), [
            'name' => $name,
            'startOffset' => $startOffset,
            'endOffset' => $endOffset,
            'url' => $url,
        ]));
    }

    /**
     * @param string|null $target the URL of the page with "{seek_to_second_number}" where the seconds go
     */
    public function seekToAction(?string $target): static
    {
        // The second property is the fixed annotation the page asks for.
        return $this->put('potentialAction', $target === null || $target === '' ? null : Schema::seekToAction()
            ->set('target', $target)
            ->set('startOffset-input', 'required name=seek_to_second_number'));
    }

    protected static function contract(): string
    {
        return HasVideo::class;
    }

    protected function createNode(): Node
    {
        return Schema::videoObject();
    }
}
