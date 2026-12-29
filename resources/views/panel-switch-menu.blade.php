@php
    $layout = $panelSwitch->getTriggerLayout();
    $currentPanel = $panelSwitch->getCurrentPanel();
    $panels = $panelSwitch->getPanels();
    $labels = $panelSwitch->getLabels();
    $icons = $panelSwitch->getIcons();
    $darkIcons = $panelSwitch->getDarkIcons();
    $isSlideOver = $panelSwitch->isSlideOver();
    $heading = $panelSwitch->getModalHeading();
    $customTrigger = $panelSwitch->renderTrigger($layout);
    $customItems = $panelSwitch->renderItems();
    $defaultIcon = 'heroicon-o-square-2-stack';
@endphp

<div
    @if ($layout->spacingKey === 'sidebar-nav' && $layout->isSidebarCollapsible)
        x-bind:class="{ '-mx-2': $store.sidebar.isOpen, 'mx-auto w-full max-w-10': ! $store.sidebar.isOpen }"
    @endif
    @class([
        'fi-ps',
        '-mx-2' => $layout->spacingKey === 'sidebar-nav',
        'mx-4 mt-3' => $layout->spacingKey === 'sidebar-start',
        'mx-4 mb-3 border-t border-gray-950/5 pt-3 dark:border-white/10' => $layout->spacingKey === 'sidebar-footer',
        'mx-2' => $layout->spacingKey === 'topbar-edge',
        '-me-2' => $layout->spacingKey === 'user-menu-before',
        '-ms-2' => $layout->spacingKey === 'user-menu-after',
    ])
>
    @if ($panelSwitch->isDropdown())
        {{-- DROPDOWN MODE --}}
        <x-filament::dropdown
            :teleport="$layout->shouldTeleport"
            :placement="$layout->placement"
        >
            <x-slot name="trigger">
                @if ($customTrigger)
                    {{ $customTrigger }}
                @else
                    <x-filament-panel-switch::trigger :layout="$layout" />
                @endif
            </x-slot>

            @if ($customItems)
                {{ $customItems }}
            @else
                <x-filament::dropdown.list>
                    @foreach ($panels as $id => $url)
                        @php
                            $isCurrentPanel = $id === $currentPanel->getId();
                            $panelLabel = $labels[$id] ?? str($id)->ucfirst();
                            $panelIcon = $icons[$id] ?? $defaultIcon;
                            $panelDarkIcon = $darkIcons[$id] ?? null;
                        @endphp

                        <span x-data="{ get isDark() { return $store.theme === 'dark' || ($store.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches) } }" class="contents">
                            @if ($isCurrentPanel)
                                <x-filament::dropdown.list.item
                                    :icon="$panelIcon"
                                    icon-color="primary"
                                    color="primary"
                                    tag="div"
                                    class="pointer-events-none"
                                    x-show="!isDark"
                                >
                                    <span class="flex items-center justify-between gap-x-2 w-full">
                                        <span class="text-primary-600 dark:text-primary-400">{{ $panelLabel }}</span>
                                        <x-filament::icon
                                            icon="heroicon-m-check"
                                            class="h-4 w-4 text-primary-600 dark:text-primary-400"
                                        />
                                    </span>
                                </x-filament::dropdown.list.item>
                                <x-filament::dropdown.list.item
                                    :icon="$panelDarkIcon ?? $panelIcon"
                                    icon-color="primary"
                                    color="primary"
                                    tag="div"
                                    class="pointer-events-none"
                                    x-show="isDark"
                                    x-cloak
                                >
                                    <span class="flex items-center justify-between gap-x-2 w-full">
                                        <span class="text-primary-600 dark:text-primary-400">{{ $panelLabel }}</span>
                                        <x-filament::icon
                                            icon="heroicon-m-check"
                                            class="h-4 w-4 text-primary-600 dark:text-primary-400"
                                        />
                                    </span>
                                </x-filament::dropdown.list.item>
                            @else
                                <x-filament::dropdown.list.item
                                    :href="$url"
                                    :icon="$panelIcon"
                                    tag="a"
                                    x-show="!isDark"
                                >
                                    {{ $panelLabel }}
                                </x-filament::dropdown.list.item>
                                <x-filament::dropdown.list.item
                                    :href="$url"
                                    :icon="$panelDarkIcon ?? $panelIcon"
                                    tag="a"
                                    x-show="isDark"
                                    x-cloak
                                >
                                    {{ $panelLabel }}
                                </x-filament::dropdown.list.item>
                            @endif
                        </span>
                    @endforeach
                </x-filament::dropdown.list>
            @endif
        </x-filament::dropdown>
    @else
        {{-- MODAL MODE --}}
        @if ($customTrigger)
            <span
                class="contents"
                x-on:click="$dispatch('open-modal', { id: 'panel-switch' })"
            >{{ $customTrigger }}</span>
        @else
            <x-filament-panel-switch::trigger
                :layout="$layout"
                x-on:click="$dispatch('open-modal', { id: 'panel-switch' })"
            />
        @endif

        <x-filament::modal
            id="panel-switch"
            teleport="body"
            :width="$panelSwitch->getModalWidth()"
            :alignment="$isSlideOver ? null : 'center'"
            :slide-over="$isSlideOver"
            :slide-over-position="$panelSwitch->getSlideOverPosition()"
            :sticky-header="$isSlideOver"
            display-classes="block"
            :class="$isSlideOver ? '' : 'panel-switch-modal'"
        >
            <x-slot name="heading">
                {{ $heading }}
            </x-slot>

            @if ($customItems)
                {{ $customItems }}
            @else
                <x-filament-panel-switch::panel-list
                    :panels="$panels"
                    :current-panel="$currentPanel"
                    :labels="$labels"
                    :icons="$icons"
                    :dark-icons="$darkIcons"
                    :icon-size="$panelSwitch->getIconSize()"
                    :render-icon-as-image="$panelSwitch->getRenderIconAsImage()"
                    :item-style="$panelSwitch->getItemStyle()"
                    :card-width="$panelSwitch->getCardWidth()"
                    :card-height="$panelSwitch->getCardHeight()"
                />
            @endif
        </x-filament::modal>
    @endif
</div>

@once
    @unless($isSlideOver)
        <style>
            .panel-switch-modal .fi-modal-content {
                align-items: center !important;
                justify-content: center !important;
            }
        </style>
    @endunless
@endonce
