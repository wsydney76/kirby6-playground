<?php

use PluginAuthor\Doi\DoiField;

F::loadClasses([
    'pluginauthor\\doi\\doifield' => 'src/DoiField.php'
], __DIR__);

Kirby::plugin(
    name: 'pluginauthor/doi',
    extends: [
        'fields' => [
            'doi' => DoiField::class
        ]
    ]
);