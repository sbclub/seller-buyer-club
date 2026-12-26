<?php

/**
 * Category hierarchy sourced from the SBC master sheet.
 *
 * Main categories = sports (Cricket, Football, etc.)
 * Subcategories   = product items listed as column headers in the sheet (Bats, Balls, etc.)
 *
 * @see https://docs.google.com/spreadsheets/d/1vDuveL5-1DYnO6ZcWQCyMta8vL6kR90H/edit?gid=1418001322
 */
return [
    'Cricket' => [
        'description' => 'Cricket equipment and gear for wholesale buyers.',
        'subcategories' => [
            'Bats',
            'Balls',
            'Pads',
            'Gloves',
            'Helmets',
            'Stumps',
        ],
    ],
    'Football' => [
        'description' => 'Football equipment and apparel for B2B procurement.',
        'subcategories' => [
            'Footballs',
            'Jerseys',
            'Boots',
            'Shin Guards',
            'Goalkeeper Gloves',
        ],
    ],
    'Gym' => [
        'description' => 'Gym and strength training equipment.',
        'subcategories' => [
            'Dumbbells',
            'Barbells',
            'Benches',
            'Kettlebells',
            'Resistance Bands',
        ],
    ],
    'Yoga' => [
        'description' => 'Yoga mats, props, and accessories.',
        'subcategories' => [
            'Mats',
            'Blocks',
            'Straps',
            'Bolsters',
            'Wheels',
        ],
    ],
    'Outdoor' => [
        'description' => 'Outdoor and camping gear.',
        'subcategories' => [
            'Tents',
            'Sleeping Bags',
            'Backpacks',
            'Camping Stoves',
            'Trekking Poles',
        ],
    ],
    'Badminton' => [
        'description' => 'Badminton equipment for wholesale buyers.',
        'subcategories' => [
            'Shuttlecocks',
        ],
    ],
];
