<?php

use ElePHPant\StructuredData\StructuredData;

$dataset = StructuredData::dataset()
    ->url('https://example.com/data/race-results')
    ->name('Street race results in São Paulo, 2015 to 2025')
    ->description('Finish times of every registered runner in 42 street races in the city of São Paulo, by age group.')
    ->identifier('https://doi.org/10.1234/example')
    ->keywords('running', 'sports', 'São Paulo')
    ->license('https://creativecommons.org/licenses/by/4.0/')
    ->isAccessibleForFree(true)
    ->creator(StructuredData::organization()->name('Example Institute')->url('https://example.com/'))
    ->temporalCoverage('2015-01-01/2025-12-31')
    ->spatialCoverage('São Paulo, Brazil')
    ->distribution('https://example.com/data/race-results.csv', 'CSV');

echo $dataset;
