# Panel Switch 4.x — API Plan

Clean slate for 4.x: no backwards compatibility with 3.x. The mode is declared by which
surface you configure — there is no mode setting, no `Display` enum, no `simple()`.

## The API

```php
PanelSwitch::make()
    // ── data ─────────────────────────────────────────────
    ->panels(['admin', 'app'])                    // restrict / order; null = all accessible
    ->labels(['admin' => 'Admin Panel'])
    ->icons(['admin' => 'heroicon-o-wrench-screwdriver'], asImage: false)
    ->darkIcons([...])
    ->sort('asc')                                 // 'asc' | 'desc' | null (registration order)

    // ── trigger ──────────────────────────────────────────
    ->trigger(style: TriggerStyle::IconLabel, circular: true)
    ->renderHook(PanelsRenderHook::SIDEBAR_FOOTER) // stays its own method — not folded into trigger()

    // ── surface (calling one of these IS choosing the mode; last call wins; default: modal) ──
    ->dropdown(placement: Placement::TopEnd)      // placement optional; position-aware auto
    // …or…
    ->modal(
        slideOver: true,                          // modal feature toggle
        slideOverPosition: SlideOverPosition::Start, // Filament enum; default End
        width: Width::Large,                      // auto: md slide-over / screen modal
        heading: 'Switch Panels',                 // also the modal-mode trigger label
    )

    // ── items ────────────────────────────────────────────
    ->itemStyle(ItemStyle::Cards)                 // enum | string | view — see below
    ->card(width: '10rem', height: '8rem')        // CSS lengths, int = px; cards only
    ->iconSize(40)                                // general icon knob; honored where custom sizing applies (cards)

    // ── dev ──────────────────────────────────────────────
    ->devTools(live: false);                      // named devTools — "panel" is this package's core noun
```

## Signatures

| Method | Signature | Notes |
|---|---|---|
| `panels()` | `array \| Closure \| null` | validated against registered panels |
| `labels()` | `array \| Closure` | |
| `icons()` | `array \| Closure`, `asImage: bool` | image values must be URLs |
| `darkIcons()` | `array \| Closure` | dual render only when differing from `icons()` |
| `sort()` | `string \| Closure \| null` | `'asc'` / `'desc'` |
| `trigger()` | `style: TriggerStyle \| string \| View \| Closure \| null`, `circular: bool \| Closure` | see custom rendering |
| `renderHook()` | `string \| Closure` | unset = topbar-aware auto |
| `dropdown()` | `placement: Placement \| string \| Closure \| null` | declares dropdown mode |
| `modal()` | `slideOver: bool \| Closure`, `width: Width \| string \| Closure \| null`, `heading: string \| Closure \| null` | declares modal mode |
| `itemStyle()` | `ItemStyle \| string \| View \| Closure \| null` | see custom rendering |
| `card()` | `width: string \| int \| Closure \| null`, `height: string \| int \| Closure \| null` | int → px; defaults `9rem` / auto (content-centered when height set) |
| `iconSize()` | `int \| Closure \| null` | default 32 |
| `devTools()` | `bool \| Closure`, `live: bool \| Closure` | local + debug gated |

All named arguments are optional and only touch what is passed; every setter and named argument
accepts a `Closure` (evaluated via Filament's `evaluate()`).

## Enums

- `TriggerStyle { Icon, IconLabel, Label }` — existing.
- `ItemStyle { Cards, List }` — existing.
- `Placement { TopStart, Top, TopEnd, BottomStart, Bottom, BottomEnd }` — **new**, replaces raw
  placement strings.
- `Filament\Support\Enums\Width` — reused for modal width.

No `Display` enum — mode is implied by `dropdown()` / `modal()`.

## Custom rendering (no view publishing)

Both `itemStyle(style:)` and `trigger(style:)` accept, beyond their enum:

- **enum-value string** (`'cards'`, `'icon-label'`, …) → resolved to the enum case;
- **any other string** → treated as a Blade view name;
- **`View` instance or `Closure`** → rendered as-is / invoked with the data contract.

Contracts (stable across releases — this is the supported extension point):

- **Items view/closure** receives: `$panelSwitch`, `$panels` (id ⇒ url, url `null` when switching
  is denied), `$currentPanel`, `$labels`, `$icons`, `$darkIcons`, `$iconSize`, `$isSlideOver`,
  `$surface` (`'dropdown' | 'modal' | 'slide-over'`). Built-in `Cards`/`List` apply to the modal
  surface; a custom view/closure replaces the items region of **any** surface, including the
  dropdown body.
- **Trigger view/closure** receives: `$layout` (the `TriggerLayout` DTO), `$panelSwitch`. The
  package still wraps it with the correct hook/teleport/placement wiring — only the shell markup
  is replaced.

## Removed from 3.x (clean slate)

`simple()`, `slideOver()`, `modalWidth()`, `modalHeading()` — replaced by `dropdown()` / `modal()`
named arguments. Branch-only `circular()`, `dropdownPlacement()` absorbed into `trigger()` /
`dropdown()`. `iconSize()` and `renderHook()` survive unchanged. The `canSwitchPanels()` /
`canAccessPanel()` user-model contract is untouched.

## Internals

- Internal mode state: `$isDropdownMode` bool (default `false` → modal) + modal options
  (slide-over, width, heading) + dropdown options (placement). Public getters: `isDropdown()`,
  `isModal()`, `isSlideOver()`, `getModalWidth()`, `getModalHeading()`, `getDropdownPlacement()`,
  `getItemStyle()` (resolved), `getItemsView()`, `getTriggerView()`, `getCardWidth()`,
  `getCardHeight()`.
- `TriggerLayout` DTO and `classifyHook()` unchanged.
- Card geometry applied as inline styles on the card element — consuming apps never need to
  recompile a theme for custom sizes.

## Control panel updates

- Override mapping moves to `dropdown()` / `modal()` / `trigger()` / `itemStyle()` / `card()`.
- UI unchanged in structure: Mode select (Dropdown / Modal) + Slide-over toggle (modal-only),
  Placement (dropdown-only), Width + Items (modal-only), Icon Size (cards-only).
- New: Card Width / Card Height inputs, enabled only when the resolved items are Cards.
- Custom views are a code-level feature; the control panel does not exercise them.

## Implementation order

1. Internal mode rework: `dropdown()` / `modal()`, `Placement` enum, removal of `simple()`,
   `slideOver()`, `modalWidth()`, `modalHeading()`, `dropdownPlacement()`, `circular()`; views and
   control panel switch to the new getters.
2. `trigger(style:, circular:)` with enum/string/view resolution.
3. `itemStyle(...)` with enum/string/view resolution + items view contract across surfaces.
4. `card(width:, height:)` geometry + vertical centering when height is set.
5. Control panel remap + Card Width/Height fields.
6. Playground sweep + docs + stepwise commits (short messages).

## Verification matrix (playground)

- Dropdown: auto placement per hook group, explicit `Placement` override.
- Modal: cards + list; slide-over: cards + list; width auto vs explicit (incl. `full`, `screen`).
- Card width/height combinations; iconSize independence from card box.
- Custom items view in dropdown and modal; custom trigger view in topbar and sidebar hooks.
- Trigger styles × circular across topbar / sidebar / user-menu hooks; RTL spot check.
