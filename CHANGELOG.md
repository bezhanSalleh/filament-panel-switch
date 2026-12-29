# Changelog

All notable changes to `filament-panel-switch` will be documented in this file.

## 4.0.1 - 2026-12-29

### What's Changed

- Fixes an "Undefined array key" error when `panels()` lists a panel the current user cannot access. The switcher now leaves that panel out. Reported by @pintend in #68.

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/4.0.0...4.0.1

## 4.0.0 - 2026-12-29

### What's Changed

#### The trigger matches its render hook

The trigger now renders as a topbar button, a sidebar item, or a user menu item, depending on the render hook. If the current panel can't show the hook you chose, the switcher uses the default hook, so the trigger never goes missing.

#### New API for the modal and the dropdown

- `dropdown()` and `modal()` replace `simple()`, `slideOver()`, `modalWidth()` and `modalHeading()`
- `trigger(style:, icon:, circular:)` sets what the trigger shows and gives it its own icon
- `itemStyle()` chooses between cards and a list
- `card(width:, height:)` sets the size of the cards
- `trigger()` and `itemStyle()` accept your own Blade view, so you no longer publish views
- Every option accepts a closure

#### Dev tools

`devTools()` adds a box to the page where you can try every option in the browser before you write any configuration. It only shows in the `local` environment with `app.debug` on.

#### Other changes

- Icons accept any Filament icon: a name, an enum case, or an `Htmlable`
- `iconSize()` now sets the exact icon size in pixels
- Adds tests, PHPStan and Rector, and runs them in CI
- Bump dependabot/fetch-metadata from 2.5.0 to 3.1.0 by @dependabot\[bot\] in #63 and #65
- Bump actions/checkout from 6 to 7 by @dependabot\[bot\] in #66

#### Upgrading

This release has breaking changes. See [Upgrading To 4.x](https://github.com/bezhanSalleh/filament-panel-switch#upgrading-to-4x) in the README.

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/3.1.0...4.0.0

## 3.1.0 - 2026-03-29

### What's Changed

* Adds Laravel 13 Support by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/62

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/3.0.0...3.1.0

## 3.0.0 - 2026-02-08

### What's Changed

##### Enhances Panel access, adds dark icons support and removes deprecated APIs

- Adds darkIcons() configuration for theme-aware panel icons - idea by StanMenten99
- Components refactored and optimized to eliminate duplication
- Enhanced and refactored panel access filtering into getPanels() via new canUserAccessPanel() method - idea by Yismen
- Removed
  - excludes()
  - visible()
  - and canSwitchPanels()
  

* 3.x by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/60

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/2.1.0...3.0.0

## 2.1.0 - 2026-01-19

### What's Changed

* Bump dependabot/fetch-metadata from 2.4.0 to 2.5.0 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/55
* fixed and improved by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/56
* Bump actions/checkout from 5 to 6 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/53
* Bump stefanzweifel/git-auto-commit-action from 6 to 7 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/52

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/2.0.0...2.1.0

## 2.0.0 - 2025-08-19

### What's Changed

* Add support for Filament 4
* Bump aglipanci/laravel-pint-action from 2.5 to 2.6 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/47
* Bump stefanzweifel/git-auto-commit-action from 5 to 6 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/45
* Bump actions/checkout from 4 to 5 by @dependabot\[bot\] in https://github.com/bezhanSalleh/filament-panel-switch/pull/49

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.1.1...2.0.0

## 1.1.1 - 2025-05-14

### What's Changed

* Fix bug where path starts with / by @pelmered in https://github.com/bezhanSalleh/filament-panel-switch/pull/44

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.1.0...1.1.1

## 1.1.0 - 2025-05-12

### What's Changed

* Bump dependabot/fetch-metadata from 2.2.0 to 2.3.0 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/39
* Bump aglipanci/laravel-pint-action from 2.4 to 2.5 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/40
* Bump dependabot/fetch-metadata from 2.3.0 to 2.4.0 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/42
* Change button label to match modal heading dynamic behaviour by @ryanmortier in https://github.com/bezhanSalleh/filament-panel-switch/pull/37
* Fix: Custom panel domains does not work. by @pelmered in https://github.com/bezhanSalleh/filament-panel-switch/pull/41

### New Contributors

* @ryanmortier made their first contribution in https://github.com/bezhanSalleh/filament-panel-switch/pull/37
* @pelmered made their first contribution in https://github.com/bezhanSalleh/filament-panel-switch/pull/41

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.7...1.1.0

## 1.0.7 - 2024-10-10

### What's Changed

* \[Fix\] Switching between tenant aware panel and normal panel by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/34
* \[Feature&deprecation\] `panels()` and `sort()` deprecated `excludes()` by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/35

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.6...1.0.7

## 1.0.6 - 2024-08-07

### What's Changed

* Bump aglipanci/laravel-pint-action from 2.3.1 to 2.4 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/24
* Use Filament Panel Urls by @gchaumont in https://github.com/bezhanSalleh/filament-panel-switch/pull/21
* Bump dependabot/fetch-metadata from 1.6.0 to 2.2.0 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/27

### New Contributors

* @gchaumont made their first contribution in https://github.com/bezhanSalleh/filament-panel-switch/pull/21

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.5...1.0.6

## 1.0.5 - 2024-01-12

### What's Changed

* Bump actions/checkout from 3 to 4 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/17
* Bump aglipanci/laravel-pint-action from 2.3.0 to 2.3.1 by @dependabot in https://github.com/bezhanSalleh/filament-panel-switch/pull/18
* fix configurable trait usage by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/20

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.4...1.0.5

## 1.0.4 - 2023-11-18

### What's Changed

- Fix: Modal Trigger Issue with Top Navigation Enabled by @andrewdwallo in https://github.com/bezhanSalleh/filament-panel-switch/pull/16

### New Contributors

- @andrewdwallo made their first contribution in https://github.com/bezhanSalleh/filament-panel-switch/pull/16

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.3...1.0.4

## 1.0.3 - 2023-11-18

### What's Changed

- \[Feature\] Handle Panel Domains by @bezhanSalleh in https://github.com/bezhanSalleh/filament-panel-switch/pull/15

**Full Changelog**: https://github.com/bezhanSalleh/filament-panel-switch/compare/1.0.2...1.0.3

## 1.0.0 - 202X-XX-XX

- initial release
