# Kirby 6 - Playground

Extended version of the Kirby 4 Tutorial.

* Added plugins inspired by Kirby's learning material from its screencasts, guide, cookbook. 
* * Audio block
* * Cards
* * Infobox
* * Testimonials
* * See example pages for more.
* More example pages.
* Added Kitchen Sink page type that demonstrates usage of all (?) built-in field types.
* Added Kirby CLI and kirbyup packages.
* Updated to Kirby 6.0
* Dropped multi-language support.
* Converted to Blade templates.
* Added KIRBY_CONTENT_SALT and KIRBY_COOKIE_KEY random strings to .env. Update them to your own values for security.
* Dropped installation script.
* Added frontend demo pages for kitchensinks.
* Updated to use a Vite build process for frontend assets. See `package.json` for available commands.
* Added Alpine JS and Prettier.
* Added Amplitude JS for audio player.

Thanks to the girls!

## DDEV Installation

* `git clone https://github.com/wsydney76/kirby6-playground projectname && cd projectname`
* `ddev config --project-name=projectname`
* `ddev composer install`
* `ddev npm install && ddev npm run build`

## Kirby CLI

Added shell script for Kirby CLI.

> See caveat concerning `e()` in [Blade plugin](https://github.com/lukasleitsch/kirby-blade#installation).

* Run `ug+x ./kirbycli` to make it executable.
* Run `./kirbycli` to see available commands.
* Run `./kirbycli help` to see available commands with descriptions.



## Kirbyup

* Enabled HMR for development of the Audio block plugin. See `site/plugins/audio-block/kirbyup.config.mjs` for details on CORS configuration in a DDEV project.

You may need to change that for a different setup.

Dropped global npm run commands in `package.json` for the Audio block plugin. Use `cd site/plugins/audio-block && ddev npm run dev` instead.

# Kirby 4 - Tutorial

This is a port of our [Craft 4 Tutorial](https://github.com/wsydney76/craft4-tutorial) for Kirby CMS.

More of a proof of concept/learning resource than best practice, so some rough edges for now.

Trying to make it easier for devs to switch between Craft and Kirby.

* Using Twig as templating language
* Using proven template conventions whenever possible
* Adding a couple of familiar twig variables/filters
* Using Laravel Collections
* Reorganized directory structure
* Find custom config and translations in familiar places
* Autocomplete in PhpStorm, including field names (needs manual config, so may be worth it or not...)
* Demo field types that have no direct equivalent in Craft core (Object, Structure, Layout).
* Infobox plugin as [example for a custom block type](https://www.youtube.com/watch?v=hGhrJru-PQ8&t=3448s)
* Make use of .env file for configuration

## Installation

A user with credentials `admin@example.com`/`kirby-tutorial` is created during installation.

Goto the panel at `/panel`.

### DDEV

* Clone repository
* `cd` into project directory
* Run `bash setup/install <projectname>`

### Manual Installation

Untested...

* Clone repository
* `cd` into project directory
* Set up a webserver pointing to the `web` directory
* Run `composer install`
* Run `cp .env.example .env`
* Run `npm install && npm run build`

## Environment Variables

Set `KIRBY_CONTENT_SALT` and `KIRBY_COOKIE_KEY` in `.env`. Run the command below once for each key and use a different output for each. Kirby uses the salt for preview and media URLs and the cookie key to sign cookies.

```sh
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

`ENVIRONMENT=dev` 

* enables debugging and disables twig template caching. A bit slower.


`ENVIRONMENT=production` 

* disables debugging and enables twig template caching. Faster, but you have to clear the `storage/cache/twig` folder after each update of twig templates.

__Note:__ 

Depending on your webserver setup, you may need to update `web/index.php` and change this line:

```php
Dotenv\Dotenv::createUnsafeImmutable('..')->safeLoad();
```

to this:

```php
Dotenv\Dotenv::createUnsafeMutable('..')->safeLoad();
```

## Screenshots

### Frontend

![Screenshot home page](/_docs/screenshot-home.jpg)

![Screenshot post index page](/_docs/screenshot-posts.jpg)

### Backend

![Screenshot Dashboard](/_docs/screenshot-dashboard.jpg)
![Screenshot Dashboard](/_docs/screenshot-dashboard2.jpg)

![Screenshot Posts](/_docs/screenshot-posts-backend.jpg)

![Screenshot Post](/_docs/screenshot-post-backend.jpg)

![Screenshot Post](/_docs/screenshot-post2-backend.jpg)

![Screenshot Layout field](/_docs/screenshot-layout.jpg)

## TODOS

A lot.

For now, there is only a PoC level handling of responsive images. Needs more in-depth knowledge of Kirby's image handling.
