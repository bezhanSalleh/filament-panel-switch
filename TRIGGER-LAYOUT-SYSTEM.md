# Trigger Layout System

Extracted from `bezhansalleh/language-switch` (sister package). This documents the *wiring* — how that package decides where its trigger renders, what shell the trigger uses, and which surface (dropdown/modal) opens — as a standalone system, independent of locales. Nothing here is applied to panel-switch yet; it is the reference design for doing so.

## The core idea

One component, rendered through a single Filament render hook, that **adapts its entire visual identity to where it landed**. The pipeline is:

```
config (fluent API) ──┐
                      ├─► classifyHook() ──► TriggerLayout (readonly DTO) ──► Blade views
panel state ──────────┘      (pure decision table)                             (dumb renderers)
```

All decisions are made in PHP; the Blade layer only reads `TriggerLayout` properties. No view ever calls `filament()` or inspects hooks itself.

## 1. Hook resolution (where do we render?)

`boot()` registers exactly one render hook, resolved in priority order:

1. **User-supplied hook** — `renderHook('...')`.
2. **Outside-panel hook** — when `visible(outsidePanels: true)` and the current route matches `outsidePanelRoutes()` (defaults: `auth.login`, `auth.profile`, `auth.register`; profile is dropped unless the panel's profile page is "simple"). The hook is *derived from desired placement*, not hardcoded:
   - `Pinned` mode (position: fixed) → `BODY_START` / `BODY_END` — direct body children are the reliable containing block for `fixed`.
   - `Static`/`Relative` (in document flow) → `SIMPLE_LAYOUT_START` / `SIMPLE_LAYOUT_END` — anchored inside `.fi-simple-layout` so they share the viewport with the auth card.
   - Special case: `Pinned + TopEnd` while authenticated with a user menu → docks into `USER_MENU_BEFORE` to avoid colliding with `.fi-simple-layout-header` (also anchored top-0 end-0).
3. **Topbar-aware default** — `hasTopbar() ? GLOBAL_SEARCH_AFTER : SIDEBAR_LOGO_AFTER`.

> Panel-switch today does a simpler version of step 3: `hasTopbar() ? GLOBAL_SEARCH_BEFORE : USER_MENU_BEFORE`.

## 2. `classifyHook()` — the decision table

A pure function `(hook, hasTopbar, isOutsidePanel) → classification` that maps *any* hook the user might pick onto one of four **render contexts**, plus layout hints:

| Hook group | Hooks | Context |
|---|---|---|
| Sidebar logo | `SIDEBAR_LOGO_BEFORE/AFTER` | `topbar` (styled like a topbar button, physically in sidebar header) |
| Sidebar body | `SIDEBAR_START`, `SIDEBAR_NAV_START/END`, `SIDEBAR_FOOTER` | `sidebar` |
| User-menu outer | `USER_MENU_BEFORE/AFTER` | `topbar` if panel has a topbar, else `sidebar` (in topbar-less panels the user menu lives in the sidebar) |
| User-menu profile | `USER_MENU_PROFILE_BEFORE/AFTER` | `user-menu` (renders *inside* the open dropdown) |
| Body / simple layout | `BODY_START/END`, `SIMPLE_LAYOUT_START/END` | `outside-panel` (only when outside-panel visibility is on) |
| Anything else | — | `topbar` |

Alongside the context, the classification returns:

- **`inSidebar`** — physically inside the sidebar DOM (sidebar logo + sidebar body hooks, plus user-menu hooks when there's no topbar). Drives `shouldTeleport = !inSidebar`: dropdowns teleport to body *except* in the sidebar, where teleporting would detach them on scroll.
- **`placement`** — dropdown panel placement: `top-end` for sidebar context (opens upward, sidebar footer area), `top-end` for outside-panel bottom hooks, `bottom-end` everywhere else. A user-set `dropdownPlacement()` always overrides this.
- **`spacingKey`** — per-hook margin corrections so the trigger aligns optically with its neighbors: `sidebar-nav → -mx-2`, `topbar-edge → mx-2`, `user-menu-before → -me-2`, `user-menu-after → -ms-2` (the last two only when a topbar exists).
- **`sidebarVariant`** — within the `sidebar` context, whether the trigger dresses as a `nav-item` (mimics `.fi-sidebar-item-btn`) or a `footer-item` (mimics `.fi-sidebar-database-notifications-btn`, used for the user-menu-outer hooks).
- **`hideWhenCollapsed`** — true only for sidebar-logo hooks; combined with `isSidebarCollapsibleOnDesktop()` it produces `x-show="$store.sidebar.isOpen" x-cloak` so the trigger disappears when the sidebar collapses to icon rail.

## 3. `TriggerLayout` — the readonly DTO

Everything the views need, computed once in `getTriggerLayout()`:

```php
final readonly class TriggerLayout {
    public string $renderContext;          // 'topbar' | 'sidebar' | 'user-menu' | 'outside-panel'
    public bool $isPhysicallyInSidebar;
    public bool $hasTopbar;
    public bool $shouldTeleport;           // !inSidebar
    public string $placement;              // dropdown panel placement
    public string $spacingKey;             // optical margin correction
    public string $triggerShell;           // 'button' | 'dropdown-list-item' (user-menu context)
    public ?string $sidebarVariant;        // 'nav-item' | 'footer-item' | null
    public TriggerStyle $triggerStyle;     // resolved style enum
    public bool $hasLabel;                 // derived from style
    public bool $hasVisual;                // derived from style
    public string $contentType;            // 'icon' | 'avatar' | 'flag' | 'label'
    public bool $isCircular;
    public bool $shouldHideWhenCollapsed;
    // ...current-item display data (label, visual, icon)
    public ?Placement $outsidePanelPlacement;      // only in outside-panel context
    public ?PlacementMode $outsidePanelPlacementMode;
}
```

The DTO is the *entire* contract between the PHP layer and the views. This is the piece most worth stealing: panel-switch currently passes ~12 loose variables into its view and re-derives panel state inside Blade.

## 4. Trigger style resolution (what does the button look like?)

`TriggerStyle` enum: `Icon`, `IconLabel`, `Avatar`, `AvatarLabel`, `Flag`, `FlagLabel`, `Label` — with helpers `hasLabel()`, `hasVisual()`, and `visual()` (collapses to the content type: icon/avatar/flag/label).

If the user didn't set one, the default is **context-sensitive**:

- `topbar` context → compact: `Flag` if flags are configured, else `Icon`.
- everywhere else → `IconLabel` (sidebar/nav placements need a label to look native).

### The trigger view (single file, shell-switched)

- **`triggerShell === 'dropdown-list-item'`** (user-menu context): renders as a native `<x-filament::dropdown.list.item>` (with `:image`/`:icon`) so it's indistinguishable from other user-menu entries.
- **`button` shell**, styled by context:
  - `topbar`: `h-9` chip, `bg-gray-100 dark:bg-gray-800`, `w-9 justify-center` when icon-only / `px-3` with label, `rounded-full` vs `rounded-lg` via `circular()`.
  - `outside-panel`: same chip geometry but floating card treatment — `bg-white dark:bg-gray-900 shadow ring-1 ring-gray-950/5 dark:ring-white/10`.
  - `sidebar` + `nav-item` variant: `.fi-sidebar-item-btn` classes + `generate_icon_html(..., class: 'fi-sidebar-item-icon', size: Large)` + `.fi-sidebar-item-label` — a pixel-perfect fake nav item.
  - `sidebar` + `footer-item` variant: `.fi-sidebar-database-notifications-btn` classes — mimics Filament's own sidebar footer button.
- Label-less triggers get an `x-tooltip` with the current label; sidebar labels get `x-show="$store.sidebar.isOpen"`.

## 5. Display surface (what opens on click?)

`DisplayMode` enum: `Dropdown` (default) or `Modal`.

- **Dropdown** — `<x-filament::dropdown>` fed by the DTO: `:teleport="$layout->shouldTeleport"`, `:placement="$layout->placement"`, spacing-key margin classes, `max-height`, and `[&_.fi-dropdown-panel]:w-fit` when items are compact.
- **Modal** — trigger dispatches `open-modal`; `<x-filament::modal>` with configurable heading/width/icon/slide-over (slide-over also forces `sticky-header`). Same as panel-switch's modal path today.

Both surfaces include the *same* item list partial — the list branches on `isModal` for card style vs `<x-filament::dropdown.list>` rows.

### Item styles

`ItemStyle` enum: `FlagWithLabel`, `FlagOnly`, `AvatarWithLabel`, `AvatarOnly`, `LabelOnly` (helpers: `hasLabel()`, `hasVisual()`, `isCompact()`). Defaults to flag-based when flags are configured, else avatar-based. Three item renderings in one component:

1. **Modal + compact + flag** — radio-group showcase card: large flag image, floating check badge (`absolute -top-1.5 -end-1.5`) on the active item, tooltip for the label.
2. **Modal (non-compact)** — radio card: ring/bg tint for active (`ring-primary-500/20 bg-primary-50`), check-circle icon top-end, hover elevates ring toward primary.
3. **Dropdown row** — `.fi-dropdown-list-item` with primary tint + trailing check-circle when active; compact rows collapse to just the visual with tooltip.

Active items are `pointer-events-none` (can't re-select current). Grid columns are configurable; compact grids use `auto-fit, minmax(5rem, 1fr)`.

### Outside-panel wrapper

In `outside-panel` context, the surface gets a positioning wrapper driven by `Placement` (6 positions: top/bottom × start/center/end) and `PlacementMode`:

- `Pinned` → `fixed z-40` + corner classes (`top-0 end-0`, `left-1/2 -translate-x-1/2` for centers, …).
- `Static`/`Relative` → in-flow `w-fit`, aligned with `mx-auto` (center) / `ms-auto` (end); mode picked the anchor hook already (§1).

## 6. Visibility gating

Rendering is skipped entirely (hook returns early in `boot()`) unless: inside-panel visibility is on **and** there's more than one option **and** the current panel isn't excluded (`excludes(['admin'])`). Outside-panel visibility additionally requires a route-name match. Panel-switch's analogue is `isVisible()` (≥ 2 accessible panels) — but it checks inside the hook closure, while language-switch checks before registering the hook at all.

## What this means for panel-switch (not yet applied)

The mapping is nearly 1:1 — replace "locale" with "panel":

| language-switch | panel-switch equivalent |
|---|---|
| locales | panels (already filtered by `canAccessPanel`) |
| flags / avatars | icons / darkIcons (image or Blade icon) |
| `TriggerStyle` (7 styles) | replaces the `simple()` + `$hasTopbar` branching |
| `classifyHook()` + `TriggerLayout` | replaces the 12 loose view variables + in-Blade `hasTopbar` logic |
| `DisplayMode::Dropdown/Modal` | `simple()` (dropdown) vs default (modal) — becomes an enum |
| `ItemStyle` + 3 item renderings | `panel-list` / dropdown-list branches |
| outside-panel Placement/PlacementMode | new capability (e.g. switcher on login pages) |

Differences to preserve: panel items navigate (`<a href>`), not `wire:click` — panel-switch needs **no Livewire component** since switching is a full navigation; the dark-icon light/dark pair (Alpine `isDark` getter with two `x-show` elements) has no language-switch counterpart and stays.

## Implementation notes (feature/trigger-layout-system branch)

The system above is now implemented in panel-switch (`Enums/TriggerStyle`, `TriggerLayout`, `Concerns/HasTriggerLayout`, `components/trigger.blade.php`), with these decisions:

- **Display model** — display is binary: dropdown (`simple()`) or modal. `slideOver()` is a *feature toggle of the modal*, irrelevant in dropdown mode. Content style is decoupled via `itemStyle(ItemStyle::Cards|List)` — either style works in either modal variant; unset defaults to `List` for slide-over, `Cards` for the centered modal. Cards have a fixed footprint (`w-36`); `iconSize()` scales only the icon inside them.
- **Modal width** — `modalWidth()` accepts Filament's `Width` enum or a string (strings are coerced via `Width::tryFrom`). Unset width defaults per variant in the view: `Width::Medium` for slide-over, `Width::Screen` for the centered modal.
- **Placement math** — sidebar hooks near the top (`SIDEBAR_START`, `SIDEBAR_NAV_START`) drop down (`bottom-end`); footer-area hooks (`SIDEBAR_NAV_END`, `SIDEBAR_FOOTER`, user-menu hooks without topbar) open upward (`top-end`); everything else `bottom-end`. `dropdownPlacement()` overrides all of it.
- **RTL** — all positioning uses logical utilities (`start`/`end`/`ms`/`me`), so LTR/RTL mirroring is automatic; Filament's dropdown/modal components handle their own direction awareness.
- **No Livewire component needed** — panel switching is full navigation (`<a href>`), unlike language-switch's `wire:click` roundtrip.

---

## `canSwitchPanels()` (existing panel-switch API)

An **opt-in authorization hook on the user model**, consumed by `PanelSwitch::isAbleToSwitchPanels()` (`src/PanelSwitch.php:203`):

```php
public function isAbleToSwitchPanels(): bool
{
    $user = auth()?->user();

    if (blank($user)) {
        return false;
    }

    if (method_exists($user, 'canSwitchPanels')) {
        return $user->canSwitchPanels();
    }

    return true;
}
```

Semantics:

- **Guests can never switch** — no authenticated user means `false`.
- **Duck-typed, not an interface** — the package checks `method_exists($user, 'canSwitchPanels')`. If the model doesn't define it, switching is allowed by default.
- **All-or-nothing** — it takes no `Panel` argument; it gates the *act of switching*, not access to individual panels. Per-panel access is the separate, Filament-native `canAccessPanel(Panel $panel)` (checked in `getPanels()` via `canUserAccessPanel()`).
- **Effect is soft, not hiding** — `getPanels()` still lists every accessible panel, but maps each URL to `null` when `isAbleToSwitchPanels()` is `false`. The menu therefore still renders (visibility only requires ≥ 2 accessible panels); items simply have no destination. Views receive `id => url|null` pairs.

Example:

```php
// App\Models\User
public function canSwitchPanels(): bool
{
    return $this->hasVerifiedEmail() && ! $this->is_suspended;
}
```

The two gates compose: `canAccessPanel()` decides *which* panels appear in the switcher; `canSwitchPanels()` decides whether the user may *navigate* to any of them.
