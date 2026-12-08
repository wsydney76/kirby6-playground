<?php

use Kirby\Data\Yaml;
use Kirby\Form\Field\ObjectField;

class AudioField extends ObjectField
{
    public function config(): array
    {
        return Yaml::read(__DIR__ . '/blueprints/fields/audio.yml');
    }
}
