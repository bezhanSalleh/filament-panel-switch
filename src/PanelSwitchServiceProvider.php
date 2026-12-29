<?php

namespace BezhanSalleh\PanelSwitch;

use BezhanSalleh\PanelSwitch\Http\Livewire\PanelSwitchDevTools;
use Filament\Facades\Filament;
use Filament\Support\Enums\SlideOverPosition;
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
        Livewire::component('panel-switch-dev-tools', PanelSwitchDevTools::class);

        Filament::serving(PanelSwitch::boot(...));

        $this->bootDevTools();
    }

    protected function bootDevTools(): void
    {
        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            if (! $panelSwitch->hasDevTools()) {
                return;
            }

            $overrides = session(PanelSwitchDevTools::SESSION_KEY, []);

            if (empty($overrides)) {
                return;
            }

            if (isset($overrides['topbar'])) {
                filament()->getCurrentOrDefaultPanel()->topbar((bool) $overrides['topbar']);
            }

            if (isset($overrides['topNavigation'])) {
                filament()->getCurrentOrDefaultPanel()->topNavigation((bool) $overrides['topNavigation']);
            }

            if (! empty($overrides['renderHook'])) {
                $panelSwitch->renderHook((string) $overrides['renderHook']);
            }

            $triggerIcon = trim((string) ($overrides['triggerIcon'] ?? ''));

            if (! empty($overrides['triggerStyle']) || $triggerIcon !== '' || isset($overrides['circular'])) {
                $panelSwitch->trigger(
                    style: empty($overrides['triggerStyle']) ? null : (string) $overrides['triggerStyle'],
                    icon: $triggerIcon === '' ? null : $triggerIcon,
                    circular: isset($overrides['circular']) ? (bool) $overrides['circular'] : null,
                );
            }

            if (($overrides['display'] ?? null) === 'dropdown') {
                $panelSwitch->dropdown(
                    placement: empty($overrides['placement']) ? null : (string) $overrides['placement'],
                );
            } elseif (($overrides['display'] ?? null) === 'modal') {
                $panelSwitch->modal(
                    slideOver: (bool) ($overrides['slideOver'] ?? false),
                    slideOverPosition: SlideOverPosition::tryFrom((string) ($overrides['slideOverPosition'] ?? '')),
                    width: empty($overrides['width']) ? null : (string) $overrides['width'],
                );
            }

            if (! empty($overrides['items'])) {
                $panelSwitch->itemStyle((string) $overrides['items']);
            }

            $cardWidth = trim((string) ($overrides['cardWidth'] ?? ''));
            $cardHeight = trim((string) ($overrides['cardHeight'] ?? ''));

            if ($cardWidth !== '' || $cardHeight !== '') {
                $panelSwitch->card(
                    width: $cardWidth === '' ? null : $cardWidth,
                    height: $cardHeight === '' ? null : $cardHeight,
                );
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

            if (! $panelSwitch->hasDevTools()) {
                return;
            }

            // Safety guardrail — never expose the dev configurator in production.
            if (! app()->isLocal() || ! config('app.debug')) {
                return;
            }

            FilamentView::registerRenderHook(
                name: PanelsRenderHook::BODY_END,
                hook: fn (): string => Blade::render('<livewire:panel-switch-dev-tools />'),
            );
        });
    }
}
