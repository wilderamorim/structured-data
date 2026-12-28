<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Laravel;

use ElePHPant\StructuredData\Laravel\Commands\ValidateCommand;
use ElePHPant\StructuredData\Meta\Meta;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Vite;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;
use Psr\Log\LoggerInterface;

/**
 * Registered by package discovery: the page graph, the @structuredData and
 * @metaTags directives, the config and the command.
 */
final class StructuredDataServiceProvider extends ServiceProvider
{
    private const CONFIG = __DIR__ . '/../../config/structured-data.php';

    public function register(): void
    {
        $this->mergeConfigFrom(self::CONFIG, 'structured-data');

        // Scoped, not a singleton: each request and each queued job starts with an empty page.
        $this->app->scoped(PageGraph::class, static function (Application $app): PageGraph {
            $config = $app->make(Repository::class);
            $mode = $config->get('structured-data.validation');
            // env() turns "false" into a boolean.
            $mode = match (true) {
                $mode === false => 'off',
                is_string($mode) => strtolower(trim($mode)),
                default => $mode,
            };
            $organization = $config->get('structured-data.organization');
            $website = $config->get('structured-data.website');

            return new PageGraph(
                organization: is_array($organization) ? $organization : [],
                website: is_array($website) ? $website : [],
                validation: match (true) {
                    $mode === null || $mode === '' => $app->environment('local') ? 'log' : 'off',
                    // A typo in the configuration must not take pages down.
                    $mode === 'off', $mode === 'throw' => $mode,
                    default => 'log',
                },
                logger: static fn(): LoggerInterface => $app->make(LoggerInterface::class),
                nonce: static fn(): ?string => $app->make(Vite::class)->cspNonce(),
                defaults: static fn(): Meta => ConfiguredMeta::make(
                    $config,
                    static fn(): Request => $app->make(Request::class),
                    static fn(): LoggerInterface => $app->make(LoggerInterface::class),
                ),
            );
        });
    }

    public function boot(): void
    {
        $this->callAfterResolving('blade.compiler', static function (BladeCompiler $blade): void {
            $blade->directive('structuredData', static fn(string $expression): string => sprintf(
                '<?php echo app(\%s::class)->toScript(%s); ?>',
                PageGraph::class,
                $expression,
            ));
            $blade->directive('metaTags', static fn(string $expression): string => sprintf(
                '<?php echo app(\%s::class)->meta(%s)->toHtml(); ?>',
                PageGraph::class,
                $expression,
            ));
        });

        if ($this->app->runningInConsole()) {
            $this->publishes(
                [self::CONFIG => $this->app->configPath('structured-data.php')],
                'structured-data-config',
            );
            $this->commands([ValidateCommand::class]);
        }
    }
}
