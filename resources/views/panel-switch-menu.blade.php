@php
    $layout = $panelSwitch->getTriggerLayout();
    $defaultIcon = 'heroicon-o-square-2-stack';
@endphp

<div @class([
    'fi-ps',
    '-mx-2' => $layout->spacingKey === 'sidebar-nav',
    'mx-2' => $layout->spacingKey === 'topbar-edge',
    '-me-2' => $layout->spacingKey === 'user-menu-before',
    '-ms-2' => $layout->spacingKey === 'user-menu-after',
])>
    @if ($isSimple)
        {{-- SIMPLE MODE: Dropdown --}}
        <x-filament::dropdown
            :teleport="$layout->shouldTeleport"
            :placement="$layout->placement"
        >
            <x-slot name="trigger">
                <x-filament-panel-switch::trigger :layout="$layout" />
            </x-slot>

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
        </x-filament::dropdown>
    @else
        {{-- MODAL MODE --}}
        <x-filament-panel-switch::trigger
            :layout="$layout"
            x-on:click="$dispatch('open-modal', { id: 'panel-switch' })"
        />

        <x-filament::modal
            id="panel-switch"
            teleport="body"
            :width="$modalWidth ?? ($isSlideOver ? \Filament\Support\Enums\Width::Medium : \Filament\Support\Enums\Width::Screen)"
            :alignment="$isSlideOver ? null : 'center'"
            :slide-over="$isSlideOver"
            :sticky-header="$isSlideOver"
            display-classes="block"
            :class="$isSlideOver ? '' : 'panel-switch-modal'"
        >
            <x-slot name="heading">
                {{ $heading }}
            </x-slot>

            <x-filament-panel-switch::panel-list
                :panels="$panels"
                :current-panel="$currentPanel"
                :labels="$labels"
                :icons="$icons"
                :dark-icons="$darkIcons"
                :icon-size="$iconSize"
                :render-icon-as-image="$renderIconAsImage"
                :item-style="$panelSwitch->getItemStyle()"
            />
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
