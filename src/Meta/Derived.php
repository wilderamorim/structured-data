<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Meta;

use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Schema\Contracts\ArticleContract;
use ElePHPant\StructuredData\Schema\Contracts\PersonContract;
use ElePHPant\StructuredData\Schema\Contracts\ProfilePageContract;
use ElePHPant\StructuredData\Schema\Contracts\VideoObjectContract;

/**
 * What the main node of a recipe says about its page. What it does not say stays null or empty.
 *
 * @internal
 *
 * @phpstan-type Media array{url: string, secureUrl: ?string, type: ?string, width: ?string, height: ?string, alt: ?string}
 */
final class Derived
{
    public ?string $title = null;

    public ?string $description = null;

    public ?string $url = null;

    public ?string $type = null;

    /** @var list<Media> */
    public array $images = [];

    /** @var list<Media> */
    public array $videos = [];

    public ?string $publishedTime = null;

    public ?string $modifiedTime = null;

    public ?string $section = null;

    /** @var list<string> */
    public array $tags = [];

    /** @var list<array{?string, ?string}> the name and profile address of each author */
    public array $authors = [];

    /** @var array<string, string> by property of the profile namespace */
    public array $profile = [];

    public static function of(Node $node): self
    {
        $derived = new self();
        $data = $node->toArray();
        // A profile page is often described by its person or organization.
        $entity = $node instanceof ProfilePageContract && is_array($data['mainEntity'] ?? null) ? $data['mainEntity'] : [];

        $derived->title = self::text($data['headline'] ?? null) ?? self::text($data['title'] ?? null)
            ?? self::text($data['name'] ?? null) ?? self::text($entity['name'] ?? null);
        $derived->description = self::text($data['description'] ?? null) ?? self::text($entity['description'] ?? null);
        $derived->url = self::text($data['url'] ?? null);
        $derived->type = match (true) {
            $node instanceof ArticleContract => 'article',
            $node instanceof ProfilePageContract, $node instanceof PersonContract => 'profile',
            default => 'website',
        };

        $image = self::media($data['image'] ?? null) ?? self::media($entity['image'] ?? null);

        if ($node instanceof VideoObjectContract) {
            $image ??= self::media($data['thumbnailUrl'] ?? null);
            $address = self::text($data['contentUrl'] ?? null) ?? self::text($data['embedUrl'] ?? null);

            if ($address !== null) {
                // The measures of the node are of the video, and its format of the file.
                $video = self::media(['url' => $address] + array_intersect_key($data, ['width' => 0, 'height' => 0]));

                if ($video !== null) {
                    $video['type'] = isset($data['contentUrl']) ? self::mime($data['encodingFormat'] ?? null) : null;
                    $derived->videos[] = $video;
                }
            }
        }

        if ($image !== null) {
            $derived->images[] = $image;
        }

        if ($derived->type === 'article') {
            $derived->article($data);
        }

        if ($derived->type === 'profile') {
            $person = $node instanceof PersonContract ? $data : $entity;

            foreach (['first_name' => 'givenName', 'last_name' => 'familyName'] as $property => $name) {
                $value = self::text($person[$name] ?? null);

                if ($value !== null) {
                    $derived->profile[$property] = $value;
                }
            }
        }

        return $derived;
    }

    /**
     * @param array<array-key, mixed> $data
     */
    private function article(array $data): void
    {
        $this->publishedTime = self::text($data['datePublished'] ?? null);
        $this->modifiedTime = self::text($data['dateModified'] ?? null);
        $this->section = self::text($data['articleSection'] ?? null);

        foreach (self::items($data['keywords'] ?? null) as $keywords) {
            // schema.org separates keywords written as one text by commas.
            foreach (is_string($keywords) ? explode(',', $keywords) : [] as $keyword) {
                if (trim($keyword) !== '') {
                    $this->tags[] = trim($keyword);
                }
            }
        }

        foreach (self::items($data['author'] ?? null) as $author) {
            if (! is_array($author)) {
                continue;
            }

            $name = self::text($author['name'] ?? null);
            // Only the address of a person is a profile.
            $url = in_array('Person', (array) ($author['@type'] ?? null), true) ? self::text($author['url'] ?? null) : null;

            if ($name !== null || $url !== null) {
                $this->authors[] = [$name, $url];
            }
        }
    }

    /**
     * The first of the values that has an address, as a URL or an object with url or contentUrl.
     *
     * @return Media|null
     */
    private static function media(mixed $value): ?array
    {
        foreach (self::items($value) as $item) {
            $object = is_array($item) ? $item : ['url' => $item];
            $url = self::text($object['url'] ?? null) ?? self::text($object['contentUrl'] ?? null);

            if ($url !== null) {
                return [
                    'url' => $url,
                    'secureUrl' => null,
                    'type' => self::mime($object['encodingFormat'] ?? null),
                    'width' => self::number($object['width'] ?? null),
                    'height' => self::number($object['height'] ?? null),
                    'alt' => self::text($object['caption'] ?? null),
                ];
            }
        }

        return null;
    }

    /**
     * @return list<mixed> one object is a list of one
     */
    private static function items(mixed $value): array
    {
        if ($value === null) {
            return [];
        }

        return is_array($value) && array_is_list($value) ? $value : [$value];
    }

    private static function text(mixed $value): ?string
    {
        $value = self::items($value)[0] ?? null;

        return (is_string($value) && $value !== '') || is_int($value) || is_float($value) ? (string) $value : null;
    }

    private static function number(mixed $value): ?string
    {
        return is_int($value) || (is_string($value) && ctype_digit($value)) ? (string) $value : null;
    }

    private static function mime(mixed $value): ?string
    {
        return is_string($value) && str_contains($value, '/') ? $value : null;
    }
}
