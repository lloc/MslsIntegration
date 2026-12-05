# CLAUDE.md

Guidance for coding agents in this repository.

## About

`lloc/msls-integration` is a small Composer library for themes and plugins built on the Multisite Language Switcher: language links of the current content (`LanguageLinks`), the markup of a lightweight language switcher (`Switcher`) and its script and base styles (`Assets`, files in `assets/`). Namespace `lloc\MslsIntegration\`, code in `src/`. Public on GitHub as `lloc/MslsIntegration` (like `MslsSelect`, `MslsMenu`), installed through a `vcs` repository entry (not on Packagist).

## Commands

```bash
composer install
composer qa                 # phpcs + phpstan + phpunit
```

## Conventions

- PHP **8.1+**. A library: no output or hooks on include; `Assets::register()` is opt-in.
- Any number of languages. Never assume two or a fixed set.
- No text domain: callers pass translated strings (the switcher label).
- Markup and classes (`msls-switcher*`) are API for the calling plugins' CSS. Do not rename without updating them.
- Base CSS reads theme colour presets with system-colour fallbacks; text in `primary`, never `accent` (fails contrast on msls.co).
- MLS is not a dependency. Its API is reached through injectable callables; `stubs/msls.php` is for PHPStan only.
- Branch: `main`.

## Users

The Ploetner brand plugins (`ploetner-dev-blocks`, `ploetner-cloud-blocks`, planned `msls-blocks`) on top of `ploetner-theme`. Sites run as a WordPress multisite (ploetner.dev, ploetner.cloud, msls.co).

Vault notes: `~/Claude/Projects/Code/MslsIntegration.md` (status, decisions) and `~/Claude/Code.md` (all repos). After significant changes add a dated line to the vault note.
