<a href="https://github.com/bezhansalleh/filament-panel-switch" class="filament-hidden">

![Panel Switch](https://repository-images.githubusercontent.com/674460446/9c4530cf-420e-4745-a401-0be18d1dd09d "Panel Switch")
</a>

<p align="center">
    <a href="https://filamentphp.com/docs">
        <img alt="FILAMENT 4.x | 5.x" src="https://img.shields.io/badge/FILAMENT-4.x%20%7C%205.x-EBB304?style=for-the-badge">
    </a>
    <a href="https://packagist.org/packages/bezhansalleh/filament-panel-switch">
        <img alt="Packagist" src="https://img.shields.io/packagist/v/bezhansalleh/filament-panel-switch.svg?style=for-the-badge&logo=packagist">
    </a>
    <a href="https://github.com/bezhansalleh/filament-panel-switch/actions/workflows/run-tests.yml?query=branch%3Amain" class="filament-hidden">
        <img alt="Tests Passing" src="https://img.shields.io/github/actions/workflow/status/bezhansalleh/filament-panel-switch/run-tests.yml?style=for-the-badge&logo=github&label=tests">
    </a>
    <a href="https://github.com/bezhansalleh/filament-panel-switch/actions/workflows/fix-php-code-styling.yml?query=branch%3Amain" class="filament-hidden">
        <img alt="Code Style Passing" src="https://img.shields.io/github/actions/workflow/status/bezhansalleh/filament-panel-switch/fix-php-code-styling.yml?style=for-the-badge&logo=github&label=code%20style">
    </a>

<a href="https://packagist.org/packages/bezhansalleh/filament-panel-switch">
    <img alt="Downloads" src="https://img.shields.io/packagist/dt/bezhansalleh/filament-panel-switch.svg?style=for-the-badge" >
    </a>
</p>

# Panel Switch

Panel Switch lets your users move between the Filament panels they can access. It adds a button, called the trigger, to your panels. When a user clicks the trigger, the switcher shows the panels in a modal or a dropdown, and the user picks one to go there.

The trigger matches the place you put it. It looks like a topbar button in the topbar, a navigation item in the sidebar, and a menu item in the user menu.

![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/main/art/modern-icon-demo.gif?raw=true "Modern Icon Demo")
![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/main/art/modern-image-demo.gif?raw=true "Modern Image Demo")
![Demo](https://raw.githubusercontent.com/bezhanSalleh/filament-panel-switch/main/art/demo.gif?raw=true "Simple Demo")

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
<a href="#labels">Labels</a>
</li>
<li>
<a href="#icons">Icons</a>
</li>
<li>
<a href="#sort-order">Sort Order</a>
</li>
<li>
<a href="#modal">Modal</a>
</li>
<li>
<a href="#dropdown">Dropdown</a>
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
<a href="#testing">Testing</a>
</li>
<li>
<a href="#version-support">Version Support</a>
</li>
<li>
<a href="#contributing">Contributing</a>
</li>
<li>
<a href="#changelog">Changelog</a>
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

## Installation

Install the package with Composer:

```bash
composer require bezhansalleh/filament-panel-switch
```

> [!IMPORTANT]
> The package follows Filament's theming rules, so it needs a custom theme. Create one first if you don't have one yet.

Add the package views to your `theme.css` file:

```css
@source '../../../../vendor/bezhansalleh/filament-panel-switch/resources/views/**/*.blade.php';
```

Then build your theme:

```bash
npm run build
```

That's all you need. The switcher shows up as soon as the signed-in user can access two or more panels, and it opens a modal by default.

## Configuration

You may configure the switcher in the `boot` method of a service provider using the `configureUsing` method:

```php
use BezhanSalleh\PanelSwitch\PanelSwitch;

PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) {
    // ...
});
```

Every example below runs inside this closure.

Each method that accepts a value also accepts a closure that returns the value. The package runs the closure on every request, so the value may depend on the current panel or user. The `asImage` argument of the `icons` method is the only exception: it must be `true` or `false`.

### Panel Access

The switcher lists the panels the signed-in user can access. If your `User` model has a `canAccessPanel` method, the switcher only lists the panels that method allows. You don't need to configure anything.

You may choose which panels the switcher lists, and in what order, using the `panels` method:

```php
$panelSwitch->panels(['admin', 'dev', 'app']);
```

The package throws an `InvalidArgumentException` if you pass an id that doesn't belong to a registered panel.

You may also stop a user from switching without hiding the panels. Add a `canSwitchPanels` method to your `User` model. While it returns `false`, the switcher still lists the panels, but the user can't open them:

```php
public function canSwitchPanels(): bool
{
    return $this->hasVerifiedEmail();
}
```

If your `User` model has neither method, every signed-in user can switch between all panels.

### Labels

By default, each panel shows its id with the first letter in uppercase. You may set your own labels using the `labels` method. The array keys are panel ids:

```php
$panelSwitch->labels([
    'admin' => 'Admin Panel',
    'general_manager' => __('General Manager'),
]);
```

### Icons

You may give each panel an icon using the `icons` method. The array keys are panel ids. A value may be any icon that Filament accepts: the name of an icon from an installed [Blade Icons](https://blade-ui-kit.com/blade-icons) set, an icon enum case such as `Heroicon`, or an `Htmlable` object that holds an SVG:

```php
use Filament\Support\Icons\Heroicon;

$panelSwitch->icons([
    'admin' => Heroicon::OutlinedSquare2Stack,
    'app' => 'heroicon-o-star',
]);
```

To use images instead of icons, pass image URLs and set the `asImage` argument to `true`. Each URL must start with `http://` or `https://`:

```php
$panelSwitch->icons([
    'admin' => 'https://example.com/admin.jpg',
    'app' => 'https://example.com/app.jpg',
], asImage: true);
```

You may provide a second set of icons for dark mode using the `darkIcons` method. The switcher shows them when the dark theme is active:

```php
$panelSwitch->darkIcons([
    'admin' => 'heroicon-s-square-2-stack',
    'app' => 'heroicon-s-star',
]);
```

The `iconSize` method sets the size of the icons on [cards](#cards), in pixels. The default is `32`:

```php
$panelSwitch->iconSize(40);
```

Icons in the trigger, the dropdown, and the list keep Filament's default sizes.

### Sort Order

By default, the switcher lists the panels in the order you registered them, or in the order you passed to the `panels` method. You may sort them by id using the `sort` method:

```php
$panelSwitch->sort();       // admin, app, dev
$panelSwitch->sort('desc'); // dev, app, admin
```

### Modal

By default, the switcher opens a modal. You may change the modal using the `modal` method. Every argument is optional:

```php
use Filament\Support\Enums\SlideOverPosition;
use Filament\Support\Enums\Width;

$panelSwitch->modal(
    slideOver: true,
    slideOverPosition: SlideOverPosition::Start,
    width: Width::Medium,
    heading: 'Available Panels',
);
```

| Argument | Description |
|---|---|
| `slideOver` | Opens the modal as a slide-over from the side of the screen instead of in the center. |
| `slideOverPosition` | The side the slide-over opens from. The default is `SlideOverPosition::End`. |
| `width` | The width of the modal. Pass a Filament `Width` case or its value, such as `'md'`. The default is `md` for a slide-over and `screen` for a centered modal. |
| `heading` | The heading of the modal. The trigger uses it as its label too. The default is `Switch Panels`. |

### Dropdown

To open a dropdown instead of a modal, call the `dropdown` method:

```php
$panelSwitch->dropdown();
```

The dropdown opens toward the free space around the trigger: downward from the topbar, and upward from the bottom of the sidebar. You may choose the direction yourself by passing a `Placement`:

```php
use BezhanSalleh\PanelSwitch\Enums\Placement;

$panelSwitch->dropdown(placement: Placement::TopEnd);
```

### Items

Items are the panels that the modal or the dropdown shows. The modal has two item styles: `Cards` and `List`. By default, a centered modal uses `Cards` and a slide-over uses `List`. You may choose the style using the `itemStyle` method:

```php
use BezhanSalleh\PanelSwitch\Enums\ItemStyle;

$panelSwitch->itemStyle(ItemStyle::List);
```

If you need full control over the items, you may pass the name of a Blade view, or a `View` instance, instead. The package renders your view inside the modal or the dropdown, so you don't need to publish the package views:

```php
$panelSwitch->itemStyle('filament.panel-switch-items');
```

Your view receives the following variables:

| Variable | Description |
|---|---|
| `$panelSwitch` | The `PanelSwitch` instance. |
| `$panels` | The panels to show, as an array of panel id and URL. The URL is `null` while `canSwitchPanels` returns `false`. |
| `$currentPanel` | The current Filament panel. |
| `$labels` | The labels, keyed by panel id. |
| `$icons` | The icons, keyed by panel id. |
| `$darkIcons` | The dark mode icons, keyed by panel id. |
| `$iconSize` | The icon size in pixels. |
| `$isSlideOver` | Whether the modal is a slide-over. |
| `$surface` | Where the items render: `dropdown`, `modal`, or `slide-over`. |

### Cards

By default, a card is `9rem` wide and as tall as its content. You may set the size of the cards using the `card` method. Pass a CSS length as a string, or an integer for pixels:

```php
$panelSwitch->card(width: '10rem', height: '8rem');
```

### Trigger

The trigger is the button that opens the switcher. By default, it shows only an icon in the topbar, and an icon with a label everywhere else. You may change the trigger using the `trigger` method:

```php
use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use Filament\Support\Icons\Heroicon;

$panelSwitch->trigger(
    style: TriggerStyle::IconLabel,
    icon: Heroicon::OutlinedArrowsRightLeft,
    circular: true,
);
```

| Argument | Description |
|---|---|
| `style` | What the trigger shows: `TriggerStyle::Icon`, `TriggerStyle::IconLabel`, or `TriggerStyle::Label`. |
| `icon` | The icon of the trigger. It accepts the same values as the `icons` method. By default, the trigger shows the icon of the current panel, including its dark mode icon. |
| `circular` | Makes the trigger fully rounded when it sits in the topbar. |

The label of the trigger is the label of the current panel when the switcher opens a dropdown, and the modal heading when it opens a modal. A trigger that shows only an icon shows the label as a tooltip.

If you need full control over the trigger, you may pass the name of a Blade view, or a `View` instance, as the `style`. The package renders your view as the trigger and still opens the modal or the dropdown for you. Your view receives `$panelSwitch` and `$layout`. The `$layout` object describes where the trigger renders and what it should show, for example `$layout->renderContext`, `$layout->label`, and `$layout->icon`.

### Render Hook

The switcher places the trigger using a Filament [render hook](https://filamentphp.com/docs/4.x/advanced/render-hooks#available-render-hooks). By default, it uses `panels::global-search.before` when the panel has a topbar, and `panels::user-menu.before` when it doesn't. You may choose another hook using the `renderHook` method:

```php
$panelSwitch->renderHook('panels::sidebar.footer');
```

The trigger changes its look to match the hook. In the sidebar it renders as a navigation item, and in the user menu it renders as a menu item.

Your configuration applies to every panel, and panels can have different layouts. If the current panel can't show the hook you chose, the switcher uses the default hook, so the trigger never goes missing. This happens when you choose:

- a topbar hook on a panel without a topbar.
- a sidebar hook on a panel that uses top navigation.
- a `panels::sidebar.logo.*` hook on a panel with a topbar, because Filament then shows the logo in the topbar. Use `panels::topbar.logo.before` or `panels::topbar.logo.after` on those panels.

### Dev Tools

Dev tools let you try the options in your browser before you write any configuration. They add a small box to the corner of the page. In it, you may change the trigger, the render hook, the modal or dropdown, the items, and the cards, and see the result on the page. You may also turn the topbar and the top navigation of the panel on and off to check the trigger in each layout. The package keeps your choices in the session.

You may enable dev tools using the `devTools` method:

```php
$panelSwitch->devTools();
```

By default, the page reloads after each change. To make several changes first and apply them together with the **Apply** button, set the `live` argument to `false`:

```php
$panelSwitch->devTools(live: false);
```

Dev tools only show when your app runs in the `local` environment with `app.debug` turned on, so they never show in production. If one of your choices breaks the page, such as an icon name that doesn't exist, the package removes your choices and loads the page as usual.

### Full Example

The following example uses most of the options together:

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
        ->modal(
            slideOver: true,
            width: Width::Medium,
            heading: 'Available Panels',
        )
        ->itemStyle(ItemStyle::Cards)
        ->card(width: '10rem')
        ->iconSize(40)
        ->trigger(style: TriggerStyle::IconLabel, circular: true)
        ->renderHook('panels::sidebar.footer')
        ->devTools(live: false);
});
```

## Upgrading To 4.x

Version 4 changes how you choose between the modal and the dropdown. You now call `modal()` or `dropdown()` and pass the options you need. Version 4 removes the old methods, so replace them as follows:

| 3.x | 4.x |
|---|---|
| `->simple()` | `->dropdown()` |
| `->slideOver()` | `->modal(slideOver: true)` |
| `->modalWidth('sm')` | `->modal(width: 'sm')` |
| `->modalHeading('Available Panels')` | `->modal(heading: 'Available Panels')` |
| `->isSimple()` | `->isDropdown()` |
| `->isModalSlideOver()` | `->isSlideOver()` |

Version 4 also changes some behavior. Review the following after you upgrade:

- **The trigger matches its render hook.** The trigger now renders as a topbar button, a sidebar item, or a user menu item, depending on the hook. In 3.x, it always rendered the same button. If you styled the old trigger, check it after you upgrade.
- **A hook the panel can't show uses the default hook.** One example is a topbar hook on a panel without a topbar. In 3.x, the switcher did not show on that panel.
- **The icon size no longer sets the card size.** `iconSize()` now sets the exact size of the icon in pixels. In 3.x, the icon rendered at four times the value. Use `card()` to set the size of the cards.
- **You choose the item style.** By default, a slide-over uses `List` and a centered modal uses `Cards`, and `itemStyle()` changes either one. In 3.x, you could not change the style.
- **You no longer publish views to change the markup.** Pass your own view to `itemStyle()` or `trigger()` instead. Views you published in 3.x don't match the new markup, so delete them from `resources/views/vendor/filament-panel-switch`.

The `canAccessPanel` and `canSwitchPanels` methods on your `User` model work as before.

## Testing

You may run the tests using Composer:

```bash
composer test
```

## Version Support

Only the latest major plugin line receives active development. Older lines stay installable for legacy projects, but they have reached end of life and get no new features or fixes.

| Plugin | Filament | Status |
|---|---|---|
| **[`4.x`](https://github.com/bezhansalleh/filament-panel-switch/tree/main)** | [v4](https://filamentphp.com/docs/4.x/introduction/installation) & [v5](https://filamentphp.com/docs/5.x/introduction/installation) | **Active** — new features + bug fixes (lives on `main`) |
| [`3.x`](https://github.com/bezhansalleh/filament-panel-switch/tree/3.x) | [v4](https://filamentphp.com/docs/4.x/introduction/installation) & [v5](https://filamentphp.com/docs/5.x/introduction/installation) | End of life |
| [`2.x`](https://github.com/bezhansalleh/filament-panel-switch/tree/2.x) | [v4](https://filamentphp.com/docs/4.x/introduction/installation) & [v5](https://filamentphp.com/docs/5.x/introduction/installation) | End of life |
| [`1.x`](https://github.com/bezhansalleh/filament-panel-switch/tree/1.x) | [v3](https://filamentphp.com/docs/3.x/panels/installation) | End of life |

## Contributing

To work on the package, test your changes in a real Filament app:

1. Fork this repository to your GitHub account.
2. Create a Filament app on your machine.
3. Clone your fork into the root directory of the app.
4. In the `filament-panel-switch` directory, create a branch for your change, such as `fix/error-message`.

Then add the package to the `composer.json` file of the app:

```json
"require": {
    "bezhansalleh/filament-panel-switch": "dev-fix/error-message as main-dev"
},
"repositories": [
    {
        "type": "path",
        "url": "filament-panel-switch"
    }
]
```

Finally, run `composer update` in the app.

Before you open a pull request, run the checks in the package directory:

```bash
composer finalize
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) on how to report security vulnerabilities.

## Credits

- [Bezhan Salleh](https://github.com/bezhanSalleh)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
