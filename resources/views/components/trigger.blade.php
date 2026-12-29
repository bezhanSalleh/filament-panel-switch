@props(['layout'])

@if ($layout->triggerShell === 'dropdown-list-item')
    @if ($layout->renderIconAsImage)
        <x-filament::dropdown.list.item
            :image="$layout->icon"
            {{ $attributes->class(['fi-ps-trigger']) }}
        >
            {{ $layout->label }}
        </x-filament::dropdown.list.item>
    @elseif ($layout->hasVisual)
        <x-filament::dropdown.list.item
            :icon="$layout->icon"
            icon-alias="panels::panel-switch-trigger"
            {{ $attributes->class(['fi-ps-trigger']) }}
        >
            {{ $layout->label }}
        </x-filament::dropdown.list.item>
    @else
        <button {{ $attributes->class(['fi-dropdown-list-item fi-ps-trigger']) }}>
            <span class="fi-dropdown-list-item-label">{{ $layout->label }}</span>
        </button>
    @endif
@else
    @php
        $isChip = $layout->renderContext === 'topbar';

        $iconClasses = match (true) {
            $layout->renderIconAsImage && $layout->sidebarVariant !== null => 'h-6 w-6 shrink-0 rounded-full object-cover',
            $layout->renderIconAsImage => 'h-5 w-5 shrink-0 rounded-full object-cover',
            $layout->sidebarVariant !== null => 'h-6 w-6 shrink-0 text-gray-400 dark:text-gray-500',
            default => 'h-5 w-5 shrink-0 text-gray-500 dark:text-gray-400',
        };
    @endphp

    <button
        type="button"
        aria-label="{{ $layout->label }}"
        @if (! $layout->hasLabel)
            x-tooltip="{ content: @js($layout->label), theme: $store.theme }"
        @elseif ($layout->isSidebarCollapsible)
            x-tooltip="$store.sidebar.isOpen ? false : { content: @js($layout->label), placement: document.dir === 'rtl' ? 'left' : 'right', theme: $store.theme }"
        @endif
        @if ($layout->shouldHideWhenCollapsed)
            x-show="$store.sidebar.isOpen"
            x-cloak
        @endif
        {{
            $attributes->class([
                'fi-ps-trigger',
                'flex shrink-0 items-center h-9 gap-x-2 transition duration-75 outline-none bg-gray-100 dark:bg-gray-800' => $isChip,
                'w-9 justify-center' => $isChip && ! $layout->hasLabel,
                'px-3' => $isChip && $layout->hasLabel,
                'rounded-full' => $isChip && $layout->isCircular,
                'rounded-lg' => $isChip && ! $layout->isCircular,
                'fi-sidebar-item-btn w-full hover:bg-gray-100 focus-visible:bg-gray-100 dark:hover:bg-white/5 dark:focus-visible:bg-white/5' => $layout->sidebarVariant === 'nav-item',
                'fi-sidebar-database-notifications-btn' => $layout->sidebarVariant === 'footer-item',
            ])
        }}
    >
        @if ($layout->hasVisual)
            <x-filament-panel-switch::panel-icon
                :icon="$layout->icon"
                :dark-icon="$layout->darkIcon"
                :render-as-image="$layout->renderIconAsImage"
                :alt="$layout->label"
                @class([$iconClasses])
            />
        @endif

        @if ($layout->hasLabel)
            <span
                @if ($layout->isSidebarCollapsible)
                    x-show="$store.sidebar.isOpen"
                @endif
                @class([
                    'text-sm font-medium text-gray-700 dark:text-gray-200' => $isChip,
                    'fi-sidebar-item-label text-start' => $layout->sidebarVariant === 'nav-item',
                    'fi-sidebar-database-notifications-btn-label' => $layout->sidebarVariant === 'footer-item',
                ])
            >{{ $layout->label }}</span>
        @endif
    </button>
@endif
