<?php

use BezhanSalleh\PanelSwitch\PanelSwitch;
use BezhanSalleh\PanelSwitch\Tests\Fixtures\User;
use BezhanSalleh\PanelSwitch\Tests\TestCase;
use Filament\Panel;

uses(TestCase::class)->in(__DIR__);

/**
 * Shape the current panel's layout, e.g. ['topbar' => false].
 *
 * @param  array<string, bool>  $layout
 */
function panelLayout(array $layout = []): Panel
{
    $panel = filament()->getCurrentOrDefaultPanel();

    foreach ($layout as $method => $condition) {
        $panel->{$method}($condition);
    }

    return $panel;
}

function panelSwitch(): PanelSwitch
{
    return PanelSwitch::make();
}

/**
 * @param  array<int, string>  $panels
 */
function userWithAccessTo(array $panels = ['admin', 'app']): User
{
    $user = new User(['id' => 1, 'name' => 'Demo User']);
    $user->accessiblePanels = $panels;

    return $user;
}
