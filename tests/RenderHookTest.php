<?php

use Filament\View\PanelsRenderHook;

it('defaults to the global search hook on a panel with a topbar', function () {
    panelLayout();

    expect(panelSwitch()->getRenderHook())->toBe(PanelsRenderHook::GLOBAL_SEARCH_BEFORE);
});

it('defaults to the user menu hook on a panel without a topbar', function () {
    panelLayout(['topbar' => false]);

    expect(panelSwitch()->getRenderHook())->toBe(PanelsRenderHook::USER_MENU_BEFORE);
});

it('keeps a hook the layout can show', function (array $layout, string $hook) {
    panelLayout($layout);

    expect(panelSwitch()->renderHook($hook)->getRenderHook())->toBe($hook);
})->with([
    'topbar hook with a topbar' => [[], PanelsRenderHook::TOPBAR_START],
    'topbar logo hook with a topbar' => [[], PanelsRenderHook::TOPBAR_LOGO_AFTER],
    'sidebar hook beside a topbar' => [[], PanelsRenderHook::SIDEBAR_NAV_START],
    'sidebar logo hook without a topbar' => [['topbar' => false], PanelsRenderHook::SIDEBAR_LOGO_BEFORE],
    'user menu hook with top navigation' => [['topNavigation' => true], PanelsRenderHook::USER_MENU_AFTER],
    'hook outside the topbar and sidebar' => [['topbar' => false], PanelsRenderHook::BODY_END],
]);

it('falls back to the default hook when the layout cannot show the configured one', function (array $layout, string $hook, string $fallback) {
    panelLayout($layout);

    expect(panelSwitch()->renderHook($hook)->getRenderHook())->toBe($fallback);
})->with([
    'topbar hook without a topbar' => [['topbar' => false], PanelsRenderHook::TOPBAR_START, PanelsRenderHook::USER_MENU_BEFORE],
    'global search hook without a topbar' => [['topbar' => false], PanelsRenderHook::GLOBAL_SEARCH_AFTER, PanelsRenderHook::USER_MENU_BEFORE],
    'sidebar hook behind top navigation' => [['topNavigation' => true], PanelsRenderHook::SIDEBAR_NAV_START, PanelsRenderHook::GLOBAL_SEARCH_BEFORE],
    'sidebar hook without navigation' => [['navigation' => false], PanelsRenderHook::SIDEBAR_FOOTER, PanelsRenderHook::GLOBAL_SEARCH_BEFORE],
    'sidebar logo hook under a topbar' => [[], PanelsRenderHook::SIDEBAR_LOGO_BEFORE, PanelsRenderHook::GLOBAL_SEARCH_BEFORE],
]);

it('accepts a closure as the hook', function () {
    panelLayout();

    expect(panelSwitch()->renderHook(fn (): string => PanelsRenderHook::TOPBAR_END)->getRenderHook())
        ->toBe(PanelsRenderHook::TOPBAR_END);
});
