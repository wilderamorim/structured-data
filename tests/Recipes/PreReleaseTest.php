<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Recipes\Article;
use ElePHPant\StructuredData\StructuredData;

final class PreReleaseTest extends RecipeTestCase
{
    public function testFromTakesEveryDirector(): void
    {
        $movie = StructuredData::movie(['director' => ['Ann', 'Bob']]);

        self::assertSame(['Ann', 'Bob'], array_column((array) self::at($movie, 'director'), 'name'));
    }

    public function testFromStillTakesOneDirectorOrNone(): void
    {
        self::assertSame('Ann', self::at(StructuredData::movie(['director' => 'Ann']), 'director.name'));
        self::assertNull(self::at(StructuredData::movie(['director' => []]), 'director'));
    }

    public function testWhatIsSetOnAnEntityAfterAttachingItRendersTheSame(): void
    {
        $organization = static fn() => StructuredData::organization()->id('https://site.com/#org')->name('Acme');

        $early = StructuredData::person()->id('https://site.com/#ann')->name('Ann')->worksFor($organization());
        $before = StructuredData::article()->author($early);

        $late = StructuredData::person()->id('https://site.com/#ann')->name('Ann');
        $after = StructuredData::article()->author($late);
        $late->worksFor($organization());

        self::assertSame($before->toJson(), $after->toJson());
        $copy = unserialize(serialize($after));
        self::assertInstanceOf(Article::class, $copy);
        self::assertSame($before->toJson(), $copy->toJson());
        self::assertSame($before->toJson(), (clone $after)->toJson());
    }
}
