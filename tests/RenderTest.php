<?php

use BezhanSalleh\PanelSwitch\Http\Livewire\PanelSwitchDevTools;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;

use function Pest\Laravel\actingAs;

it('renders nothing for a guest', function () {
    expect(panelSwitch()->render())->toBe('');
});

it('renders nothing for a user with a single panel', function () {
    actingAs(userWithAccessTo(['admin']));

    expect(panelSwitch()->render())->toBe('');
});

it('lists the panels the user can access with their labels', function (string $mode) {
    actingAs(userWithAccessTo());

    $html = panelSwitch()
        ->labels(['app' => 'SaaS Application'])
        ->{$mode}()
        ->render();

    expect($html)
        ->toContain('fi-ps-trigger')
        ->toContain('Admin')
        ->toContain('SaaS Application')
        ->toContain('href="/app"');
})->with(['dropdown', 'modal']);

it('drops a dev tools override that breaks the render and still renders the switcher', function () {
    actingAs(userWithAccessTo());

    session([PanelSwitchDevTools::SESSION_KEY => ['triggerIcon' => 'heroicon-o-does-not-exist']]);

    PanelSwitch::configureUsing(
        fn (PanelSwitch $panelSwitch) => $panelSwitch->devTools(),
        during: function (): void {
            PanelSwitch::boot();

            expect(session(PanelSwitchDevTools::SESSION_KEY))->toBeNull()
                ->and(FilamentView::renderHook(PanelsRenderHook::GLOBAL_SEARCH_BEFORE)->toHtml())->toContain('fi-ps-trigger');
        },
    );
});

it('applies a valid dev tools override', function () {
    actingAs(userWithAccessTo());

    session([PanelSwitchDevTools::SESSION_KEY => ['renderHook' => PanelsRenderHook::TOPBAR_END, 'display' => 'dropdown']]);

    PanelSwitch::configureUsing(
        fn (PanelSwitch $panelSwitch) => $panelSwitch->devTools(),
        during: function (): void {
            $panelSwitch = panelSwitch();

            expect($panelSwitch->getRenderHook())->toBe(PanelsRenderHook::TOPBAR_END)
                ->and($panelSwitch->isDropdown())->toBeTrue()
                ->and(session(PanelSwitchDevTools::SESSION_KEY))->not->toBeNull();
        },
    );
});
