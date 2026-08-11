<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch;

use BezhanSalleh\PanelSwitch\Enums\TriggerStyle;
use Filament\Support\Icons\Heroicon;

final readonly class TriggerLayout
{
    public function __construct(
        public string $renderContext,
        public bool $isPhysicallyInSidebar,
        public bool $hasTopbar,
        public bool $shouldTeleport,
        public string $placement,
        public string $spacingKey,
        public string $triggerShell,
        public ?string $sidebarVariant,
        public TriggerStyle $triggerStyle,
        public bool $hasLabel,
        public bool $hasVisual,
        public bool $isCircular,
        public bool $shouldHideWhenCollapsed,
        public string $label,
        public string | Heroicon $icon,
        public string | Heroicon | null $darkIcon,
        public bool $renderIconAsImage,
    ) {}
}
