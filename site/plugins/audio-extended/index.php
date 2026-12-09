<?php

F::loadClasses([
    'AudioField' => 'AudioField.php',
], __DIR__);

Kirby::plugin(
    name: 'wsydney76/audio-extended',
    extends: [
        'blueprints' => [
            'blocks/audioextended' => __DIR__ . '/blueprints/blocks/audio.yml',
            'fields/audio' => __DIR__ . '/blueprints/fields/audio.yml',
            'files/audio' => __DIR__ . '/blueprints/files/audio.yml',
            // The poster picker uses this blueprint to validate uploads and list eligible images.
            'files/poster' => __DIR__ . '/blueprints/files/poster.yml',
        ],
        'fields' => [
            'audio' => AudioField::class,
        ],
        'validators' => [
            'audioBackgroundContrast' => require __DIR__ . '/validators/audio-background-contrast.php',
        ],
    ],
    version: '1.0.0',
    info: [
        'description' => 'Audio field with extended features for Kirby CMS.',
        'license' => 'Unlicense',
        'authors' => [
            'name' => 'wsydney76',
            'email' => 'wsydney@web.de'
        ]
    ]);
