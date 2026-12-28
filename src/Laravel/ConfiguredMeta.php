<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel;

use Closure;
use ElePHPant\StructuredData\Meta\Meta;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * New head tags with what the "structured-data.meta" configuration says.
 *
 * @internal
 */
final class ConfiguredMeta
{
    /** The meta tag of each service known by name. */
    private const VERIFICATION = [
        'google' => 'google-site-verification',
        'bing' => 'msvalidate.01',
        'yandex' => 'yandex-verification',
        'pinterest' => 'p:domain_verify',
        'facebook' => 'facebook-domain-verification',
    ];

    /**
     * @param Closure(): Request $request
     */
    public static function make(Repository $config, Closure $request): Meta
    {
        $meta = (new Meta())->configure(
            self::text($config->get('structured-data.meta.site_name')),
            self::text($config->get('structured-data.meta.locale')),
            self::text($config->get('structured-data.meta.title_format')),
        );
        $meta->defaultDescription(self::text($config->get('structured-data.meta.description')));
        self::image($meta, $config);
        $meta->twitterSite(self::text($config->get('structured-data.meta.twitter.site')));
        $meta->twitterCreator(self::text($config->get('structured-data.meta.twitter.creator')));

        foreach (self::list($config->get('structured-data.meta.verification')) as $service => $tokens) {
            $tokens = array_filter(array_map(self::text(...), is_array($tokens) ? $tokens : [$tokens]));
            $meta->name(self::VERIFICATION[$service] ?? (string) $service, $tokens);
        }

        if (filter_var($config->get('structured-data.meta.canonical.current_url'), FILTER_VALIDATE_BOOL)) {
            $meta->defaultUrl(self::currentUrl(
                $request(),
                self::list($config->get('structured-data.meta.canonical.keep_query', ['page'])),
            ));
        }

        return $meta;
    }

    private static function image(Meta $meta, Repository $config): void
    {
        $image = $config->get('structured-data.meta.image');
        $image = is_array($image) ? $image : ['url' => $image];
        $root = self::text($config->get('app.url')) ?? '';
        $size = static fn(mixed $value): int|string|null => is_int($value) ? $value : self::text($value);
        $secureUrl = self::text($image['secure_url'] ?? null);

        $meta->defaultImage(
            self::absolute(self::text($image['url'] ?? null), $root),
            $size($image['width'] ?? null),
            $size($image['height'] ?? null),
            self::text($image['alt'] ?? null),
            self::text($image['type'] ?? null),
            self::absolute($secureUrl, $root),
        );
    }

    /**
     * A path is taken from the address of the application, not of the request, which the client chooses.
     */
    private static function absolute(?string $url, string $root): ?string
    {
        if ($url === null || $root === '' || preg_match('~^[a-z][a-z0-9+.-]*:~i', $url) === 1) {
            return $url;
        }

        if (str_starts_with($url, '//')) {
            return (parse_url($root, PHP_URL_SCHEME) ?: 'https') . ':' . $url;
        }

        return rtrim($root, '/') . '/' . ltrim($url, '/');
    }

    /**
     * @param array<array-key, mixed> $keep the query parameters that stay, written in this order
     */
    private static function currentUrl(Request $request, array $keep): string
    {
        $query = [];

        foreach ($keep as $name) {
            $name = self::text($name);
            $value = $name === null ? null : $request->query->all()[$name] ?? null;

            if ($name !== null && $value !== null && $value !== '') {
                $query[$name] = $value;
            }
        }

        return $request->url() . ($query === [] ? '' : '?' . Arr::query($query));
    }

    private static function text(mixed $value): ?string
    {
        return is_int($value) || (is_string($value) && $value !== '') ? (string) $value : null;
    }

    /**
     * @return array<array-key, mixed>
     */
    private static function list(mixed $value): array
    {
        return is_array($value) ? $value : [];
    }
}
