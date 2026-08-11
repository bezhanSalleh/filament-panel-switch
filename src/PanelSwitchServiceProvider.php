<?php

namespace BezhanSalleh\PanelSwitch;

use BezhanSalleh\PanelSwitch\Enums\ItemStyle;
use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use BezhanSalleh\PanelSwitch\Http\Livewire\PanelSwitchControlPanel;
use Filament\Facades\Filament;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class PanelSwitchServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-panel-switch';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasTranslations()
            ->hasViews(static::$name);
    }

    public function packageBooted(): void
    {
        Livewire::component('panel-switch-control-panel', PanelSwitchControlPanel::class);

        Filament::serving(PanelSwitch::boot(...));

        $this->bootControlPanel();
    }

    protected function bootControlPanel(): void
    {
        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            if (! $panelSwitch->isControlPanelEnabled()) {
                return;
            }

            $overrides = session(PanelSwitchControlPanel::SESSION_KEY, []);

            if (empty($overrides)) {
                return;
            }

            if (isset($overrides['topbar'])) {
                filament()->getCurrentOrDefaultPanel()->topbar((bool) $overrides['topbar']);
            }

            if (! empty($overrides['renderHook'])) {
                $panelSwitch->renderHook((string) $overrides['renderHook']);
            }

            if (! empty($overrides['triggerStyle'])) {
                $panelSwitch->trigger(TriggerStyle::from($overrides['triggerStyle']));
            }

            if (isset($overrides['circular'])) {
                $panelSwitch->circular((bool) $overrides['circular']);
            }

            if (! empty($overrides['display'])) {
                $panelSwitch->simple($overrides['display'] === 'dropdown');
            }

            if (isset($overrides['slideOver'])) {
                $panelSwitch->slideOver((bool) $overrides['slideOver']);
            }

            if (! empty($overrides['items'])) {
                $panelSwitch->itemStyle(ItemStyle::from($overrides['items']));
            }

            if (! empty($overrides['dropdownPlacement'])) {
                $panelSwitch->dropdownPlacement((string) $overrides['dropdownPlacement']);
            }

            if (! empty($overrides['modalWidth'])) {
                $panelSwitch->modalWidth((string) $overrides['modalWidth']);
            }

            if (isset($overrides['iconSize'])) {
                $panelSwitch->iconSize((int) $overrides['iconSize']);
            }

            if (! empty($overrides['sort'])) {
                $panelSwitch->sort((string) $overrides['sort']);
            }
        }, isImportant: true);

        Filament::serving(function (): void {
            $panelSwitch = PanelSwitch::make();

            if (! $panelSwitch->isControlPanelEnabled()) {
                return;
            }

            // Safety guardrail — never expose the dev configurator in production.
            if (! app()->isLocal() || ! config('app.debug')) {
                return;
            }

            FilamentView::registerRenderHook(
                name: PanelsRenderHook::BODY_END,
                hook: fn (): string => Blade::render('<livewire:panel-switch-control-panel />'),
            );
        });
    }
}
