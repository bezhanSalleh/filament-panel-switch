<a href="https://github.com/bezhansalleh/filament-panel-switch" class="filament-hidden">

![Panel Switch](https://repository-images.githubusercontent.com/674460446/9c4530cf-420e-4745-a401-0be18d1dd09d "Panel Switch")
</a>

<p align="center">
    <a href="https://filamentphp.com/docs/4.x/introduction/overview">
        <img alt="FILAMENT 4.x" src="https://img.shields.io/badge/FILAMENT-4.x-EBB304?style=for-the-badge">
    </a>
    <a href="https://filamentphp.com/docs/5.x/introduction/overview">
        <img alt="FILAMENT 5.x" src="https://img.shields.io/badge/FILAMENT-5.x-EBB304?style=for-the-badge">
    </a>
    <a href="https://packagist.org/packages/bezhansalleh/filament-panel-switch">
        <img alt="Packagist" src="https://img.shields.io/packagist/v/bezhansalleh/filament-panel-switch.svg?style=for-the-badge&logo=packagist">
    </a>
    <a href="https://github.com/bezhansalleh/filament-panel-switch/actions?query=workflow%3A"fix+php+code+styling"+branch%3A3.x" class="filament-hidden">
        <img alt="Code Style Passing" src="https://img.shields.io/github/actions/workflow/status/bezhansalleh/filament-panel-switch/fix-php-code-styling.yml?style=for-the-badge&logo=github&label=code%20style">
    </a>

<a href="https://packagist.org/packages/bezhansalleh/filament-panel-switch">
    <img alt="Downloads" src="https://img.shields.io/packagist/dt/bezhansalleh/filament-panel-switch.svg?style=for-the-badge" >
    </a>
</p>

# Panel Switch

Panel Switch adds a switcher to your Filament app that lets users move between panels. The switcher renders a trigger where you place it, and the trigger opens either a dropdown or a modal that lists the panels the user can access. The trigger blends in wherever it lands — it renders as a native topbar button, sidebar item, or user-menu entry depending on the render hook you choose.

![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/master/art/modern-icon-demo.gif?raw=true "Modern Icon Demo")
![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/master/art/modern-image-demo.gif?raw=true "Modern Image Demo")
![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/master/art/demo.gif?raw=true "Simple Demo")

<h2 class="filament-hidden">Table Of Contents</h2>
<ul class="filament-hidden">
<li>
<a href="#panel-switch">Panel Switch</a>
<ul>
<li>
<a href="#installation">Installation</a>
</li>
<li>
<a href="#configuration">Configuration</a>
<ul>
<li>
<a href="#panel-access">Panel Access</a>
</li>
<li>
<a href="#dropdown">Dropdown</a>
</li>
<li>
<a href="#modal">Modal</a>
</li>
<li>
<a href="#items">Items</a>
</li>
<li>
<a href="#cards">Cards</a>
</li>
<li>
<a href="#trigger">Trigger</a>
</li>
<li>
<a href="#render-hook">Render Hook</a>
</li>
<li>
<a href="#labels">Labels</a>
</li>
<li>
<a href="#icons">Icons</a>
</li>
<li>
<a href="#sort-order">Sort Order</a>
</li>
<li>
<a href="#dev-tools">Dev Tools</a>
</li>
<li>
<a href="#full-example">Full Example</a>
</li>
</ul>
</li>
<li>
<a href="#upgrading-to-4x">Upgrading To 4.x</a>
</li>
<li>
<a href="#changelog">Changelog</a>
</li>
<li>
<a href="#contributing">Contributing</a>
</li>
<li>
<a href="#security-vulnerabilities">Security Vulnerabilities</a>
</li>
<li>
<a href="#credits">Credits</a>
</li>
<li>
<a href="#license">License</a>
</li>
</ul>
</li>
</ul>

#### Compatibility

| Package Version | Filament Version |
|----------------|---------------------|
| [1.x](https://github.com/bezhanSalleh/filament-panel-switch/tree/1.x) | [3.x](https://filamentphp.com/docs/3.x/panels/installation) |
| [2.x](https://github.com/bezhanSalleh/filament-panel-switch/tree/2.x) | [4.x](https://filamentphp.com/docs/4.x/introduction/overview) & [5.x](https://filamentphp.com/docs/5.x/introduction/overview) |
| [3.x](https://github.com/bezhanSalleh/filament-panel-switch/tree/3.x) | [4.x](https://filamentphp.com/docs/4.x/introduction/overview) & [5.x](https://filamentphp.com/docs/5.x/introduction/overview) |
| 4.x - current | [4.x](https://filamentphp.com/docs/4.x/introduction/overview) & [5.x](https://filamentphp.com/docs/5.x/introduction/overview) |

## Installation

Install the package via composer:

```bash
composer require bezhansalleh/filament-panel-switch
```

> [!IMPORTANT]
> The package follows Filament's theming rules. Create a custom theme if you haven't already, then add this line to your `theme.css` file:

```css
@source '../../../../vendor/bezhansalleh/filament-panel-switch/resources/views/**/*.blade.php';
```

Build your theme:

```bash
npm run build
```

---

The switcher works out of the box: it appears as soon as the authenticated user can access two or more panels, and opens a modal by default. Everything beyond that is configuration.

## Configuration

Configure the switcher with the `configureUsing` method in a service provider's `boot` method:

```php
use BezhanSalleh\PanelSwitch\PanelSwitch;

PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) {
    // ...
});
```

### Panel Access

The switcher appears when the authenticated user can access two or more panels. It reads access from the `canAccessPanel()` method on your `User` model and hides every panel that method rejects — no extra configuration needed.

To narrow or reorder the list further, pass panel ids to `panels()`:

```php
$panelSwitch->panels(['admin', 'dev', 'app']);
```

`panels()` also accepts a closure that returns panel ids, which lets you build the list at runtime. The package validates every id and throws an `InvalidArgumentException` for ids that don't match a registered panel.

Beyond per-panel access, you can gate the act of switching itself. Define `canSwitchPanels()` on your `User` model and the switcher keeps listing the panels but drops their links while the method returns `false`:

```php
public function canSwitchPanels(): bool
{
    return $this->hasVerifiedEmail();
}
```

The two gates compose: `canAccessPanel()` decides which panels appear, `canSwitchPanels()` decides whether the user may navigate to any of them. When you skip both methods, every authenticated user can switch freely.

### Dropdown

Call `dropdown()` to present the switcher as a dropdown. The dropdown opens in a direction that matches where the trigger sits — downward from the topbar, upward from the sidebar footer. Pass a `Placement` to override that:

```php
use BezhanSalleh\PanelSwitch\Enums\Placement;

$panelSwitch->dropdown();
// or
$panelSwitch->dropdown(placement: Placement::TopEnd);
```

### Modal

The switcher opens a modal by default; call `modal()` to configure it. Every argument is optional and only changes what you pass:

```php
use Filament\Support\Enums\SlideOverPosition;
use Filament\Support\Enums\Width;

$panelSwitch->modal(
    slideOver: true,                             // slide in from the edge instead of centering
    slideOverPosition: SlideOverPosition::Start, // which edge the slide-over enters from
    width: Width::Medium,                        // any Filament Width; also accepts strings like 'md'
    heading: 'Available Panels',                 // modal heading, and the trigger label in modal mode
);
```

When you skip `width`, the slide-over uses `md` and the centered modal uses `screen`.

### Items

Items are the entries inside the dropdown or modal. The modal renders them in one of two built-in styles — `Cards` or `List` — and picks `Cards` for the centered modal and `List` for the slide-over when you don't choose:

```php
use BezhanSalleh\PanelSwitch\Enums\ItemStyle;

$panelSwitch->itemStyle(ItemStyle::List);
```

To take over the items markup entirely, pass a view name or a `View` instance instead. Your view replaces the items of whichever presentation is active — including the dropdown — while the trigger and the surrounding chrome stay with the package, so you don't need to publish anything:

```php
$panelSwitch->itemStyle('filament.panel-switch-items');
```

Your view receives `$panelSwitch`, `$panels` (panel id ⇒ url, where the url is `null` while `canSwitchPanels()` denies switching), `$currentPanel`, `$labels`, `$icons`, `$darkIcons`, `$iconSize`, `$isSlideOver`, and `$surface` (`'dropdown'`, `'modal'`, or `'slide-over'`).

### Cards

Cards keep a fixed footprint, so a small modal holds them without overflow and a large one lines them up in tidy rows. Set their geometry with CSS lengths — integers mean pixels:

```php
$panelSwitch->card(width: '10rem', height: '8rem');
```

When you skip `width` the cards use `9rem`; when you skip `height` they grow with their content.

### Trigger

The trigger is the button that opens the switcher. It styles itself by location: an icon button in the topbar, an icon with a label everywhere else. Choose a style yourself with `trigger()`, give the trigger its own icon with `icon`, and round it with `circular`:

```php
use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use Filament\Support\Icons\Heroicon;

$panelSwitch->trigger(
    style: TriggerStyle::IconLabel,
    icon: Heroicon::OutlinedArrowsRightLeft,
    circular: true,
);
```

When you skip `icon`, the trigger shows the current panel's icon — including its dark-mode variant from `darkIcons()`. The `icon` value follows the same icon contract as `icons()`.

Like `itemStyle()`, the `style` argument also accepts a view name or `View` instance. Your view replaces the trigger markup while the package keeps the render-hook wiring, teleporting, and dropdown placement. It receives `$panelSwitch` and `$layout`, a value object describing where the trigger rendered and how it should present itself.

### Render Hook

The trigger renders through a Filament [render hook](https://filamentphp.com/docs/4.x/advanced/render-hooks#available-render-hooks). By default it picks `panels::global-search.before` when the panel has a topbar and `panels::user-menu.before` when it doesn't. Point it anywhere else with `renderHook()`:

```php
$panelSwitch->renderHook('panels::sidebar.footer');
```

Wherever the hook lands, the trigger adopts the native structure of that region — a sidebar hook produces a real sidebar item, a user-menu hook produces a real user-menu entry — so it never breaks the layout around it.

One configuration serves every panel, so a hook can point at a region the current panel doesn't show: a topbar hook on a panel without a topbar, a sidebar hook on a panel with top navigation, or a `panels::sidebar.logo.*` hook on a panel whose topbar carries the logo. The trigger then falls back to the default hook instead of disappearing.

### Labels

Give each panel a label. Keys are panel ids; values are strings or translatable strings:

```php
$panelSwitch->labels([
    'admin' => 'Custom Admin Label',
    'general_manager' => __('General Manager'),
]);
```

### Icons

Give each panel an icon. Keys are panel ids, and values follow Filament's icon contract: an icon name from any registered [blade-icons](https://blade-ui-kit.com/blade-icons) set, a backed enum case such as `Heroicon`, or an `Htmlable` SVG:

```php
use Filament\Support\Icons\Heroicon;

$panelSwitch->icons([
    'admin' => Heroicon::OutlinedSquare2Stack,
    'app' => 'heroicon-o-star', // any registered icon set works, e.g. 'tabler-star'
]);
```

Pass image URLs and set `asImage: true` to use images instead:

```php
$panelSwitch->icons([
    'admin' => 'https://example.com/admin.jpg',
    'app' => 'https://example.com/app.jpg',
], asImage: true);
```

Provide dark-mode variants with `darkIcons()`; the switcher swaps them in automatically when the theme is dark:

```php
$panelSwitch->darkIcons([
    'admin' => 'heroicon-s-square-2-stack',
    'app' => 'heroicon-s-star',
]);
```

Set the icon size in pixels with `iconSize()` (default `32`). The size applies inside cards; the trigger, the dropdown, and list items keep Filament's native sizing so they blend in:

```php
$panelSwitch->iconSize(40);
```

### Sort Order

Panels list in registration order, or in the order you pass to `panels()`. Call `sort()` to sort them alphabetically by id:

```php
$panelSwitch
    ->panels(['admin', 'dev', 'app'])
    ->sort();         // ascending: ['admin', 'app', 'dev']
    // ->sort('desc') // descending: ['dev', 'app', 'admin']
```

### Dev Tools

The package ships a dev-only configurator: a docked card that previews every option live — mode, trigger style, render hook, items, card geometry — and stores your choices in the session, so you can find the right combination before writing any configuration:

```php
$panelSwitch->devTools();
// or, to batch changes behind an Apply button instead of reloading per change:
$panelSwitch->devTools(live: false);
```

Dev tools only render when the app environment is `local` and `app.debug` is on — they never reach production.

### Full Example

```php
use BezhanSalleh\PanelSwitch\Enums\ItemStyle;
use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Filament\Support\Enums\Width;

PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) {
    $panelSwitch
        ->panels(['admin', 'app', 'dev'])
        ->labels([
            'admin' => 'Admin Panel',
            'app' => 'SaaS Application',
        ])
        ->icons([
            'admin' => 'heroicon-o-square-2-stack',
            'app' => 'heroicon-o-star',
        ])
        ->darkIcons([
            'admin' => 'heroicon-s-square-2-stack',
            'app' => 'heroicon-s-star',
        ])
        ->sort()
        ->trigger(style: TriggerStyle::IconLabel, circular: true)
        ->renderHook('panels::sidebar.footer')
        ->modal(
            slideOver: true,
            width: Width::Medium,
            heading: 'Available Panels',
        )
        ->itemStyle(ItemStyle::Cards)
        ->card(width: '10rem')
        ->iconSize(40)
        ->devTools(live: false);
});
```

### Testing

```bash
composer test
```

## Upgrading To 4.x

Version 4 replaces the mode flags with surface methods: you now declare the presentation you want by configuring it. The old methods are removed, so update your configuration when you upgrade:

| 3.x | 4.x |
|---|---|
| `->simple()` | `->dropdown()` |
| `->slideOver()` | `->modal(slideOver: true)` |
| `->modalWidth('sm')` | `->modal(width: 'sm')` or `->modal(width: Width::Small)` |
| `->modalHeading('Available Panels')` | `->modal(heading: 'Available Panels')` |
| `->iconSize(32)` — rendered at 4× the value (128px) | `->iconSize(32)` — rendered at exactly 32px; size cards with `->card()` |

Behavior changes to review:

- **The trigger adapts to its render hook.** The same `renderHook()` call now produces a native topbar button, sidebar item, or user-menu entry depending on the hook, instead of one fixed button. If you relied on the old markup, check your hook's result after upgrading.
- **Cards no longer scale with the icon.** `iconSize()` sizes only the icon; set the card footprint with `card(width:, height:)`.
- **Item style is yours to choose.** The slide-over defaults to `List` and the centered modal to `Cards`, and `itemStyle()` overrides either — in 3.x the variant dictated the style.
- **Custom markup no longer requires publishing views.** Pass a view to `itemStyle()` or `trigger()` instead; published 3.x views won't match the new structure.

The `canAccessPanel()` / `canSwitchPanels()` contract on your `User` model is unchanged.

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

If you want to contribute to this package, you may want to test it in a real Filament project:

* Fork this repository to your GitHub account.
* Create a Filament app locally.
* Clone your fork in your Filament app's root directory.
* In the `/filament-panel-switch` directory, create a branch for your fix, e.g. `fix/error-message.`

Install the package in your app's `composer.json`:

```php
"require": {
    "bezhansalleh/filament-panel-switch": "dev-fix/error-message as main-dev",
},
"repositories": [
    {
        "type": "path",
        "url": "filament-panel-switch"
    }
]
```

Now, run `composer update`.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Bezhan Salleh](https://github.com/bezhanSalleh)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
