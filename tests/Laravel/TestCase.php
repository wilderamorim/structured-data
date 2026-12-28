<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Laravel;

use ElePHPant\StructuredData\Laravel\StructuredDataServiceProvider;

abstract class TestCase extends \Orchestra\Testbench\TestCase
{
    protected function getPackageProviders($app): array
    {
        return [StructuredDataServiceProvider::class];
    }
}
