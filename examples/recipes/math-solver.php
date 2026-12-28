<?php

use ElePHPant\StructuredData\StructuredData;

$solver = StructuredData::mathSolver()
    ->url('https://example.com/math')
    ->name('Example Math')
    ->usageInfo('https://example.com/privacy')
    ->language('en', 'pt')
    ->solve('https://example.com/math/solve?q={math_expression_string}', ['Polynomial Equation', 'Derivative']);

echo $solver;
