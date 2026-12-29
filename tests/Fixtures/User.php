<?php

namespace BezhanSalleh\PanelSwitch\Tests\Fixtures;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements FilamentUser
{
    /** @var array<int, string> */
    public array $accessiblePanels = ['admin', 'app'];

    protected $guarded = [];

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($panel->getId(), $this->accessiblePanels, true);
    }
}
