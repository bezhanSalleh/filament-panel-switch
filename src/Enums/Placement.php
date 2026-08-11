<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Enums;

enum Placement: string
{
    case TopStart = 'top-start';

    case Top = 'top';

    case TopEnd = 'top-end';

    case BottomStart = 'bottom-start';

    case Bottom = 'bottom';

    case BottomEnd = 'bottom-end';
}
