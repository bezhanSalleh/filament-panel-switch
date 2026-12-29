<?php

namespace BezhanSalleh\PanelSwitch;

use BezhanSalleh\PanelSwitch\Enums\ItemStyle;
use BezhanSalleh\PanelSwitch\Enums\Placement;
use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use BezhanSalleh\PanelSwitch\Http\Livewire\PanelSwitchDevTools;
use Closure;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Support\Components\Component;
use Filament\Support\Enums\SlideOverPosition;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use League\Uri\Uri;
use Throwable;

class PanelSwitch extends Component
{
    use Concerns\HasDevTools;
    use Concerns\HasPanelValidator;
    use Concerns\HasTriggerLayout;

    protected bool | Closure $isDropdownMode = false;

    protected Placement | string | Closure | null $dropdownPlacement = null;

    protected bool | Closure $isSlideOver = false;

    protected SlideOverPosition | Closure | null $slideOverPosition = null;

    protected Width | string | Closure | null $modalWidth = null;

    protected string | Closure | null $modalHeading = null;

    protected TriggerStyle | string | ViewContract | Closure | null $triggerStyle = null;

    protected string | \BackedEnum | \Illuminate\Contracts\Support\Htmlable | Closure | null $triggerIcon = null;

    protected bool | Closure $isCircular = false;

    protected ItemStyle | string | ViewContract | Closure | null $itemStyle = null;

    protected string | int | Closure | null $cardWidth = null;

    protected string | int | Closure | null $cardHeight = null;

    protected int | Closure | null $iconSize = null;

    protected array | Closure $icons = [];

    protected array | Closure $darkIcons = [];

    protected array | Closure $labels = [];

    protected array | Closure | null $panels = null;

    protected bool | Closure $renderIconAsImage = false;

    protected string | Closure | null $renderHook = null;

    protected string | Closure | null $sortOrder = null;

    public static function make(): static
    {
        $static = resolve(static::class);

        $static->configure();

        return $static;
    }

    public static function boot(): void
    {
        $static = static::make();

        // Dev tools must never lock the page. A broken override cannot be
        // caught mid-layout — a failed nested view flushes the whole view
        // factory and takes the page down with it — so the switcher renders
        // once here, before the layout starts, and the overrides are dropped
        // when that fails.
        if ($static->hasDevTools() && filled(session(PanelSwitchDevTools::SESSION_KEY))) {
            try {
                $static->render();
            } catch (Throwable $exception) {
                session()->forget(PanelSwitchDevTools::SESSION_KEY);

                report($exception);

                $static = static::make();
            }
        }

        FilamentView::registerRenderHook(
            name: $static->getRenderHook(),
            hook: fn (): string => $static->render(),
        );
    }

    public function render(): string
    {
        if (! $this->isVisible()) {
            return '';
        }

        return view('filament-panel-switch::panel-switch-menu', [
            'panelSwitch' => $this,
        ])->render();
    }

    /**
     * Present the switcher as a dropdown. Calling this selects dropdown mode.
     */
    public function dropdown(Placement | string | Closure | null $placement = null): static
    {
        $this->isDropdownMode = true;

        if ($placement !== null) {
            $this->dropdownPlacement = $placement;
        }

        return $this;
    }

    /**
     * Present the switcher as a modal. Calling this selects modal mode.
     */
    public function modal(
        bool | Closure | null $slideOver = null,
        SlideOverPosition | Closure | null $slideOverPosition = null,
        Width | string | Closure | null $width = null,
        string | Closure | null $heading = null,
    ): static {
        $this->isDropdownMode = false;

        if ($slideOver !== null) {
            $this->isSlideOver = $slideOver;
        }

        if ($slideOverPosition !== null) {
            $this->slideOverPosition = $slideOverPosition;
        }

        if ($width !== null) {
            $this->modalWidth = $width;
        }

        if ($heading !== null) {
            $this->modalHeading = $heading;
        }

        return $this;
    }

    public function getSlideOverPosition(): SlideOverPosition
    {
        return $this->evaluate($this->slideOverPosition) ?? SlideOverPosition::End;
    }

    /**
     * The icon follows Filament's icon contract and gives the trigger its own
     * identity; without it, the trigger shows the current panel's icon.
     */
    public function trigger(
        TriggerStyle | string | ViewContract | Closure | null $style = null,
        string | \BackedEnum | Htmlable | Closure | null $icon = null,
        bool | Closure | null $circular = null,
    ): static {
        if ($style !== null) {
            $this->triggerStyle = $style;
        }

        if ($icon !== null) {
            $this->triggerIcon = $icon;
        }

        if ($circular !== null) {
            $this->isCircular = $circular;
        }

        return $this;
    }

    public function getTriggerIcon(): string | \BackedEnum | Htmlable | null
    {
        return $this->evaluate($this->triggerIcon);
    }

    /**
     * Built-in style (enum or enum-value string), a Blade view name, or a View instance.
     */
    public function itemStyle(ItemStyle | string | ViewContract | Closure | null $style = null): static
    {
        $this->itemStyle = $style;

        return $this;
    }

    /**
     * Card geometry as CSS lengths — integers mean pixels.
     */
    public function card(
        string | int | Closure | null $width = null,
        string | int | Closure | null $height = null,
    ): static {
        if ($width !== null) {
            $this->cardWidth = $width;
        }

        if ($height !== null) {
            $this->cardHeight = $height;
        }

        return $this;
    }

    public function iconSize(int | Closure | null $size = null): static
    {
        $this->iconSize = $size;

        return $this;
    }

    /**
     * Values follow Filament's icon contract: an icon name from any registered
     * blade-icons set, a backed enum case (e.g. Heroicon), or an Htmlable SVG.
     * With `asImage: true`, values must be image URLs instead.
     *
     * @param  array<string, string | \BackedEnum | Htmlable> | Closure  $icons
     */
    public function icons(array | Closure $icons, bool $asImage = false): static
    {
        $this->renderIconAsImage = $asImage;
        $this->icons = $icons;

        return $this;
    }

    /**
     * @param  array<string, string | \BackedEnum | Htmlable> | Closure  $darkIcons
     */
    public function darkIcons(array | Closure $darkIcons): static
    {
        $this->darkIcons = $darkIcons;

        return $this;
    }

    public function labels(array | Closure $labels): static
    {
        $this->labels = $labels;

        return $this;
    }

    public function panels(array | Closure | null $panels = null): static
    {
        $this->panels = $panels;

        return $this;
    }

    public function renderHook(string | Closure $hook): static
    {
        $this->renderHook = $hook;

        return $this;
    }

    public function sort(string | Closure $order = 'asc'): static
    {
        $this->sortOrder = $order;

        return $this;
    }

    public function isDropdown(): bool
    {
        return (bool) $this->evaluate($this->isDropdownMode);
    }

    public function isModal(): bool
    {
        return ! $this->isDropdown();
    }

    public function isSlideOver(): bool
    {
        return $this->isModal() && (bool) $this->evaluate($this->isSlideOver);
    }

    public function getDropdownPlacement(): ?string
    {
        $placement = $this->evaluate($this->dropdownPlacement);

        if ($placement instanceof Placement) {
            return $placement->value;
        }

        return $placement ? (string) $placement : null;
    }

    public function getModalWidth(): Width | string
    {
        $width = $this->evaluate($this->modalWidth);

        if (is_string($width)) {
            $width = Width::tryFrom($width) ?? $width;
        }

        return $width ?? ($this->isSlideOver() ? Width::Medium : Width::Screen);
    }

    public function getModalHeading(): string
    {
        return (string) ($this->evaluate($this->modalHeading) ?? 'Switch Panels');
    }

    public function getTriggerStyle(): TriggerStyle
    {
        $style = $this->evaluate($this->triggerStyle);

        if ($style instanceof TriggerStyle) {
            return $style;
        }

        if (is_string($style) && ($enum = TriggerStyle::tryFrom($style)) !== null) {
            return $enum;
        }

        return $this->getRenderContext() === 'topbar'
            ? TriggerStyle::Icon
            : TriggerStyle::IconLabel;
    }

    public function getTriggerView(): ViewContract | string | null
    {
        $style = $this->evaluate($this->triggerStyle);

        if ($style instanceof ViewContract) {
            return $style;
        }

        if (is_string($style) && TriggerStyle::tryFrom($style) === null) {
            return $style;
        }

        return null;
    }

    public function isCircular(): bool
    {
        return (bool) $this->evaluate($this->isCircular);
    }

    public function getItemStyle(): ItemStyle
    {
        $style = $this->evaluate($this->itemStyle);

        if ($style instanceof ItemStyle) {
            return $style;
        }

        if (is_string($style) && ($enum = ItemStyle::tryFrom($style)) !== null) {
            return $enum;
        }

        return $this->isSlideOver() ? ItemStyle::List : ItemStyle::Cards;
    }

    public function getItemsView(): ViewContract | string | null
    {
        $style = $this->evaluate($this->itemStyle);

        if ($style instanceof ViewContract) {
            return $style;
        }

        if (is_string($style) && ItemStyle::tryFrom($style) === null) {
            return $style;
        }

        return null;
    }

    public function getCardWidth(): string
    {
        $width = $this->evaluate($this->cardWidth);

        if (is_int($width)) {
            return $width . 'px';
        }

        return $width ?? '9rem';
    }

    public function getCardHeight(): ?string
    {
        $height = $this->evaluate($this->cardHeight);

        if (is_int($height)) {
            return $height . 'px';
        }

        return $height;
    }

    public function getIconSize(): int
    {
        return $this->evaluate($this->iconSize) ?? 32;
    }

    /**
     * Renders the custom items view, or returns null when the built-in styles apply.
     */
    public function renderItems(): ?ViewContract
    {
        $view = $this->getItemsView();

        if ($view === null) {
            return null;
        }

        $data = [
            'panelSwitch' => $this,
            'panels' => $this->getPanels(),
            'currentPanel' => $this->getCurrentPanel(),
            'labels' => $this->getLabels(),
            'icons' => $this->getIcons(),
            'darkIcons' => $this->getDarkIcons(),
            'iconSize' => $this->getIconSize(),
            'isSlideOver' => $this->isSlideOver(),
            'surface' => $this->isDropdown() ? 'dropdown' : ($this->isSlideOver() ? 'slide-over' : 'modal'),
        ];

        return $view instanceof ViewContract ? $view->with($data) : view($view, $data);
    }

    /**
     * Renders the custom trigger view, or returns null when the built-in shells apply.
     */
    public function renderTrigger(TriggerLayout $layout): ?ViewContract
    {
        $view = $this->getTriggerView();

        if ($view === null) {
            return null;
        }

        $data = [
            'panelSwitch' => $this,
            'layout' => $layout,
        ];

        return $view instanceof ViewContract ? $view->with($data) : view($view, $data);
    }

    public function getIcons(): array
    {
        $icons = (array) $this->evaluate($this->icons);

        if ($this->getRenderIconAsImage()) {
            $this->ensureIconsAreUrls($icons);
        }

        return $icons;
    }

    public function getDarkIcons(): array
    {
        $darkIcons = (array) $this->evaluate($this->darkIcons);

        if ($this->getRenderIconAsImage()) {
            $this->ensureIconsAreUrls($darkIcons);
        }

        return $darkIcons;
    }

    public function getLabels(): array
    {
        return (array) $this->evaluate($this->labels);
    }

    public function isAbleToSwitchPanels(): bool
    {
        $user = auth()->user();

        if (blank($user)) {
            return false;
        }

        if (method_exists($user, 'canSwitchPanels')) {
            return $user->canSwitchPanels();
        }

        return true;
    }

    public function isVisible(): bool
    {
        return count($this->getPanels()) >= 2;
    }

    public function getSortOrder(): ?string
    {
        return $this->evaluate($this->sortOrder);
    }

    public function getPanels(): array
    {
        $panelIds = (array) $this->evaluate($this->panels);

        return collect(Filament::getPanels())
            ->filter($this->canUserAccessPanel(...))
            ->when(
                value: filled($panelIds),
                callback: function (Collection $panelCollection) use ($panelIds): Collection {
                    $this->areUserProvidedPanelsValid($panelIds);

                    // Keep the order the ids came in and skip the panels
                    // the user cannot access.
                    return collect($panelIds)
                        ->map(fn (string $id): ?Panel => $panelCollection->get($id))
                        ->filter();
                },
                default: fn (Collection $panelCollection): Collection => $panelCollection
            )
            ->mapWithKeys(fn (Panel $panel): array => [$panel->getId() => $this->isAbleToSwitchPanels() ? $this->getPanelUrl($panel) : null])
            ->when(
                value: filled($this->getSortOrder()),
                callback: fn (Collection $panelCollection): Collection => $panelCollection->sortKeys(descending: $this->getSortOrder() === 'desc')
            )
            ->all();
    }

    protected function getPanelUrl(Panel $panel): string
    {
        return Uri::new()
            ->withPath('/' . ltrim($panel->getPath(), '/'))
            ->withHost(Arr::first($panel->getDomains()))
            ->toString();
    }

    public function getCurrentPanel(): Panel
    {
        return Filament::getCurrentOrDefaultPanel();
    }

    public function getRenderHook(): string
    {
        $hook = $this->evaluate($this->renderHook);

        // One configuration serves every panel, so a hook the current
        // panel's layout cannot show falls back to the default placement
        // instead of taking the switcher away.
        return match (true) {
            filled($hook) && $this->isHookReachable((string) $hook) => (string) $hook,
            $this->getCurrentPanel()->hasTopbar() => PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
            default => PanelsRenderHook::USER_MENU_BEFORE
        };
    }

    public function getRenderIconAsImage(): bool
    {
        return (bool) $this->evaluate($this->renderIconAsImage);
    }

    private function ensureIconsAreUrls(array $icons): void
    {
        foreach ($icons as $panel => $icon) {
            if (! is_string($icon) || ! str($icon)->startsWith(['http://', 'https://'])) {
                throw new \InvalidArgumentException("The icon for the [{$panel}] panel must be a URL starting with http:// or https://.");
            }
        }
    }

    protected function canUserAccessPanel(Panel $panel): bool
    {
        $user = auth()->user();

        if (blank($user)) {
            return false;
        }

        if (method_exists($user, 'canAccessPanel')) {
            return $user->canAccessPanel($panel);
        }

        return true;
    }
}
