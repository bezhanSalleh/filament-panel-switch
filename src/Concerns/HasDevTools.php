<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Concerns;

use Closure;

trait HasDevTools
{
    protected bool | Closure $devToolsEnabled = false;

    protected bool | Closure $devToolsLive = true;

    public function devTools(
        bool | Closure $condition = true,
        bool | Closure $live = true,
    ): static {
        $this->devToolsEnabled = $condition;
        $this->devToolsLive = $live;

        return $this;
    }

    public function hasDevTools(): bool
    {
        return (bool) $this->evaluate($this->devToolsEnabled);
    }

    public function hasLiveDevTools(): bool
    {
        return (bool) $this->evaluate($this->devToolsLive);
    }
}
