<?php

use Kirby\Data\Yaml;
use Kirby\Form\Field\ObjectField;
use Kirby\Reflection\Attributes\Prop;

class AudioField extends ObjectField
{
    #[Prop]
    protected bool $showPreview = true;

    public function config(): array
    {
        return Yaml::read(__DIR__ . '/blueprints/fields/audio.yml');
    }
}
