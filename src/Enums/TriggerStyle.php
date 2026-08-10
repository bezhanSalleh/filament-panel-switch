<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Enums;

enum TriggerStyle: string
{
    case Icon = 'icon';

    case IconLabel = 'icon-label';

    case Label = 'label';

    public function hasLabel(): bool
    {
        return $this !== self::Icon;
    }

    public function hasVisual(): bool
    {
        return $this !== self::Label;
    }
}
