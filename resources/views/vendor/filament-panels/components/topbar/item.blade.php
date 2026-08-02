@props([
    'active' => false,
    'activeIcon' => null,
    'badge' => null,
    'badgeColor' => null,
    'badgeTooltip' => null,
    'icon' => null,
    'shouldOpenUrlInNewTab' => false,
    'url' => null,
])

@php
    $hasUrl = filled($url);
    $tag = $hasUrl ? 'a' : 'button';
    $resolvedIcon = ($active && $activeIcon) ? $activeIcon : $icon;
@endphp

<li {{ $attributes->class(['fi-topbar-item']) }}>
    <{{ $tag }}
        @if ($hasUrl)
            {{ \Filament\Support\generate_href_html($url, $shouldOpenUrlInNewTab) }}
            @if ($active)
                aria-current="page"
            @endif
        @else
            type="button"
            aria-haspopup="menu"
        @endif
        @class(['fi-topbar-item-btn', 'is-active' => $active])
    >
        @if (filled($resolvedIcon))
            {{ \Filament\Support\generate_icon_html(
                $resolvedIcon,
                attributes: (new \Illuminate\View\ComponentAttributeBag)->class(['fi-topbar-item-icon'])
            ) }}
        @endif

        <span class="fi-topbar-item-label">
            {{ $slot }}
        </span>

        @if (filled($badge))
            <x-filament::badge :color="$badgeColor" size="sm" :tooltip="$badgeTooltip">
                {{ $badge }}
            </x-filament::badge>
        @endif
    </{{ $tag }}>
</li>
