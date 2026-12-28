<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Recipes;

use DateInterval;
use DateTimeInterface;
use ElePHPant\StructuredData\Contracts\HasRecipe;
use ElePHPant\StructuredData\Node;
use ElePHPant\StructuredData\Recipes\Concerns\Authors;
use ElePHPant\StructuredData\Recipes\Concerns\Breadcrumbs;
use ElePHPant\StructuredData\Recipes\Concerns\Images;
use ElePHPant\StructuredData\Recipes\Concerns\Names;
use ElePHPant\StructuredData\Recipes\Concerns\Ratings;
use ElePHPant\StructuredData\Recipes\Concerns\Reviews;
use ElePHPant\StructuredData\Recipes\Concerns\Videos;
use ElePHPant\StructuredData\Schema;
use InvalidArgumentException;
use Stringable;

/**
 * Cooking recipe: https://developers.google.com/search/docs/appearance/structured-data/recipe
 *
 * StructuredData::recipe(). Times take minutes as a number or ISO 8601 such as "PT1H30M". Use step() for a plain
 * list of steps and section() when the recipe has parts. For a list of recipes, use StructuredData::carousel().
 *
 * @extends Recipe<Schema\Recipe>
 */
final class CookingRecipe extends Recipe
{
    use Authors;
    use Breadcrumbs;
    use Images;
    use Names;
    use Ratings;
    use Reviews;
    use Videos;

    public const PROFILE = 'recipe';

    private const STEP_KEYS = ['text', 'name', 'url', 'image', 'video'];

    public function datePublished(DateTimeInterface|Stringable|string|null $date): static
    {
        return $this->put('datePublished', $date);
    }

    /**
     * Other words for the dish, such as the season; they are joined with commas.
     */
    public function keywords(string|Stringable|null ...$keywords): static
    {
        $current = $this->node->get('keywords');
        $words = [is_string($current) ? $current : '', ...array_map(strval(...), $keywords)];
        $words = array_filter($words, static fn(string $word): bool => $word !== '');

        return $this->put('keywords', implode(', ', $words));
    }

    public function category(string|Stringable|null ...$categories): static
    {
        return $this->append('recipeCategory', ...$categories);
    }

    public function cuisine(string|Stringable|null ...$cuisines): static
    {
        return $this->append('recipeCuisine', ...$cuisines);
    }

    /**
     * The servings, as a number, or an amount such as "24 cookies"; both may be given.
     */
    public function yield(int|float|string|null ...$yields): static
    {
        return $this->append('recipeYield', ...$yields);
    }

    /**
     * @param DateInterval|int|float|string|null $time minutes as a number, or ISO 8601 such as "PT15M"
     */
    public function prepTime(DateInterval|int|float|string|null $time): static
    {
        return $this->put('prepTime', Duration::fromMinutes($time));
    }

    /**
     * @param DateInterval|int|float|string|null $time minutes as a number, or ISO 8601
     */
    public function cookTime(DateInterval|int|float|string|null $time): static
    {
        return $this->put('cookTime', Duration::fromMinutes($time));
    }

    /**
     * @param DateInterval|int|float|string|null $time minutes as a number, or ISO 8601
     */
    public function totalTime(DateInterval|int|float|string|null $time): static
    {
        return $this->put('totalTime', Duration::fromMinutes($time));
    }

    /**
     * Calories per serving; a number is written as "270 calories". Then yield() is required.
     */
    public function calories(int|float|string|null $calories): static
    {
        $calories = is_numeric($calories) ? $calories . ' calories' : $calories;

        return $this->put('nutrition', self::filled(Schema::nutritionInformation(), ['calories' => $calories]));
    }

    public function ingredient(string|Stringable|null ...$ingredients): static
    {
        return $this->append('recipeIngredient', ...$ingredients);
    }

    /**
     * Call it once per step, in order.
     *
     * @param string|null $name a short summary, such as "Preheat"
     * @param string|null $url a link to the step on the page
     * @param object|array<array-key, mixed>|string|null $video a video or clip of the step: its keys, a recipe, a
     *                                                          node or a model; a text such as a URL is refused
     */
    #[Repeatable]
    public function step(
        ?string $text = null,
        ?string $name = null,
        ?string $url = null,
        ?string $image = null,
        object|array|string|null $video = null,
    ): static {
        return $this->append('recipeInstructions', $this->howToStep($text, $name, $url, $image, $video));
    }

    /**
     * A named part of the recipe with its own steps; call it once per part.
     *
     * @param array<array-key, mixed>|null $steps each one a text, an array with the keys of step(), or a node
     */
    #[Repeatable]
    public function section(?string $name = null, ?array $steps = null): static
    {
        $items = [];

        foreach ($steps ?? [] as $step) {
            if (is_array($step)) {
                $unknown = array_diff(array_keys($step), self::STEP_KEYS);

                if ($unknown !== []) {
                    throw new InvalidArgumentException(sprintf('Unknown key "%s" in a step.', implode('", "', $unknown)));
                }

                $step = $this->howToStep(
                    self::text($step['text'] ?? null),
                    self::text($step['name'] ?? null),
                    self::text($step['url'] ?? null),
                    self::text($step['image'] ?? null),
                    self::stepVideo($step['video'] ?? null),
                );
            } elseif (! $step instanceof Node) {
                $step = $this->howToStep(self::text($step));
            }

            if ($step !== null) {
                $items[] = $step;
            }
        }

        if (($name === null || $name === '') && $items === []) {
            return $this;
        }

        return $this->append('recipeInstructions', Schema::howToSection()
            ->set('name', $name)
            ->set('itemListElement', count($items) === 1 ? $items[0] : $items));
    }

    /**
     * @param object|array<array-key, mixed>|null $video the keys of StructuredData::video(), a video recipe, a node
     *                                                    or a model
     */
    public function video(object|array|null $video): static
    {
        return $this->put('video', self::videoNode('video', $video));
    }

    protected static function contract(): string
    {
        return HasRecipe::class;
    }

    protected function createNode(): Node
    {
        return Schema::recipe();
    }

    private static function text(mixed $value): ?string
    {
        if ($value === null || is_scalar($value) || $value instanceof Stringable) {
            return $value === null ? null : (string) $value;
        }

        throw new InvalidArgumentException('A step is a text, an array or a node; its parts are text.');
    }

    /**
     * @return object|array<array-key, mixed>|string|null
     */
    private static function stepVideo(mixed $video): object|array|string|null
    {
        if ($video === null || is_object($video) || is_array($video) || is_string($video)) {
            return $video;
        }

        throw new InvalidArgumentException(sprintf('step() does not take %s as a video.', get_debug_type($video)));
    }

    /**
     * @param object|array<array-key, mixed>|string|null $video
     */
    private function howToStep(
        ?string $text = null,
        ?string $name = null,
        ?string $url = null,
        ?string $image = null,
        object|array|string|null $video = null,
    ): ?Schema\HowToStep {
        return self::filled(Schema::howToStep(), [
            'text' => $text,
            'name' => $name,
            'url' => $url,
            'image' => $image,
            'video' => self::videoNode('step', $video),
        ]);
    }
}
