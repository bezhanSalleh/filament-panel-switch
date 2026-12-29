<?php

use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use Filament\View\PanelsRenderHook;

it('styles the trigger by where it renders', function (array $layout, ?string $hook, TriggerStyle $style, string $context, string $shell) {
    panelLayout($layout);

    $panelSwitch = panelSwitch();

    if ($hook !== null) {
        $panelSwitch->renderHook($hook);
    }

    $triggerLayout = $panelSwitch->getTriggerLayout();

    expect($triggerLayout->triggerStyle)->toBe($style)
        ->and($triggerLayout->renderContext)->toBe($context)
        ->and($triggerLayout->triggerShell)->toBe($shell);
})->with([
    'topbar default' => [[], null, TriggerStyle::Icon, 'topbar', 'button'],
    'sidebar default' => [['topbar' => false], null, TriggerStyle::IconLabel, 'sidebar', 'button'],
    'sidebar navigation' => [[], PanelsRenderHook::SIDEBAR_NAV_START, TriggerStyle::IconLabel, 'sidebar', 'button'],
    'sidebar logo' => [['topbar' => false], PanelsRenderHook::SIDEBAR_LOGO_AFTER, TriggerStyle::Icon, 'topbar', 'button'],
    'user menu profile' => [[], PanelsRenderHook::USER_MENU_PROFILE_BEFORE, TriggerStyle::IconLabel, 'user-menu', 'dropdown-list-item'],
]);

it('honours an explicit trigger style', function () {
    panelLayout();

    $triggerLayout = panelSwitch()->trigger(style: TriggerStyle::Label)->getTriggerLayout();

    expect($triggerLayout->hasLabel)->toBeTrue()
        ->and($triggerLayout->hasVisual)->toBeFalse();
});

it('spaces the trigger for its sidebar slot', function (string $hook, string $spacingKey) {
    panelLayout();

    expect(panelSwitch()->renderHook($hook)->getTriggerLayout()->spacingKey)->toBe($spacingKey);
})->with([
    'navigation start' => [PanelsRenderHook::SIDEBAR_NAV_START, 'sidebar-nav'],
    'navigation end' => [PanelsRenderHook::SIDEBAR_NAV_END, 'sidebar-nav'],
    'sidebar start' => [PanelsRenderHook::SIDEBAR_START, 'sidebar-start'],
    'sidebar footer' => [PanelsRenderHook::SIDEBAR_FOOTER, 'sidebar-footer'],
]);

it('follows the sidebar state only on collapsible panels', function () {
    panelLayout();

    $panelSwitch = panelSwitch()->renderHook(PanelsRenderHook::SIDEBAR_NAV_START);

    expect($panelSwitch->getTriggerLayout()->isSidebarCollapsible)->toBeFalse();

    panelLayout(['sidebarCollapsibleOnDesktop' => true]);

    expect($panelSwitch->getTriggerLayout()->isSidebarCollapsible)->toBeTrue()
        ->and($panelSwitch->renderHook(PanelsRenderHook::TOPBAR_START)->getTriggerLayout()->isSidebarCollapsible)->toBeFalse();
});

it('labels the trigger with the current panel in dropdown mode and the heading in modal mode', function () {
    panelLayout();

    $panelSwitch = panelSwitch()->labels(['admin' => 'Admin Panel']);

    expect($panelSwitch->dropdown()->getTriggerLayout()->label)->toBe('Admin Panel')
        ->and(panelSwitch()->modal(heading: 'Available Panels')->getTriggerLayout()->label)->toBe('Available Panels');
});

it('prefers the trigger icon over the current panel icon', function () {
    panelLayout();

    $panelSwitch = panelSwitch()->icons(['admin' => 'heroicon-o-wrench']);

    expect($panelSwitch->getTriggerLayout()->icon)->toBe('heroicon-o-wrench')
        ->and($panelSwitch->trigger(icon: 'heroicon-o-arrows-right-left')->getTriggerLayout()->icon)->toBe('heroicon-o-arrows-right-left');
});
