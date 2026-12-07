<?php

require_once __DIR__ . '/AudioBlocksField.php';

Kirby::plugin('cookbook/audio-block', [
    'blueprints' => [
        'blocks/audio' => __DIR__ . '/blueprints/blocks/audio.yml',
        'files/audio'  => __DIR__ . '/blueprints/files/audio.yml',
        'files/poster' => __DIR__ . '/blueprints/files/poster.yml',
    ],
    'fields' => [
        'blocks' => \Cookbook\AudioBlock\AudioBlocksField::class,
    ],
    'validators' => [
        'audioBackgroundContrast' => require __DIR__ . '/validators/audio-background-contrast.php',
    ],
    'translations' => [
        'en' => [
            'error.audio-block.validation' => 'Audio block { index }: { errors }',
            'error.audio-block.required' => '{ field } is required.',
            'error.audio-block.background-contrast' =>
                'Current contrast ratio against white is { ratio }:1. Choose a dark hex color with a contrast ratio of at least 4.5:1.',
            'error.validation.audiobackgroundcontrast' =>
                'Choose a dark hex color with a contrast ratio of at least 4.5:1 against white.',
        ],
    ]
]);