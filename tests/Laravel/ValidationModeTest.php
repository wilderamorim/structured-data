<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use ElePHPant\StructuredData\Laravel\Facades\StructuredData as Facade;
use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\Validation\ValidationException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\View\ViewException;
use RuntimeException;

final class ValidationModeTest extends TestCase
{
    private function mode(?string $mode, string $environment = 'testing'): void
    {
        config(['structured-data.validation' => $mode]);
        app()->instance('env', $environment);
        app()->forgetScopedInstances();
    }

    public function testOffDoesNotValidate(): void
    {
        $this->mode('off');
        Log::shouldReceive('log')->never();
        Facade::add(Facade::article()->datePublished('28/12/2026'));

        self::assertStringContainsString('28/12/2026', Blade::render('@structuredData'));
    }

    public function testLogReportsTheErrorsAndStillRenders(): void
    {
        $this->mode('log');
        Log::shouldReceive('log')->once()->withArgs(
            static fn(string $level, string $message, array $context): bool => $level === 'warning'
                && str_contains((string) json_encode($context), 'datePublished'),
        );
        Facade::add(Facade::article()->datePublished('28/12/2026'));

        self::assertStringContainsString('28/12/2026', Blade::render('@structuredData'));
    }

    public function testLogNeverBreaksThePage(): void
    {
        $this->mode('log');
        Log::shouldReceive('log')->once()->andThrow(new RuntimeException('The log is full.'));
        Facade::add(Facade::article()->datePublished('28/12/2026'));

        self::assertStringContainsString('28/12/2026', Blade::render('@structuredData'));
    }

    public function testThrowStopsAnInvalidPage(): void
    {
        $this->mode('throw');
        Facade::add(Facade::article()->datePublished('28/12/2026'));

        try {
            app(\ElePHPant\StructuredData\Laravel\PageGraph::class)->toScript();
            self::fail('Nothing was thrown.');
        } catch (ValidationException $exception) {
            self::assertStringContainsString('datePublished', $exception->getMessage());
        }

        $this->expectException(ViewException::class);
        Blade::render('@structuredData');
    }

    public function testThrowAcceptsWarnings(): void
    {
        $this->mode('throw');
        Facade::add(Facade::organization()->name('Acme'));

        self::assertStringContainsString('Acme', Blade::render('@structuredData'));
    }

    public function testEachRecipeIsValidatedByItsOwnProfile(): void
    {
        $this->mode('throw');
        // Fine as a product snippet, but a merchant listing needs an offer and an image.
        $product = Facade::product()->name('Lamp')->merchantListing()->review(rating: 5, author: 'Ana');
        self::assertFalse($product->validate()->passes());

        $this->expectException(ValidationException::class);
        Facade::add($product)->toScript();
    }

    public function testWhatIsAddedByIdCompletesARecipe(): void
    {
        $this->mode('throw');
        $event = Facade::event()->name('Launch')->url('https://acme.test/launch')->startDate('2027-01-10T19:00:00-03:00');
        self::assertFalse($event->validate()->passes());

        $rest = Schema::event()->id('https://acme.test/launch#event')
            ->set('location', Schema::place()->set('name', 'Hall')->set('address', 'Main Street 1'));

        self::assertStringContainsString('Hall', Facade::add($event, $rest)->toScript());
    }

    public function testLogsInTheLocalEnvironmentByDefault(): void
    {
        $this->mode(null, 'local');
        Log::shouldReceive('log')->once();
        Facade::add(Facade::article()->datePublished('28/12/2026'))->toScript();
    }

    public function testDoesNotValidateElsewhereByDefault(): void
    {
        $this->mode(null, 'production');
        Log::shouldReceive('log')->never();
        Facade::add(Facade::article()->datePublished('28/12/2026'))->toScript();
    }

    public function testAnUnknownModeLogsInsteadOfBreakingThePage(): void
    {
        $this->mode('thorw');
        Log::shouldReceive('log')->once();

        self::assertStringContainsString('28/12/2026', Facade::add(Facade::article()->datePublished('28/12/2026'))->toScript());
    }
}
