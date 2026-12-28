<?php

declare(strict_types=1);

namespace ElePHPant\StructuredData\Tests\Recipes;

use ElePHPant\StructuredData\Schema;
use ElePHPant\StructuredData\StructuredData;
use ElePHPant\StructuredData\Validation\Validator;

final class DatasetTest extends RecipeTestCase
{
    public function testGoogleExampleShape(): void
    {
        $dataset = StructuredData::dataset()
            ->name('NCDC Storm Events Database')
            ->description('Storm Data is provided by the National Weather Service and contains statistics.')
            ->url('https://catalog.data.gov/dataset/ncdc-storm-events-database')
            ->sameAs('https://gis.ncdc.noaa.gov/geoportal/catalog')
            ->identifier('https://doi.org/10.1000/182', 'https://identifiers.org/ark:/12345/fk1234')
            ->keywords('ATMOSPHERE > CYCLONES', 'ATMOSPHERE > DROUGHT')
            ->license('https://creativecommons.org/publicdomain/zero/1.0/')
            ->isAccessibleForFree(true)
            ->hasPart(StructuredData::dataset()->name('Sub dataset 01')->description('Informative description of the first subdataset...'))
            ->creator(StructuredData::organization()->name('OC/NOAA')->url('https://www.ncei.noaa.gov/'))
            ->funder('National Weather Service', sameAs: 'https://ror.org/00tgqzw13')
            ->includedInDataCatalog('data.gov')
            ->distribution('https://www.ncdc.noaa.gov/stormevents/ftp.jsp', 'CSV')
            ->distribution('https://gis.ncdc.noaa.gov/all-records', 'XML')
            ->temporalCoverage('1950-01-01/2013-12-18')
            ->variableMeasured('temperature')
            ->version(2);

        self::assertSame([], self::errors($dataset->validate()));
        self::assertSame('Dataset', self::at($dataset, '@graph.0.@type'));
        self::assertSame('Dataset', self::at($dataset, '@graph.0.hasPart.@type'));
        self::assertTrue(self::at($dataset, '@graph.0.isAccessibleForFree'));
        self::assertSame('CSV', self::at($dataset, '@graph.0.distribution.0.encodingFormat'));
        self::assertSame('data.gov', self::at($dataset, '@graph.0.includedInDataCatalog.name'));
        self::assertSame(2, self::at($dataset, '@graph.0.version'));
    }

    public function testRequiredAndFreeFalseIsKept(): void
    {
        self::assertSame(
            ['missing_required description', 'missing_required name'],
            self::errors(StructuredData::dataset()->validate()),
        );
        self::assertFalse(self::at(StructuredData::dataset()->isAccessibleForFree(false), 'isAccessibleForFree'));
        self::assertNull(self::at(StructuredData::dataset()->name('A')->isAccessibleForFree(null), 'isAccessibleForFree'));
    }

    public function testBadValues(): void
    {
        $dataset = StructuredData::dataset()->name('A')->description('Too short')->license('CC0')
            ->distribution(encodingFormat: 'CSV')->hasPart(StructuredData::dataset()->name('B'));

        self::assertEqualsCanonicalizing([
            'invalid_format description',
            'invalid_url license',
            'missing_required distribution.contentUrl',
            'missing_required hasPart.description',
        ], self::errors($dataset->validate()));
    }

    public function testOtherDatasetSubtypesAreLeftAlone(): void
    {
        $feed = Schema::dataFeed()->set('name', 'News');

        self::assertSame([], (new Validator())->validate($feed)->errors());
    }
}
