# Changelog

All notable changes to `filament-input-select-affix` will be documented in this file.

## Unreleased - Filament 4 / Laravel 13

### Breaking

- Requires Filament `^4.0`, PHP `^8.2` and Laravel 11.28 / 12 / 13. Filament 3 is no longer supported; stay on `0.3.x` for Filament 3.
- The package no longer ships a Blade view (Filament 4 text inputs render through `toEmbeddedHtml()`), so the `filament-input-select-affix-views` publish tag is gone. Delete any previously published `resources/views/vendor/filament-input-select-affix` directory, it is not compatible with Filament 4.
- `getSelectComponent()` now returns a `Filament\Schemas\Schema` (was `Filament\Forms\ComponentContainer`).

### Changed

- The select is injected as the input's prefix / suffix, so everything else on the text input (accessibility attributes, required markers, etc.) is Filament's own rendering.
- Clicking the select no longer focuses the text input (the affix gets Filament's `fi-input-wrp-actions` marker class).
- The select's validation messages are now merged too (previously only rules and attributes).
- The test file is now named `TextInputSelectAffixTest.php` so Pest actually discovers it, and a render / validation / hydration suite was added.

## 0.3.0 - 2025-04-12

Laravel 12 compatibility thanks to @laravel-shift ( and [KarelBrijs](https://github.com/KarelBrijs) for making me notice the PR)

### What's Changed

* Bump dependabot/fetch-metadata from 1.6.0 to 2.0.0 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/12
* Bump aglipanci/laravel-pint-action from 2.3.1 to 2.4 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/13
* Bump dependabot/fetch-metadata from 2.0.0 to 2.1.0 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/15
* Bump dependabot/fetch-metadata from 2.1.0 to 2.2.0 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/16
* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/17
* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/18
* Laravel 12.x Compatibility by @laravel-shift in https://github.com/marvinosswald/filament-input-select-affix/pull/19

### New Contributors

* @laravel-shift made their first contribution in https://github.com/marvinosswald/filament-input-select-affix/pull/19

**Full Changelog**: https://github.com/marvinosswald/filament-input-select-affix/compare/0.2.0...0.3.0

## 0.2.0 - 2024-03-13

### What's Changed

* Bump ramsey/composer-install from 2 to 3 by @dependabot in https://github.com/marvinosswald/filament-input-select-affix/pull/10
* Laravel 11 support 🎉 by @adam-code-labx in https://github.com/marvinosswald/filament-input-select-affix/pull/11

### New Contributors

* @adam-code-labx made their first contribution in https://github.com/marvinosswald/filament-input-select-affix/pull/11

**Full Changelog**: https://github.com/marvinosswald/filament-input-select-affix/compare/0.1.2...0.2.0

## 0.1.2 - 2024-02-28

0.1.2

- fix select component state hydration, which allows setting a default value - issue #9

**Full Changelog**: https://github.com/marvinosswald/filament-input-select-affix/compare/0.1.1...0.1.2

## 0.1.1 - 2024-01-26

- remove `overflow-hidden` from input wrapper so `->native(false)` works as expected.

## 0.1.0 - 2023-11-21

initial release - not production tested yet
