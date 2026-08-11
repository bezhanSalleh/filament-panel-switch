<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Http\Livewire;

use BezhanSalleh\PanelSwitch\PanelSwitch;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PanelSwitchControlPanel extends Component
{
    public const SESSION_KEY = 'panel-switch-control';

    /** Widths that make sense for the switcher modal / slide-over. */
    public const MODAL_WIDTHS = ['xs', 'sm', 'md', 'lg', 'xl', '2xl', '3xl', '4xl', '5xl', '6xl', '7xl', 'full', 'screen'];

    public bool $live = true;

    public bool $isDirty = false;

    public bool $topbar = true;

    public string $renderHook = '';

    public string $triggerStyle = '';

    public bool $circular = false;

    public string $display = 'dropdown';

    public bool $slideOver = false;

    public string $items = '';

    public string $dropdownPlacement = '';

    public string $modalWidth = '';

    public int $iconSize = 32;

    public string $sort = '';

    /**
     * Committed preview state used by the view to compute the panel's screen
     * position. Only updated on mount() — so in non-live mode the panel doesn't
     * jump around while the user is still editing dirty values.
     */
    public string $appliedDisplay = 'dropdown';

    public bool $appliedSlideOver = false;

    public function mount(): void
    {
        $panel = filament()->getCurrentOrDefaultPanel();

        $this->topbar = $panel->hasTopbar();
        $this->live = PanelSwitch::make()->isControlPanelLive();

        $overrides = session(self::SESSION_KEY, []);

        foreach ($overrides as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = $value;
            }
        }

        if (! in_array($this->display, ['dropdown', 'modal'], true)) {
            $this->display = 'dropdown';
        }

        if (! in_array($this->items, ['', 'cards', 'list'], true)) {
            $this->items = '';
        }

        if (! in_array($this->triggerStyle, ['', 'icon', 'icon-label', 'label'], true)) {
            $this->triggerStyle = '';
        }

        if (! in_array($this->modalWidth, ['', ...self::MODAL_WIDTHS], true)) {
            $this->modalWidth = '';
        }

        if (! in_array($this->sort, ['', 'asc', 'desc'], true)) {
            $this->sort = '';
        }

        $this->appliedDisplay = $this->display;
        $this->appliedSlideOver = $this->slideOver;
    }

    public function updated(mixed $property, mixed $value = null): void
    {
        if (in_array($property, ['live', 'isDirty'], true)) {
            return;
        }

        if ($property === 'topbar') {
            filament()->getCurrentOrDefaultPanel()->topbar($this->topbar);
        }

        session()->put(self::SESSION_KEY, [
            'topbar' => $this->topbar,
            'renderHook' => $this->renderHook,
            'triggerStyle' => $this->triggerStyle,
            'circular' => $this->circular,
            'display' => $this->display,
            'slideOver' => $this->slideOver,
            'items' => $this->items,
            'dropdownPlacement' => $this->dropdownPlacement,
            'modalWidth' => $this->modalWidth,
            'iconSize' => $this->iconSize,
            'sort' => $this->sort,
        ]);

        if ($this->live) {
            $this->redirect(request()->header('Referer', url()->current()));

            return;
        }

        $this->isDirty = true;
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
        return view('filament-panel-switch::control-panel', [
            'hasTopbar' => $this->topbar,
        ]);
    }
}
