# ploetner-language

Language links and the language switcher for the Ploetner sites (ploetner.dev, ploetner.cloud, msls.co), built on the [Multisite Language Switcher](https://wordpress.org/plugins/multisite-language-switcher/). One copy instead of one per brand plugin.

Works for any number of languages, in the order configured in MLS. Without MLS, or with a single language, it renders nothing.

## Install

```bash
composer require lloc/ploetner-language
```

The package ships a script and base styles and builds their URLs with `plugins_url()`, so it has to live inside a plugin (its `vendor/`).

## Use

```php
use lloc\PloetnerLanguage\Assets;
use lloc\PloetnerLanguage\LanguageLinks;
use lloc\PloetnerLanguage\Switcher;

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

`markup( $items, $label )` returns a `<details class="ploetner-lang">` with a globe toggle and the list. It works without JavaScript; the script only closes it on outside click or Escape. `$label` is the accessible name, translated by the caller (the package has no text domain).

### `Assets`

One shared handle, `ploetner-language-switcher`, for script and style. When several plugins bundle the package, the first registration wins.

The base styles use only theme tokens (`surface`, `border`, `muted`, `primary`, `contrast`), so every brand variation of `ploetner-theme` colours them. Text uses `primary`, which meets 4.5:1 in every variation; `accent` does not on msls.co. Brand plugins add their own surface on top (for example glass on ploetner.cloud).

## Development

```bash
composer install
composer qa                 # phpcs + phpstan (level 10) + phpunit
```

`stubs/msls.php` declares the few MLS signatures the code uses, for PHPStan only.

## License

GPL-2.0-or-later.
