<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Build\Docs;

use ElePHPant\StructuredData\Build\Generator\Vocabulary;
use ElePHPant\StructuredData\Recipes\Recipe;
use ElePHPant\StructuredData\Recipes\Repeatable;
use ElePHPant\StructuredData\StructuredData;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use RuntimeException;

/**
 * The parts of the documentation that come from the code: the property tables, the methods of the recipes, the
 * JSON of the examples and the structured data of the site itself. The pages include them, so what they show cannot differ from what the package does.
 */
final readonly class Parts
{
    /**
     * The recipes by the name of their page and of their file in examples/recipes: the method of StructuredData and
     * the rule files the page describes.
     */
    public const RECIPES = [
        'aggregate-rating' => ['aggregateRating', ['aggregate-rating']],
        'article' => ['article', ['article']],
        'blog-post' => ['blogPost', ['article']],
        'book-feed' => ['bookFeed', ['book-feed']],
        'breadcrumb' => ['breadcrumb', ['breadcrumb']],
        'carousel' => ['carousel', ['carousel', 'carousel-beta']],
        'course' => ['course', ['course']],
        'course-list' => ['courseList', ['course-list']],
        'dataset' => ['dataset', ['dataset']],
        'discussion-forum' => ['discussionForum', ['discussion-forum']],
        'employer-rating' => ['employerRating', ['employer-rating']],
        'event' => ['event', ['event']],
        'faq-page' => ['faqPage', ['faq-page']],
        'how-to' => ['howTo', ['how-to']],
        'image-metadata' => ['imageMetadata', ['image-metadata']],
        'job-posting' => ['jobPosting', ['job-posting']],
        'local-business' => ['localBusiness', ['local-business']],
        'loyalty-program' => ['loyaltyProgram', ['loyalty-program']],
        'math-solver' => ['mathSolver', ['math-solver']],
        'movie' => ['movie', ['movie']],
        'news-article' => ['newsArticle', ['article', 'paywalled-content']],
        'organization' => ['organization', ['organization']],
        'person' => ['person', []],
        'product' => ['product', ['product-snippet', 'merchant-listing']],
        'product-group' => ['productGroup', ['product-group', 'product-group-merchant-listing']],
        'profile-page' => ['profilePage', ['profile-page']],
        'qa-page' => ['qaPage', ['qa-page']],
        'quiz' => ['quiz', ['quiz']],
        'recipe' => ['recipe', ['recipe']],
        'restaurant' => ['restaurant', ['food-establishment', 'restaurant-carousel']],
        'return-policy' => ['merchantReturnPolicy', ['merchant-return-policy']],
        'review' => ['review', ['review']],
        'service' => ['service', ['service']],
        'shipping-policy' => ['shippingPolicy', ['shipping-policy']],
        'software-app' => ['softwareApp', ['software-app']],
        'speakable' => ['speakable', ['speakable']],
        'vacation-rental' => ['vacationRental', ['vacation-rental']],
        'video' => ['video', ['video']],
        'website' => ['website', ['website']],
    ];

    public function __construct(private string $root) {}

    /**
     * @return array<string, string> contents indexed by the path inside docs/parts
     */
    public function files(): array
    {
        /** @var array<string, array{en: string, pt: string}> $properties */
        $properties = require __DIR__ . '/properties.php';
        $vocabulary = Vocabulary::fromFile($this->root . '/build/vocabulary/schemaorg-30.1.jsonld', '30.1');
        $files = ['site.json' => (new Site($this->root))->json()];

        foreach (self::RECIPES as $name => [$method, $profiles]) {
            $files["json/{$name}.json"] = self::json($this->output($name)) . "\n";

            foreach (Language::cases() as $language) {
                $files["{$language->value}/methods/{$name}.md"] = self::methods($method, $language);

                foreach ($profiles as $profile) {
                    $definition = require "{$this->root}/src/Validation/Rules/{$profile}.php";
                    $files["{$language->value}/rules/{$profile}.md"] = RuleTable::render(
                        $profile,
                        is_array($definition) ? $definition : [],
                        $language,
                        $properties,
                        $vocabulary,
                    );
                }
            }
        }

        ksort($files);

        return $files;
    }

    /**
     * What an example of examples/recipes prints.
     */
    public function output(string $name): string
    {
        ob_start();

        try {
            // In a function, so that examples do not see each other's variables.
            (static function (string $file): void {
                require $file;
            })("{$this->root}/examples/recipes/{$name}.php");
        } finally {
            $output = (string) ob_get_clean();
        }

        return $output;
    }

    /**
     * The JSON of the script element of a page, or a JSON text, laid out for reading.
     */
    public static function json(string $output): string
    {
        $json = preg_match('~<script type="application/ld\+json"[^>]*>(.*?)</script>~s', $output, $parts) === 1
            ? $parts[1]
            : $output;

        return (string) preg_replace_callback(
            '~^(?: {4})+~m',
            static fn(array $indentation): string => str_repeat(' ', intdiv(strlen($indentation[0]), 2)),
            json_encode(
                json_decode($json, false, flags: JSON_THROW_ON_ERROR),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
            ),
        );
    }

    private static function methods(string $factory, Language $language): string
    {
        $type = (new ReflectionMethod(StructuredData::class, $factory))->getReturnType();
        $class = $type instanceof ReflectionNamedType ? $type->getName() : '';

        if (! is_subclass_of($class, Recipe::class)) {
            throw new RuntimeException(sprintf('StructuredData::%s() does not return a recipe.', $factory));
        }

        $lines = [$language->text('methods'), '|---|---|'];
        $methods = [];

        foreach ((new ReflectionClass($class))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $return = $method->getReturnType();

            if (! $method->isStatic() && ! in_array($method->getName(), ['with', 'assertValid'], true) && $return instanceof ReflectionNamedType && $return->getName() === 'static') {
                $methods[$method->getName()] = $method;
            }
        }

        ksort($methods, SORT_STRING | SORT_FLAG_CASE);

        foreach ($methods as $name => $method) {
            $arguments = [];

            foreach ($method->getParameters() as $parameter) {
                $arguments[] = $parameter->isVariadic()
                    ? $language->text('variadic', $parameter->getName())
                    : '`' . $parameter->getName() . '`';
            }

            $lines[] = sprintf(
                '| `%s()` | %s%s |',
                $name,
                $arguments === [] ? $language->text('no_arguments') : implode(', ', $arguments),
                $method->getAttributes(Repeatable::class) === [] ? '' : '; ' . $language->text('repeatable'),
            );
        }

        return implode("\n", $lines) . "\n";
    }
}
