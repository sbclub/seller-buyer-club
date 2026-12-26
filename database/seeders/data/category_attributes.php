<?php

/**
 * Standard specification fields, one per concept, keyed by "parent" or "parent/child"
 * category slug. A field on a parent is inherited by its children unless it sets
 * 'inherit' => false; a child field with the same slug replaces the parent's.
 */
return [
    'cricket' => [
        ['name' => 'Age Group', 'slug' => 'age-group', 'type' => 'select', 'options' => ['Kids', 'Youth', 'Adult', 'All Ages']],
        ['name' => 'Weight', 'slug' => 'weight', 'type' => 'number', 'unit' => 'kg'],
    ],
    'cricket/bats' => [
        ['name' => 'Willow Grade', 'slug' => 'grade', 'type' => 'select', 'options' => ['English Willow', 'Kashmir Willow', 'Poplar Willow']],
    ],
    'badminton/shuttlecocks' => [
        ['name' => 'Shuttle Type', 'slug' => 'shuttle-type', 'type' => 'select', 'options' => ['Goose Feather', 'Duck Feather', 'Nylon', 'Hybrid']],
        ['name' => 'Speed', 'slug' => 'speed', 'type' => 'select', 'options' => ['Slow', 'Medium', 'Fast']],
        ['name' => 'Cork', 'slug' => 'cork', 'type' => 'select', 'options' => ['Natural Cork', 'Composite Cork', 'Foam'], 'required' => false],
        ['name' => 'Pieces per Tube', 'slug' => 'pieces-per-tube', 'type' => 'number', 'unit' => 'pcs'],
    ],
];
