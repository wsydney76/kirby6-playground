<?php

// Do not set a namespace for this file, otherwise it will not work???
use Illuminate\Support\HtmlString;
use Kirby\Cms\Page;
use Kirby\Cms\User;

class DefaultPage extends Page
{
    /**
     * This method is now available for all pages
     * unless they have their own page model.
     */
    public function link(): HtmlString
    {
        $string =  "<a href=\"{$this->url()}\">{$this->title()}</a>";
        return new HtmlString($string, 'UTF-8');
    }

    public function author(): ?User
    {
        return parent::author()->toUser();
    }

    public function cpEditUrl()
    {
        return $this->panel()->url();
    }
}
