<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \BezhanSalleh\PanelSwitch\PanelSwitch
 */
class PanelSwitch extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \BezhanSalleh\PanelSwitch\PanelSwitch::class;
    }
}
