<?php

Kirby::plugin('cookbook/audio-block', [
    'blueprints' => [
        'blocks/audio' => __DIR__ . '/blueprints/blocks/audio.yml',
        'files/audio'  => __DIR__ . '/blueprints/files/audio.yml',
        'files/poster' => __DIR__ . '/blueprints/files/poster.yml',
    ],
    'validators' => [
        'audioBackgroundContrast' => require __DIR__ . '/validators/audio-background-contrast.php',
    ],
]);
