<?php

use ElePHPant\StructuredData\StructuredData;

$recipe = StructuredData::recipe()
    ->url('https://example.com/recipes/carrot-cake')
    ->name('Brazilian carrot cake')
    ->description('Blender carrot cake with chocolate icing.')
    ->image('https://example.com/images/carrot-cake.jpg')
    ->author('Ann Lee', 'https://example.com/authors/ann-lee')
    ->datePublished('2026-06-01')
    ->prepTime(20) // minutes
    ->cookTime(40)
    ->yield(12)
    ->category('Dessert')
    ->cuisine('Brazilian')
    ->keywords('carrot', 'birthday')
    ->calories(320)
    ->ingredient('3 carrots', '4 eggs', '1 cup of oil', '2 cups of sugar', '2 cups of flour')
    ->step('Blend the carrots, eggs and oil.', 'Blend', 'https://example.com/recipes/carrot-cake#blend')
    ->step('Mix in the sugar and the flour.', 'Mix', 'https://example.com/recipes/carrot-cake#mix')
    ->step('Bake for 40 minutes at 180 °C.', 'Bake', 'https://example.com/recipes/carrot-cake#bake')
    ->aggregateRating(4.9, ratingCount: 210, bestRating: 5, worstRating: 1);

echo $recipe;
