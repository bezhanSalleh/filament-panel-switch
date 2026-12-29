<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Http\Livewire;

use BezhanSalleh\PanelSwitch\PanelSwitch;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PanelSwitchDevTools extends Component
{
    public const SESSION_KEY = 'panel-switch-dev-tools';

    /** Widths that make sense for the switcher modal / slide-over. */
    public const MODAL_WIDTHS = ['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl', 'full', 'screen'];

    public bool $live = true;

    public bool $isDirty = false;

    public bool $topbar = true;

    public bool $topNavigation = false;

    public string $renderHook = '';

    public string $triggerStyle = '';

    public string $triggerIcon = '';

    public bool $circular = false;

    public string $display = 'modal';

    public bool $slideOver = false;

    public string $slideOverPosition = 'end';

    public string $items = '';

    public string $placement = '';

    public string $width = '';

    public int $iconSize = 32;

    public string $cardWidth = '';

    public string $cardHeight = '';

    public string $sort = '';

    /**
     * Committed preview state used by the view to compute the panel's screen
     * position. Only updated on mount() — so in non-live mode the panel doesn't
     * jump around while the user is still editing dirty values.
     */
    public string $appliedDisplay = 'modal';

    public bool $appliedSlideOver = false;

    public string $appliedSlideOverPosition = 'end';

    public function mount(): void
    {
        $panel = filament()->getCurrentOrDefaultPanel();

        // Seed from the effective configuration so the controls reflect
        // what the app actually renders; session overrides refine below.
        $panelSwitch = PanelSwitch::make();

        $this->topbar = $panel->hasTopbar();
        $this->topNavigation = $panel->hasTopNavigation();
        $this->live = $panelSwitch->hasLiveDevTools();
        $this->display = $panelSwitch->isDropdown() ? 'dropdown' : 'modal';
        $this->slideOver = $panelSwitch->isSlideOver();
        $this->slideOverPosition = $panelSwitch->getSlideOverPosition()->value;
        $this->circular = $panelSwitch->isCircular();
        $this->iconSize = $panelSwitch->getIconSize();

        $overrides = session(self::SESSION_KEY, []);

        foreach ($overrides as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }

        if (! in_array($this->display, ['dropdown', 'modal'], true)) {
            $this->display = 'modal';
        }

        if (! in_array($this->slideOverPosition, ['start', 'end'], true)) {
            $this->slideOverPosition = 'end';
        }

        if (! in_array($this->items, ['', 'cards', 'list'], true)) {
            $this->items = '';
        }

        if (! in_array($this->triggerStyle, ['', 'icon', 'icon-label', 'label'], true)) {
            $this->triggerStyle = '';
        }

        if (! in_array($this->width, ['', ...self::MODAL_WIDTHS], true)) {
            $this->width = '';
        }

        if (! in_array($this->sort, ['', 'asc', 'desc'], true)) {
            $this->sort = '';
        }

        $this->appliedDisplay = $this->display;
        $this->appliedSlideOver = $this->slideOver;
        $this->appliedSlideOverPosition = $this->slideOverPosition;
    }

    public function updated(mixed $property, mixed $value = null): void
    {
        if (in_array($property, ['live', 'isDirty'], true)) {
            return;
        }

        if ($property === 'topbar') {
            filament()->getCurrentOrDefaultPanel()->topbar($this->topbar);
        }

        if ($property === 'topNavigation') {
            filament()->getCurrentOrDefaultPanel()->topNavigation($this->topNavigation);
        }

        $this->triggerIcon = trim($this->triggerIcon);
        $this->cardWidth = trim($this->cardWidth);
        $this->cardHeight = trim($this->cardHeight);

        session()->put(self::SESSION_KEY, [
            'topbar' => $this->topbar,
            'topNavigation' => $this->topNavigation,
            'renderHook' => $this->renderHook,
            'triggerStyle' => $this->triggerStyle,
            'triggerIcon' => $this->triggerIcon,
            'circular' => $this->circular,
            'display' => $this->display,
            'slideOver' => $this->slideOver,
            'slideOverPosition' => $this->slideOverPosition,
            'items' => $this->items,
            'placement' => $this->placement,
            'width' => $this->width,
            'iconSize' => $this->iconSize,
            'cardWidth' => $this->cardWidth,
            'cardHeight' => $this->cardHeight,
            'sort' => $this->sort,
        ]);

        if ($this->live) {
            $this->redirect(request()->header('Referer', url()->current()));

            return;
        }

        $this->isDirty = true;
    }

    public function applyTriggerIcon(): void
    {
        $this->updated('triggerIcon');
    }

    public function applyCardWidth(): void
    {
        $this->updated('cardWidth');
    }

    public function applyCardHeight(): void
    {
        $this->updated('cardHeight');
    }

    public function applyOverrides(): void
    {
        $this->isDirty = false;

        $this->redirect(request()->header('Referer', url()->current()));
    }

    public function resetOverrides(): void
    {
        session()->forget(self::SESSION_KEY);

        $this->redirect(request()->header('Referer', url()->current()));
    }

    public function render(): View
    {
        return view('filament-panel-switch::dev-tools', [
            'hasTopbar' => $this->topbar,
            'hasSidebar' => ! $this->topNavigation,
        ]);
    }
}
