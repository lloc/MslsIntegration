# MslsIntegration

Helpers for themes and plugins built on the [Multisite Language Switcher](https://wordpress.org/plugins/multisite-language-switcher/) (MLS): the language links of the current content and a lightweight language switcher. Used by the Ploetner sites (ploetner.dev, ploetner.cloud, msls.co).

Works for any number of languages, in the order configured in MLS. Without MLS, or with a single language, it renders nothing.

## Install

The package is not on Packagist. Add the GitHub repository to your plugin's `composer.json`:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/lloc/MslsIntegration" }
    ],
    "require": {
        "lloc/msls-integration": "dev-main"
    }
}
```

It ships a script and base styles and builds their URLs with `plugins_url()`, so it has to live inside a plugin (its `vendor/`).

## Use

```php
use lloc\MslsIntegration\Assets;
use lloc\MslsIntegration\LanguageLinks;
use lloc\MslsIntegration\Switcher;

Assets::register(); // once, e.g. in the plugin bootstrap

// In a block's render callback:
$items = ( new LanguageLinks() )->items();
$html  = Switcher::markup( $items, __( 'Choose language', 'my-plugin' ) );

if ( '' !== $html ) {
	Assets::enqueue();
}

return $html;
```

### `LanguageLinks`

- `items()`: one entry per language: `code` (`EN`), `name` (MLS description), `locale` (`en-GB`), `url`, `current`, `translated`. The URL points to the translation of the current content when MLS knows one, otherwise to the home page of that language's site.
- `translations()`: only the other languages that have a translation of the current content. For hints like "Also available in".
- `available()`: whether MLS is active.

### `Switcher`

`markup( $items, $label )` returns a `<details class="msls-switcher">` with a globe toggle and the list. It works without JavaScript; the script only closes it on outside click or Escape. `$label` is the accessible name, translated by the caller (the package has no text domain). The `msls-switcher*` classes are the styling API.

### `Assets`

One shared handle, `msls-integration-switcher`, for script and style. When several plugins bundle the package, the first registration wins.

The base styles read the theme's colour presets `surface`, `border`, `muted`, `primary` and `contrast`, with system-colour fallbacks for themes that lack them. Text uses `primary`, never `accent`.

## Development

```bash
composer install
composer qa                 # phpcs + phpstan (level 10) + phpunit
```

`stubs/msls.php` declares the few MLS signatures the code uses, for PHPStan only.

## License

GPL-2.0-or-later.
