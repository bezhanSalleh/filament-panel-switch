<?php

declare(strict_types=1);

namespace BezhanSalleh\PanelSwitch\Concerns;

use BezhanSalleh\PanelSwitch\TriggerLayout;
use Filament\View\PanelsRenderHook;

trait HasTriggerLayout
{
    public function getTriggerLayout(): TriggerLayout
    {
        $hook = $this->getRenderHook();
        $hasTopbar = $this->getCurrentPanel()->hasTopbar();

        $classification = $this->classifyHook($hook, $hasTopbar);

        $style = $this->getTriggerStyle();

        $currentId = $this->getCurrentPanel()->getId();
        $icons = $this->getIcons();

        // An explicit trigger icon gives the trigger its own identity;
        // otherwise it falls back to the current panel's icon.
        $triggerIcon = $this->getTriggerIcon();

        $renderAsImage = $triggerIcon === null
            && $this->getRenderIconAsImage()
            && isset($icons[$currentId]);

        return new TriggerLayout(
            renderContext: $classification['context'],
            isPhysicallyInSidebar: $classification['inSidebar'],
            hasTopbar: $hasTopbar,
            shouldTeleport: ! $classification['inSidebar'],
            placement: $this->getDropdownPlacement() ?? $classification['placement'],
            spacingKey: $classification['spacingKey'],
            triggerShell: $classification['context'] === 'user-menu' ? 'dropdown-list-item' : 'button',
            sidebarVariant: $classification['sidebarVariant'],
            triggerStyle: $style,
            hasLabel: $style->hasLabel(),
            hasVisual: $style->hasVisual(),
            isCircular: $this->isCircular(),
            shouldHideWhenCollapsed: $classification['hideWhenCollapsed'] && filament()->isSidebarCollapsibleOnDesktop(),
            isSidebarCollapsible: $classification['context'] === 'sidebar' && filament()->isSidebarCollapsibleOnDesktop(),
            label: $this->isDropdown()
                ? (string) ($this->getLabels()[$currentId] ?? str($currentId)->ucfirst())
                : $this->getModalHeading(),
            icon: $triggerIcon ?? $icons[$currentId] ?? 'heroicon-o-square-2-stack',
            darkIcon: $triggerIcon === null ? ($this->getDarkIcons()[$currentId] ?? null) : null,
            renderIconAsImage: $renderAsImage,
        );
    }

    public function getRenderContext(): string
    {
        return $this->classifyHook(
            $this->getRenderHook(),
            $this->getCurrentPanel()->hasTopbar(),
        )['context'];
    }

    /**
     * Whether the current panel's layout renders the hook where a desktop user
     * can reach it. Filament only renders topbar hooks when the panel has a
     * topbar, hides the sidebar behind top navigation, and hides the sidebar
     * header whenever a topbar carries the logo.
     */
    protected function isHookReachable(string $hook): bool
    {
        $panel = $this->getCurrentPanel();
        $hook = str($hook);

        return match (true) {
            $hook->startsWith(['panels::topbar.', 'panels::global-search.']) => $panel->hasTopbar(),
            $hook->startsWith('panels::sidebar.logo.') => $panel->hasNavigation() && ! $panel->hasTopNavigation() && ! $panel->hasTopbar(),
            $hook->startsWith('panels::sidebar.') => $panel->hasNavigation() && ! $panel->hasTopNavigation(),
            default => true,
        };
    }

    /**
     * @return array<string, bool|string|null>
     */
    protected function classifyHook(string $hook, bool $hasTopbar): array
    {
        $sidebarLogoHooks = [
            PanelsRenderHook::SIDEBAR_LOGO_BEFORE,
            PanelsRenderHook::SIDEBAR_LOGO_AFTER,
        ];

        $sidebarBodyHooks = [
            PanelsRenderHook::SIDEBAR_START,
            PanelsRenderHook::SIDEBAR_NAV_START,
            PanelsRenderHook::SIDEBAR_NAV_END,
            PanelsRenderHook::SIDEBAR_FOOTER,
        ];

        $userMenuOuterHooks = [
            PanelsRenderHook::USER_MENU_BEFORE,
            PanelsRenderHook::USER_MENU_AFTER,
        ];

        $userMenuProfileHooks = [
            PanelsRenderHook::USER_MENU_PROFILE_BEFORE,
            PanelsRenderHook::USER_MENU_PROFILE_AFTER,
        ];

        $inSidebar = in_array($hook, $sidebarLogoHooks, true)
            || in_array($hook, $sidebarBodyHooks, true)
            || (in_array($hook, $userMenuOuterHooks, true) && ! $hasTopbar)
            || (in_array($hook, $userMenuProfileHooks, true) && ! $hasTopbar);

        $context = match (true) {
            in_array($hook, $sidebarLogoHooks, true) => 'topbar',
            in_array($hook, $sidebarBodyHooks, true) => 'sidebar',
            in_array($hook, $userMenuProfileHooks, true) => 'user-menu',
            in_array($hook, $userMenuOuterHooks, true) => $hasTopbar ? 'topbar' : 'sidebar',
            default => 'topbar',
        };

        // Open direction follows the trigger's vertical position: hooks near the top
        // of the sidebar drop down, hooks in the footer area open upward.
        $sidebarTopHooks = [
            PanelsRenderHook::SIDEBAR_START,
            PanelsRenderHook::SIDEBAR_NAV_START,
        ];

        $placement = match (true) {
            $context === 'sidebar' && in_array($hook, $sidebarTopHooks, true) => 'bottom-end',
            $context === 'sidebar' => 'top-end',
            default => 'bottom-end',
        };

        $spacingKey = match ($hook) {
            PanelsRenderHook::SIDEBAR_NAV_START, PanelsRenderHook::SIDEBAR_NAV_END => 'sidebar-nav',
            PanelsRenderHook::SIDEBAR_START => 'sidebar-start',
            PanelsRenderHook::SIDEBAR_FOOTER => 'sidebar-footer',
            PanelsRenderHook::TOPBAR_START, PanelsRenderHook::TOPBAR_END => 'topbar-edge',
            PanelsRenderHook::USER_MENU_BEFORE => $hasTopbar ? 'user-menu-before' : 'none',
            PanelsRenderHook::USER_MENU_AFTER => $hasTopbar ? 'user-menu-after' : 'none',
            default => 'none',
        };

        $sidebarVariant = match ($context) {
            'sidebar' => match (true) {
                in_array($hook, $userMenuOuterHooks, true) => 'footer-item',
                default => 'nav-item',
            },
            default => null,
        };

        $hideWhenCollapsed = in_array($hook, $sidebarLogoHooks, true);

        return [
            'inSidebar' => $inSidebar,
            'context' => $context,
            'placement' => $placement,
            'spacingKey' => $spacingKey,
            'sidebarVariant' => $sidebarVariant,
            'hideWhenCollapsed' => $hideWhenCollapsed,
        ];
    }
}
