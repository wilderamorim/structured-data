<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use ElePHPant\StructuredData\Laravel\Facades\StructuredData as Facade;
use ElePHPant\StructuredData\Laravel\PageGraph;
use ElePHPant\StructuredData\Laravel\StructuredDataServiceProvider;
use ElePHPant\StructuredData\StructuredData;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use ReflectionClass;

final class ServiceProviderTest extends TestCase
{
    public function testComposerAnnouncesTheProviderToPackageDiscovery(): void
    {
        $composer = json_decode((string) file_get_contents(__DIR__ . '/../../composer.json'), true);

        self::assertIsArray($composer);
        self::assertSame(
            ['laravel' => ['providers' => [StructuredDataServiceProvider::class]]],
            $composer['extra'] ?? null,
        );
    }

    public function testTheRestOfThePackageNeverNeedsLaravel(): void
    {
        $source = realpath(__DIR__ . '/../../src');
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator((string) $source, \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            self::assertInstanceOf(\SplFileInfo::class, $file);

            if (! str_starts_with($file->getPathname(), $source . '/Laravel')) {
                self::assertDoesNotMatchRegularExpression(
                    '/Illuminate\\\\|StructuredData\\\\Laravel/',
                    (string) file_get_contents($file->getPathname()),
                    $file->getPathname(),
                );
            }
        }
    }

    public function testRegistersTheConfigTheCommandAndThePublishableFile(): void
    {
        self::assertSame([], array_filter((array) config('structured-data.organization')));
        self::assertNull(config('structured-data.validation'));
        self::assertArrayHasKey('structured-data:validate', Artisan::all());
        self::assertCount(1, ServiceProvider::pathsToPublish(StructuredDataServiceProvider::class, 'structured-data-config'));
    }

    public function testThePageGraphIsNewForEachRequest(): void
    {
        $first = app(PageGraph::class);
        Facade::add(StructuredData::organization(['name' => 'Acme']));

        self::assertSame($first, app(PageGraph::class));
        self::assertFalse($first->isEmpty());

        // What Octane and the queue worker do between two requests or jobs.
        app()->forgetScopedInstances();

        self::assertNotSame($first, app(PageGraph::class));
        self::assertTrue(app(PageGraph::class)->isEmpty());
        self::assertSame('', Blade::render('@structuredData'));
    }

    public function testTheDirectiveRendersNothingUntilSomethingIsAdded(): void
    {
        config(['structured-data.organization' => ['name' => 'Acme']]);
        Facade::organization();
        Facade::article()->headline('Not added');

        self::assertSame('', Blade::render('@structuredData'));
    }

    public function testTheDirectiveRendersTheAddedNodes(): void
    {
        Facade::add(StructuredData::organization(['name' => 'Acme </script>']));

        self::assertSame(
            '<script type="application/ld+json">{"@context":"https://schema.org","@type":"Organization",'
                . '"name":"Acme \u003C/script\u003E"}</script>',
            Blade::render('@structuredData'),
        );
    }

    public function testTheDirectiveCarriesTheViteNonce(): void
    {
        Facade::add(StructuredData::organization(['name' => 'Acme']));
        Vite::useCspNonce('abc123');

        self::assertStringStartsWith('<script type="application/ld+json" nonce="abc123">', Blade::render('@structuredData'));
        self::assertStringStartsWith(
            '<script type="application/ld+json" nonce="given">',
            Blade::render('@structuredData($nonce)', ['nonce' => 'given']),
        );
    }

    public function testTheFacadeDocumentsEveryRecipe(): void
    {
        $comment = (string) (new ReflectionClass(Facade::class))->getDocComment();

        foreach ((new ReflectionClass(StructuredData::class))->getMethods() as $method) {
            // meta() is not a recipe.
            if ($method->getName() === 'meta') {
                continue;
            }

            $recipe = (string) $method->getReturnType();
            $recipe = substr($recipe, (int) strrpos($recipe, '\\') + 1);

            self::assertStringContainsString(
                sprintf('@method static Recipes\%s %s(', $recipe, $method->getName()),
                $comment,
            );
        }
    }
}
