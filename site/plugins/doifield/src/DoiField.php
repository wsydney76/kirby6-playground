<?php

namespace PluginAuthor\Doi;

use Kirby\Form\Field\TextField;
use Kirby\Reflection\Attributes\Prop;

class DoiField extends TextField
{
    // a new default for the icon option of the text field
    protected string|null $icon = 'url';

    /**
     * Shows a button to open the DOI name
     */
    #[Prop]
    protected bool $link = true;
}