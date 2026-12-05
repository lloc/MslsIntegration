# CLAUDE.md

Guidance for coding agents in this repository.

## About

`lloc/ploetner-language` is a small Composer library: language links from the Multisite Language Switcher (`LanguageLinks`), the markup of the family language switcher (`Switcher`) and its script and base styles (`Assets`, files in `assets/`). Namespace `lloc\PloetnerLanguage\`, code in `src/`.

## Commands

```bash
composer install
composer qa                 # phpcs + phpstan + phpunit
```

## Conventions

- PHP **8.1+**. A library: no output or hooks on include; `Assets::register()` is opt-in.
- Any number of languages. Never assume two or a fixed set.
- No text domain: callers pass translated strings (the switcher label).
- Markup and classes (`ploetner-lang*`) are API for the brand plugins' CSS. Do not rename without updating them.
- Base CSS uses theme tokens only; text in `primary`, never `accent` (fails contrast on msls.co).
- MLS is not a dependency. Its API is reached through injectable callables; `stubs/msls.php` is for PHPStan only.
- Branch: `main`.

## Ploetner family context

One base block theme (`ploetner-theme`) with a style variation per brand, plus one plugin per brand for its chrome and content (`ploetner-dev-blocks`, `ploetner-cloud-blocks`, planned `msls-blocks`). Shared pieces: `ploetner-site-txt`, the `lloc/seo` library and this package. Sites run as a WordPress multisite (ploetner.dev, ploetner.cloud, msls.co).

Vault notes: `~/Claude/Projects/Code/ploetner-language.md` (status, decisions) and `~/Claude/Code.md` (all repos). After significant changes add a dated line to the vault note.
