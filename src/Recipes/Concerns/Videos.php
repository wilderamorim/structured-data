<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes\Concerns;

use ElePHPant\StructuredData\Contracts\HasVideo;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Video;
use ElePHPant\StructuredData\Reference;
use InvalidArgumentException;

/**
 * A video nested where it is used: it is never turned into a node of its own.
 */
trait Videos
{
    /**
     * @param object|array<array-key, mixed>|string|null $video the keys of the video recipe, a video recipe, a node, a
     *                                                    reference or an object with HasVideo
     *
     * @throws InvalidArgumentException for anything else, such as the URL of a video file
     */
    private static function videoNode(string $method, object|array|string|null $video): Node|Reference|null
    {
        if ($video === null || $video === [] || $video === '') {
            return null;
        }

        if (is_string($video)) {
            throw new InvalidArgumentException(sprintf(
                '%s() does not take a text as a video: give its keys, such as ["name" => ..., "contentUrl" => ...].',
                $method,
            ));
        }

        if ($video instanceof Node || $video instanceof Reference) {
            return $video;
        }

        if (is_array($video) || $video instanceof HasVideo) {
            return Video::from($video)->node();
        }

        if ($video instanceof Video) {
            return $video->node();
        }

        throw new InvalidArgumentException(sprintf('%s() does not take %s as a video.', $method, get_debug_type($video)));
    }
}
