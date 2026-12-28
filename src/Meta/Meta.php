<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Meta;

use DateTimeInterface;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Validation\Report;
use ElePHPant\StructuredData\Validation\ValidationException;
use InvalidArgumentException;
use Stringable;

/**
 * The tags of the head element: title, description, canonical, robots, hreflang, Open Graph and Twitter cards.
 *
 * With a recipe, what it says about the page is read when the tags are rendered; nothing it does not say is made up.
 * A value set here wins over the recipe, which wins over the default*() values. A setter called again replaces the
 * value, and null or '' goes back to the recipe; image(), video(), audio(), alternate(), author(), tag() and link()
 * add to a list and ignore empty values, and what image(), video(), author() and tag() are given replaces the list of
 * the recipe. Everything is escaped when rendered.
 *
 * @phpstan-import-type Media from Derived
 *
 * @phpstan-type Tag array{tag: 'title'|'meta'|'link', key: string, attributes: array<string, string|true>, content?: string}
 */
final class Meta implements Stringable
{
    /** Attributes the methods set themselves. */
    private const RESERVED = ['name', 'property', 'content', 'rel', 'href'];

    /** Tags written with property rather than name, whichever method is used. */
    private const PROPERTIES = '~^(?:og|article|profile|book|video|music|payment|fb):~';

    /** Tags followed by others that describe them, which leave with them. */
    private const ROOTS = ['og:image', 'og:video', 'og:audio', 'twitter:image'];

    /** @var array<string, ?string> the single values set by hand */
    private array $values = [];

    /** @var array<string, ?string> */
    private array $defaults = [];

    /** @var list<Media> */
    private array $images = [];

    /** @var list<Media> */
    private array $defaultImages = [];

    /** @var list<Media> */
    private array $videos = [];

    /** @var list<Media> */
    private array $audios = [];

    /** @var list<array{string, string}> language code and address */
    private array $alternates = [];

    /** @var list<string> */
    private array $localeAlternates = [];

    /** @var list<array{?string, ?string}> */
    private array $authors = [];

    /** @var list<string> */
    private array $articleTags = [];

    /** @var array<string, ?string> */
    private array $profile = [];

    /** @var array<string, string> directives of the robots tag, by name */
    private array $robots = [];

    private bool $withTitle = true;

    /** @var array<string, array{name: string, kind: 'name'|'property', contents: list<string>, attributes: array<string, string|true>}> */
    private array $custom = [];

    /** @var list<array{rel: string, href: string, attributes: array<string, string|true>}> */
    private array $links = [];

    /**
     * @param Recipe<covariant \ElePHPant\StructuredData\Node>|null $recipe what the page is about
     */
    public function __construct(private readonly ?Recipe $recipe = null) {}

    public function title(string|Stringable|null $title): self
    {
        return $this->value('title', $title);
    }

    /**
     * How the title element is written, such as "{title} | Acme"; og:title and twitter:title keep the title alone.
     *
     * @throws InvalidArgumentException without the "{title}" placeholder
     */
    public function titleFormat(?string $format): self
    {
        if ($format !== null && $format !== '' && ! str_contains($format, '{title}')) {
            throw new InvalidArgumentException(sprintf('A title format needs "{title}", got "%s".', $format));
        }

        return $this->value('titleFormat', $format);
    }

    /**
     * For a page, such as the home page, whose title element is the title alone.
     */
    public function withoutTitleFormat(): self
    {
        return $this->titleFormat(null);
    }

    /**
     * For a layout that writes its own title element.
     */
    public function withoutTitle(): self
    {
        $this->withTitle = false;

        return $this;
    }

    public function description(string|Stringable|null $description): self
    {
        return $this->value('description', $description);
    }

    public function defaultDescription(string|Stringable|null $description): self
    {
        $this->defaults['description'] = self::string($description);

        return $this;
    }

    /**
     * The address of the page: the canonical link and og:url.
     */
    public function url(string|Stringable|null $url): self
    {
        return $this->value('url', $url);
    }

    public function defaultUrl(string|Stringable|null $url): self
    {
        $this->defaults['url'] = self::string($url);

        return $this;
    }

    /**
     * og:type, such as "website", "article" or "profile".
     */
    public function type(?string $type): self
    {
        return $this->value('type', $type);
    }

    public function siteName(string|Stringable|null $name): self
    {
        return $this->value('siteName', $name);
    }

    /**
     * The language of the page, as "pt_BR"; "pt-BR" is written that way.
     */
    public function locale(?string $locale): self
    {
        return $this->value('locale', $locale === null ? null : str_replace('-', '_', $locale));
    }

    /**
     * The other languages of the page. Without it, they are the alternate() codes with a region, when locale() is set.
     */
    public function localeAlternate(?string ...$locales): self
    {
        foreach ($locales as $locale) {
            if ($locale !== null && $locale !== '') {
                $this->localeAlternates[] = str_replace('-', '_', $locale);
            }
        }

        return $this;
    }

    /**
     * An image of the page, the first one being the main one; call it once per image. Images given here replace the
     * one of the recipe.
     *
     * @param string|null $alt what the image shows
     * @param string|null $type a MIME type such as "image/jpeg"
     */
    public function image(
        string|Stringable|null $url,
        int|string|null $width = null,
        int|string|null $height = null,
        ?string $alt = null,
        ?string $type = null,
        ?string $secureUrl = null,
    ): self {
        self::add($this->images, $url, $secureUrl, $type, $width, $height, $alt);

        return $this;
    }

    /**
     * The image of a page that has none.
     */
    public function defaultImage(
        string|Stringable|null $url,
        int|string|null $width = null,
        int|string|null $height = null,
        ?string $alt = null,
        ?string $type = null,
        ?string $secureUrl = null,
    ): self {
        self::add($this->defaultImages, $url, $secureUrl, $type, $width, $height, $alt);

        return $this;
    }

    public function video(
        string|Stringable|null $url,
        ?string $type = null,
        int|string|null $width = null,
        int|string|null $height = null,
        ?string $alt = null,
        ?string $secureUrl = null,
    ): self {
        self::add($this->videos, $url, $secureUrl, $type, $width, $height, $alt);

        return $this;
    }

    public function audio(string|Stringable|null $url, ?string $type = null, ?string $secureUrl = null): self
    {
        self::add($this->audios, $url, $secureUrl, $type);

        return $this;
    }

    /**
     * The same page in another language; give every version, this one included, on each of them.
     *
     * @param string $hreflang a language such as "pt", with a region such as "pt-BR", or "x-default"
     */
    public function alternate(string $hreflang, string|Stringable|null $url): self
    {
        $url = self::string($url);
        $alternate = [self::hreflang($hreflang), $url ?? ''];

        if ($url !== null && ! in_array($alternate, $this->alternates, true)) {
            $this->alternates[] = $alternate;
        }

        return $this;
    }

    /**
     * Adds the noindex directive, which keeps the page out of search results.
     */
    public function noindex(): self
    {
        return $this->robots('noindex');
    }

    public function nofollow(): self
    {
        return $this->robots('nofollow');
    }

    /**
     * Directives of the robots tag. One with a value, such as "max-snippet:20", replaces the earlier value.
     */
    public function robots(string ...$directives): self
    {
        foreach ($directives as $list) {
            foreach (explode(',', $list) as $directive) {
                $directive = trim($directive);

                if ($directive !== '') {
                    $name = strtolower(trim(explode(':', $directive, 2)[0]));
                    $this->robots[$name] = str_contains($directive, ':') ? $directive : $name;
                }
            }
        }

        return $this;
    }

    /**
     * @param string $size "none", "standard" or "large"
     */
    public function maxImagePreview(string $size): self
    {
        if (! in_array($size, ['none', 'standard', 'large'], true)) {
            throw new InvalidArgumentException(sprintf('maxImagePreview() takes "none", "standard" or "large", not "%s".', $size));
        }

        return $this->robots('max-image-preview:' . $size);
    }

    /**
     * @param int $characters -1 for no limit
     */
    public function maxSnippet(int $characters): self
    {
        return $this->robots('max-snippet:' . $characters);
    }

    /**
     * @param int $seconds -1 for no limit
     */
    public function maxVideoPreview(int $seconds): self
    {
        return $this->robots('max-video-preview:' . $seconds);
    }

    public function publishedTime(DateTimeInterface|Stringable|string|null $date): self
    {
        return $this->value('publishedTime', self::date($date));
    }

    public function modifiedTime(DateTimeInterface|Stringable|string|null $date): self
    {
        return $this->value('modifiedTime', self::date($date));
    }

    public function expirationTime(DateTimeInterface|Stringable|string|null $date): self
    {
        return $this->value('expirationTime', self::date($date));
    }

    public function section(string|Stringable|null $section): self
    {
        return $this->value('section', $section);
    }

    /**
     * article:tag, one tag for each.
     */
    public function tag(string|Stringable|null ...$tags): self
    {
        foreach ($tags as $tag) {
            $tag = self::string($tag);

            if ($tag !== null) {
                $this->articleTags[] = $tag;
            }
        }

        return $this;
    }

    /**
     * An author; call it once per author.
     *
     * @param string|null $name written in the author tag
     * @param string|null $url the profile page of the author, written in article:author
     */
    public function author(?string $name = null, ?string $url = null): self
    {
        if (self::string($name) !== null || self::string($url) !== null) {
            $this->authors[] = [self::string($name), self::string($url)];
        }

        return $this;
    }

    /**
     * The person of a page of type "profile".
     *
     * @param string|null $gender "male" or "female"
     */
    public function profile(
        ?string $firstName = null,
        ?string $lastName = null,
        ?string $username = null,
        ?string $gender = null,
    ): self {
        $given = ['first_name' => $firstName, 'last_name' => $lastName, 'username' => $username, 'gender' => $gender];

        foreach ($given as $property => $value) {
            if ($value !== null) {
                $this->profile[$property] = self::string($value);
            }
        }

        return $this;
    }

    /**
     * Without it, "summary_large_image" for a page with an image and "summary" for one without.
     */
    public function twitterCard(?string $card): self
    {
        return $this->twitter('card', $card);
    }

    /**
     * The account of the site, as "@acme".
     */
    public function twitterSite(?string $account): self
    {
        return $this->twitter('site', self::account($account));
    }

    /**
     * The account of the author of the page.
     */
    public function twitterCreator(?string $account): self
    {
        return $this->twitter('creator', self::account($account));
    }

    /**
     * An Open Graph property, such as og('title', ...) for a title of its own; "og:" is added.
     */
    public function og(string $property, string|Stringable|null $content): self
    {
        return $this->property(str_starts_with($property, 'og:') ? $property : 'og:' . $property, $content);
    }

    /**
     * A Twitter card tag, such as twitter('title', ...); "twitter:" is added.
     */
    public function twitter(string $name, string|Stringable|null $content): self
    {
        return $this->meta(str_starts_with($name, 'twitter:') ? $name : 'twitter:' . $name, $content);
    }

    /**
     * Any meta tag with a name. It replaces the tag of that name written otherwise; with attributes, such as "media",
     * it is one more tag. A list writes one tag per item, and null removes what was given.
     *
     * @param string|Stringable|int|float|array<array-key, string|Stringable|int|float|null>|null $content
     * @param array<string, string|bool|null> $attributes
     *
     * @throws InvalidArgumentException for an attribute that cannot be given
     */
    public function meta(string $name, string|Stringable|int|float|array|null $content, array $attributes = []): self
    {
        return $this->custom($name, preg_match(self::PROPERTIES, $name) === 1 ? 'property' : 'name', $content, $attributes);
    }

    /**
     * Any meta tag with a property, as meta() does for names.
     *
     * @param string|Stringable|int|float|array<array-key, string|Stringable|int|float|null>|null $content
     * @param array<string, string|bool|null> $attributes
     *
     * @throws InvalidArgumentException for an attribute that cannot be given
     */
    public function property(string $property, string|Stringable|int|float|array|null $content, array $attributes = []): self
    {
        return $this->custom($property, str_starts_with($property, 'twitter:') ? 'name' : 'property', $content, $attributes);
    }

    /**
     * Any link tag, such as an icon, a feed or a preload. A canonical link replaces the one of url(), and an alternate
     * with "hreflang" is alternate().
     *
     * @param array<string, string|bool|null> $attributes true writes an attribute without a value
     *
     * @throws InvalidArgumentException for an attribute that cannot be given
     */
    public function link(string $rel, string|Stringable|null $href, array $attributes = []): self
    {
        $href = self::string($href);
        $attributes = self::attributes($attributes);

        if ($href === null) {
            return $this;
        }

        if ($rel === 'canonical') {
            return $this->value('canonical', $href);
        }

        if ($rel === 'alternate' && is_string($attributes['hreflang'] ?? null)) {
            return $this->alternate($attributes['hreflang'], $href);
        }

        $link = ['rel' => $rel, 'href' => $href, 'attributes' => $attributes];

        if (! in_array($link, $this->links, true)) {
            $this->links[] = $link;
        }

        return $this;
    }

    /**
     * The tags in the order they are rendered, not escaped, for a front end that writes its own head. Each key is
     * unique; "content" is the text of the title element.
     *
     * @return list<Tag>
     */
    public function toArray(): array
    {
        $tags = $this->extended($this->replaced($this->built()));
        $seen = [];

        foreach ($tags as $position => $tag) {
            $count = $seen[$tag['key']] = ($seen[$tag['key']] ?? 0) + 1;

            if ($count > 1) {
                $tags[$position]['key'] .= ':' . $count;
            }
        }

        return $tags;
    }

    /**
     * One tag per line; an empty string when there is nothing to say.
     */
    public function toHtml(): string
    {
        $lines = [];

        foreach ($this->toArray() as $tag) {
            $attributes = '';

            foreach ($tag['attributes'] as $name => $value) {
                $attributes .= $value === true ? ' ' . $name : sprintf(' %s="%s"', $name, self::escape($value));
            }

            $lines[] = $tag['tag'] === 'title'
                ? sprintf('<title>%s</title>', self::escape($tag['content'] ?? ''))
                : sprintf('<%s%s>', $tag['tag'], $attributes);
        }

        return implode("\n", $lines);
    }

    public function __toString(): string
    {
        return $this->toHtml();
    }

    /**
     * Errors for addresses that are not absolute http or https and for wrong hreflang; warnings for what is missing.
     */
    public function validate(): Report
    {
        return Inspector::inspect($this->toArray());
    }

    /**
     * @throws ValidationException when validate() finds errors
     */
    public function assertValid(): self
    {
        $report = $this->validate();

        if (! $report->passes()) {
            throw new ValidationException($report);
        }

        return $this;
    }

    /**
     * The tags of the typed methods and of the recipe.
     *
     * @return list<Tag>
     */
    private function built(): array
    {
        $derived = $this->recipe === null ? new Derived() : Derived::of($this->recipe->node());
        $title = $this->values['title'] ?? $derived->title;
        $description = $this->values['description'] ?? $derived->description ?? $this->defaults['description'] ?? null;
        $url = $this->values['url'] ?? $derived->url ?? $this->defaults['url'] ?? null;
        $canonical = $this->values['canonical'] ?? $url;
        $type = $this->values['type'] ?? $derived->type;
        $images = $this->images ?: $derived->images ?: $this->defaultImages;
        $locale = $this->values['locale'] ?? null;
        $isArticle = $type === 'article';
        $authors = $this->authors ?: ($isArticle ? $derived->authors : []);
        $tags = [];

        if ($this->withTitle && $title !== null) {
            $format = $this->values['titleFormat'] ?? null;
            $tags[] = [
                'tag' => 'title',
                'key' => 'title',
                'attributes' => [],
                'content' => self::clean($format === null ? $title : str_replace('{title}', $title, $format)),
            ];
        }

        self::push($tags, 'name', 'description', $description);
        self::push($tags, 'name', 'robots', implode(', ', $this->robots));

        foreach ($authors as [$name]) {
            self::push($tags, 'name', 'author', $name);
        }

        if ($canonical !== null) {
            $tags[] = self::linkTag('canonical', 'canonical', $canonical);
        }

        foreach ($this->alternates as [$hreflang, $href]) {
            $tags[] = self::linkTag('alternate:' . self::clean($hreflang), 'alternate', $href, ['hreflang' => $hreflang]);
        }

        self::push($tags, 'property', 'og:title', $title);
        self::push($tags, 'property', 'og:type', $type);
        self::push($tags, 'property', 'og:url', $url);
        self::pushMedia($tags, 'og:image', $images);
        self::push($tags, 'property', 'og:description', $description);
        self::push($tags, 'property', 'og:site_name', $this->values['siteName'] ?? null);
        self::push($tags, 'property', 'og:locale', $locale);

        foreach ($this->localeAlternates ?: ($locale === null ? [] : $this->alternateLocales($locale)) as $alternate) {
            self::push($tags, 'property', 'og:locale:alternate', $alternate);
        }

        self::pushMedia($tags, 'og:video', $this->videos ?: $derived->videos);
        self::pushMedia($tags, 'og:audio', $this->audios);

        self::push($tags, 'property', 'article:published_time', $this->values['publishedTime'] ?? ($isArticle ? $derived->publishedTime : null));
        self::push($tags, 'property', 'article:modified_time', $this->values['modifiedTime'] ?? ($isArticle ? $derived->modifiedTime : null));
        self::push($tags, 'property', 'article:expiration_time', $this->values['expirationTime'] ?? null);

        foreach ($authors as [, $profile]) {
            self::push($tags, 'property', 'article:author', $profile);
        }

        self::push($tags, 'property', 'article:section', $this->values['section'] ?? ($isArticle ? $derived->section : null));

        foreach ($this->articleTags ?: ($isArticle ? $derived->tags : []) as $tag) {
            self::push($tags, 'property', 'article:tag', $tag);
        }

        foreach (array_merge($type === 'profile' ? $derived->profile : [], array_filter($this->profile, is_string(...))) as $property => $value) {
            self::push($tags, 'property', 'profile:' . $property, $value);
        }

        $image = $images[0] ?? null;
        $ownImage = isset($this->custom['twitter:image']);

        if ($title !== null || $description !== null || $image !== null || $ownImage) {
            self::push($tags, 'name', 'twitter:card', $image !== null || $ownImage ? 'summary_large_image' : 'summary');
        }

        self::push($tags, 'name', 'twitter:title', $title);
        self::push($tags, 'name', 'twitter:description', $description);
        self::push($tags, 'name', 'twitter:image', $image['url'] ?? null);
        self::push($tags, 'name', 'twitter:image:alt', $image['alt'] ?? null);

        return $tags;
    }

    /**
     * Puts the tags of meta(), property(), og() and twitter() in the place of the ones they replace.
     *
     * @param list<Tag> $tags
     *
     * @return list<Tag>
     */
    private function replaced(array $tags): array
    {
        $custom = array_values($this->custom);
        // "og:image" before "og:image:width", which would otherwise leave with it.
        usort($custom, static fn(array $a, array $b): int => substr_count($a['name'], ':') <=> substr_count($b['name'], ':'));

        foreach ($custom as $entry) {
            $name = $entry['name'];
            $new = array_map(static fn(string $content): array => [
                'tag' => 'meta',
                'key' => self::clean($name),
                'attributes' => [$entry['kind'] => self::clean($name), 'content' => $content] + $entry['attributes'],
            ], $entry['contents']);

            if ($entry['attributes'] !== []) {
                array_push($tags, ...$new);

                continue;
            }

            $position = null;
            $kept = [];

            foreach ($tags as $tag) {
                $own = self::named($tag);

                if ($own === $name || (in_array($name, self::ROOTS, true) && str_starts_with($own, $name . ':'))) {
                    $position ??= count($kept);
                } else {
                    $kept[] = $tag;
                }
            }

            // A new "og:image:width" goes right after the image it is about.
            $parent = substr($name, 0, (int) strrpos($name, ':'));

            if ($position === null && in_array($parent, self::ROOTS, true)) {
                foreach ($kept as $index => $tag) {
                    if (self::named($tag) === $parent || str_starts_with(self::named($tag), $parent . ':')) {
                        $position = $index + 1;
                    }
                }
            }

            array_splice($kept, $position ?? count($kept), 0, $new);
            $tags = $kept;
        }

        return $tags;
    }

    /**
     * @param list<Tag> $tags
     *
     * @return list<Tag> with the tags of link()
     */
    private function extended(array $tags): array
    {
        foreach ($this->links as $link) {
            $tags[] = self::linkTag('link:' . self::clean($link['rel']), $link['rel'], $link['href'], $link['attributes']);
        }

        return $tags;
    }

    /**
     * @return list<string> the alternate() codes with a region, as locales other than the current one
     */
    private function alternateLocales(string $current): array
    {
        $locales = [];

        foreach ($this->alternates as [$hreflang]) {
            if (preg_match('~^([a-z]{2})(?:-[A-Z][a-z]{3})?-([A-Z]{2})$~D', $hreflang, $parts) === 1) {
                $locales[] = $parts[1] . '_' . $parts[2];
            }
        }

        return array_values(array_diff(array_unique($locales), [$current]));
    }

    private function value(string $name, string|Stringable|null $value): self
    {
        $this->values[$name] = self::string($value);

        return $this;
    }

    /**
     * @param 'name'|'property' $kind
     * @param string|Stringable|int|float|array<array-key, string|Stringable|int|float|null>|null $content
     * @param array<string, string|bool|null> $attributes
     */
    private function custom(string $name, string $kind, string|Stringable|int|float|array|null $content, array $attributes): self
    {
        $attributes = self::attributes($attributes);
        $contents = [];

        foreach (is_array($content) ? $content : [$content] as $item) {
            $item = (string) $item;

            if ($item !== '') {
                $contents[] = self::clean($item);
            }
        }

        $key = $attributes === [] ? $name : $name . "\0" . serialize($attributes);

        if ($contents !== []) {
            $this->custom[$key] = ['name' => $name, 'kind' => $kind, 'contents' => $contents, 'attributes' => $attributes];

            return $this;
        }

        // Without attributes, every variant of the tag goes.
        $this->custom = array_filter(
            $this->custom,
            static fn(array $entry, string $other): bool => $attributes === [] ? $entry['name'] !== $name : $other !== $key,
            ARRAY_FILTER_USE_BOTH,
        );

        return $this;
    }

    /**
     * @param array<array-key, mixed> $attributes
     *
     * @return array<string, string|true>
     *
     * @throws InvalidArgumentException
     */
    private static function attributes(array $attributes): array
    {
        $given = [];

        foreach ($attributes as $name => $value) {
            $name = (string) $name;

            // The name is written as it is: nothing that could leave the tag or run a script.
            if (
                preg_match('~^[a-z_][a-z0-9_.:-]*$~iD', $name) !== 1
                || str_starts_with(strtolower($name), 'on')
                || in_array(strtolower($name), self::RESERVED, true)
            ) {
                throw new InvalidArgumentException(sprintf('"%s" cannot be given as an attribute.', $name));
            }

            if ($value === true) {
                $given[$name] = true;
            } elseif (is_string($value)) {
                $given[$name] = self::clean($value);
            }
        }

        return $given;
    }

    /**
     * @param list<Media> $list
     */
    private static function add(
        array &$list,
        string|Stringable|null $url,
        ?string $secureUrl,
        ?string $type,
        int|string|null $width = null,
        int|string|null $height = null,
        ?string $alt = null,
    ): void {
        $url = self::string($url);

        if ($url !== null) {
            $list[] = [
                'url' => $url,
                'secureUrl' => self::string($secureUrl),
                'type' => self::string($type),
                'width' => self::string($width === null ? null : (string) $width),
                'height' => self::string($height === null ? null : (string) $height),
                'alt' => self::string($alt),
            ];
        }
    }

    /**
     * @param list<Tag> $tags
     * @param 'name'|'property' $kind
     */
    private static function push(array &$tags, string $kind, string $name, ?string $content): void
    {
        if ($content !== null && $content !== '') {
            $tags[] = ['tag' => 'meta', 'key' => $name, 'attributes' => [$kind => $name, 'content' => self::clean($content)]];
        }
    }

    /**
     * Each file followed by what describes it, as Open Graph reads arrays.
     *
     * @param list<Tag> $tags
     * @param list<Media> $files
     */
    private static function pushMedia(array &$tags, string $property, array $files): void
    {
        foreach ($files as $file) {
            self::push($tags, 'property', $property, $file['url']);
            self::push($tags, 'property', $property . ':secure_url', $file['secureUrl']);
            self::push($tags, 'property', $property . ':type', $file['type']);
            self::push($tags, 'property', $property . ':width', $file['width']);
            self::push($tags, 'property', $property . ':height', $file['height']);
            self::push($tags, 'property', $property . ':alt', $file['alt']);
        }
    }

    /**
     * @param array<string, string|true> $attributes
     *
     * @return Tag
     */
    private static function linkTag(string $key, string $rel, string $href, array $attributes = []): array
    {
        $attributes = array_map(static fn(string|bool $value): string|bool => $value === true ? true : self::clean((string) $value), $attributes);
        $hreflang = isset($attributes['hreflang']) ? ['hreflang' => $attributes['hreflang']] : [];

        return [
            'tag' => 'link',
            'key' => $key,
            // hreflang before href, as Google writes it.
            'attributes' => ['rel' => self::clean($rel)] + $hreflang + ['href' => self::clean($href)] + $attributes,
        ];
    }

    /**
     * @param Tag $tag
     */
    private static function named(array $tag): string
    {
        $name = $tag['tag'] === 'meta' ? $tag['attributes']['name'] ?? $tag['attributes']['property'] ?? '' : '';

        return is_string($name) ? $name : '';
    }

    private static function string(string|Stringable|null $value): ?string
    {
        $value = (string) $value;

        return $value === '' ? null : $value;
    }

    private static function date(DateTimeInterface|Stringable|string|null $date): ?string
    {
        return $date instanceof DateTimeInterface ? $date->format('c') : self::string($date);
    }

    private static function account(?string $account): ?string
    {
        return $account !== null && preg_match('~^\w+$~D', $account) === 1 ? '@' . $account : $account;
    }

    /**
     * "pt_br" is "pt-BR": language, then script and region, each written as usual.
     */
    private static function hreflang(string $code): string
    {
        $parts = explode('-', strtolower(str_replace('_', '-', $code)));

        if (implode('-', $parts) === 'x-default') {
            return 'x-default';
        }

        foreach ($parts as $position => $part) {
            if ($position > 0) {
                $parts[$position] = match (strlen($part)) {
                    2 => strtoupper($part),
                    4 => ucfirst($part),
                    default => $part,
                };
            }
        }

        return implode('-', $parts);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE);
    }

    /**
     * The value with bytes that are not UTF-8 substituted, so that it can always be encoded.
     */
    private static function clean(string $value): string
    {
        return htmlspecialchars_decode(self::escape($value), ENT_QUOTES);
    }
}
