<?php

use Kirby\Data\Yaml;
use Kirby\Form\Field\ObjectField;
use Kirby\Reflection\Attributes\Prop;

class AudioField extends ObjectField
{
    #[Prop]
    protected bool $showPreview = true;

    // The preview uses higher thresholds to account for text rendered at 85% opacity.
    #[Prop]
    protected float $contrastThresholdAA = 6;

    #[Prop]
    protected float $contrastThresholdAAA = 10;

    public function config(): array
    {
        return Yaml::read(__DIR__ . '/blueprints/fields/audio.yml');
    }
}
