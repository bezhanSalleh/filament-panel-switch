<?php

namespace BezhanSalleh\PanelSwitch\Tests\Fixtures;

use Filament\Panel;
use Filament\PanelProvider;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app');
    }
}
