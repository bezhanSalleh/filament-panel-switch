@props([
    'panels',
    'currentPanel',
    'labels' => [],
    'icons' => [],
    'darkIcons' => [],
    'iconSize' => 32,
    'renderIconAsImage' => false,
    'itemStyle' => \BezhanSalleh\PanelSwitch\Enums\ItemStyle::Cards,
    'cardWidth' => '9rem',
    'cardHeight' => null,
])

@php
    use BezhanSalleh\PanelSwitch\Enums\ItemStyle;

    $isList = $itemStyle === ItemStyle::List;
    $defaultIcon = 'heroicon-o-square-2-stack';
    $tag = $isList ? 'ul' : 'div';
    $tagClasses = $isList
        ? 'space-y-2'
        : 'flex flex-wrap items-stretch justify-center gap-3';
@endphp

<{{ $tag }} class="{{ $tagClasses }}">
    @foreach ($panels as $id => $url)
        @php
            $isCurrentPanel = $id === $currentPanel->getId();
            $panelLabel = $labels[$id] ?? str($id)->ucfirst();
            $itemRenderAsImage = $renderIconAsImage && isset($icons[$id]);
            $panelIcon = $icons[$id] ?? $defaultIcon;
            $panelDarkIcon = $darkIcons[$id] ?? null;
        @endphp

        @if ($isList)
            <li>
                <a
                    href="{{ $url }}"
                    @class([
                        'panel-switch-item flex items-center gap-x-4 p-3 rounded-xl transition duration-75',
                        'hover:bg-gray-50 dark:hover:bg-white/5' => ! $isCurrentPanel,
                        'bg-primary-50 dark:bg-primary-400/10 pointer-events-none' => $isCurrentPanel,
                    ])
                >
                    <x-filament-panel-switch::panel-icon
                        :icon="$panelIcon"
                        :dark-icon="$panelDarkIcon"
                        :render-as-image="$itemRenderAsImage"
                        @class([
                            'h-10 w-10 shrink-0 rounded-lg object-cover' => $itemRenderAsImage,
                            'h-6 w-6 shrink-0' => ! $itemRenderAsImage,
                            'text-gray-400 dark:text-gray-500' => ! $itemRenderAsImage && ! $isCurrentPanel,
                            'text-primary-600 dark:text-primary-400' => ! $itemRenderAsImage && $isCurrentPanel,
                        ])
                        :alt="$panelLabel"
                    />

                    <span
                        @class([
                            'flex-1 text-sm font-medium',
                            'text-gray-700 dark:text-gray-200' => ! $isCurrentPanel,
                            'text-primary-600 dark:text-primary-400' => $isCurrentPanel,
                        ])
                    >
                        {{ $panelLabel }}
                    </span>

                    @if ($isCurrentPanel)
                        <x-filament::icon
                            icon="heroicon-m-check-circle"
                            class="h-5 w-5 shrink-0 text-primary-600 dark:text-primary-400"
                        />
                    @else
                        <x-filament::icon
                            icon="heroicon-m-chevron-right"
                            class="h-5 w-5 shrink-0 text-gray-400 dark:text-gray-500 rtl:rotate-180"
                        />
                    @endif
                </a>
            </li>
        @else
            <a
                href="{{ $url }}"
                @class([
                    'panel-switch-card group relative flex max-w-full flex-col items-center justify-center gap-y-3 rounded-xl p-4 shadow-sm ring-1 transition duration-75',
                    'ring-primary-600 bg-primary-50 dark:ring-primary-400 dark:bg-primary-400/10 pointer-events-none' => $isCurrentPanel,
                    'ring-gray-950/10 bg-white hover:ring-primary-600 dark:ring-white/10 dark:bg-white/5 dark:hover:ring-primary-400' => ! $isCurrentPanel,
                ])
                @style([
                    "width: {$cardWidth}",
                    "height: {$cardHeight}" => filled($cardHeight),
                ])
            >
                @if ($isCurrentPanel)
                    <x-filament::icon
                        icon="heroicon-s-check-circle"
                        class="absolute top-2 end-2 h-4 w-4 text-primary-600 dark:text-primary-400"
                    />
                @endif

                <x-filament-panel-switch::panel-icon
                    :icon="$panelIcon"
                    :dark-icon="$panelDarkIcon"
                    :render-as-image="$itemRenderAsImage"
                    @class([
                        'shrink-0 group-hover:scale-105 transition-transform duration-75 ease-in',
                        'rounded-lg object-cover panel-switch-card-image' => $itemRenderAsImage,
                        'panel-switch-card-icon' => ! $itemRenderAsImage,
                        'text-primary-600 dark:text-primary-400' => ! $itemRenderAsImage,
                    ])
                    :style="'width: ' . $iconSize . 'px; height: ' . $iconSize . 'px;'"
                    :alt="$panelLabel"
                />

                <span
                    @class([
                        'panel-switch-card-title text-sm font-medium text-center break-words',
                        'text-gray-700 dark:text-gray-200' => ! $isCurrentPanel,
                        'text-primary-600 dark:text-primary-400' => $isCurrentPanel,
                    ])
                >
                    {{ $panelLabel }}
                </span>
            </a>
        @endif
    @endforeach
</{{ $tag }}>
