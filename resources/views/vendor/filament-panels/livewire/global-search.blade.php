@php
    $debounce = filament()->getGlobalSearchDebounce();
    $keyBindings = filament()->getGlobalSearchKeyBindings();
    $suffix = filament()->getGlobalSearchFieldSuffix();

    $keyBindingsDirective = collect($keyBindings)
        ->map(fn (string $keyBinding): string => str_replace('+', '-', $keyBinding))
        ->implode('.');

    $hasResults = $results !== null;
@endphp

<div class="fi-global-search-ctn">
    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_START) }}

    <div
        x-data="{ isOpen: @js($hasResults) }"
        x-on:focus-first-global-search-result.stop="$el.querySelector('.fi-global-search-result-link')?.focus()"
        x-on:open-global-search-results.window="isOpen = true"
        x-on:keydown.escape.window="isOpen = false"
        class="fi-global-search"
        role="search"
    >
        <div x-id="['input', 'results']" class="fi-global-search-field">
            <label x-bind:for="$id('input')" class="fi-sr-only">
                {{ __('filament-panels::global-search.field.label') }}
            </label>

            <div class="fi-global-search-wrapper">
                <div class="fi-global-search-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" width="18" height="18">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </div>

                <input
                    autocomplete="off"
                    maxlength="1000"
                    placeholder="{{ __('filament-panels::global-search.field.placeholder') }}"
                    type="search"
                    wire:key="global-search.field.input"
                    x-bind:id="$id('input')"
                    x-on:focus="isOpen = true"
                    x-on:keydown.down.prevent.stop="$dispatch('focus-first-global-search-result')"
                    wire:model.live.debounce.{{ $debounce }}="search"
                    @if (filled($keyBindingsDirective))
                        x-mousetrap.global.{{ $keyBindingsDirective }}="document.getElementById($id('input'))?.focus()"
                    @endif
                    x-bind:aria-expanded="isOpen ? 'true' : 'false'"
                    x-bind:aria-controls="$id('results')"
                    aria-autocomplete="list"
                    class="fi-global-search-input"
                />

                @if ($suffix)
                    <span class="fi-global-search-suffix">
                        {{ $suffix }}
                    </span>
                @endif
            </div>
        </div>

        @if ($hasResults)
            <div
                x-cloak
                x-show="isOpen"
                x-on:click.away="isOpen = false"
                x-on:keydown.up.prevent="$focus.wrap().previous()"
                x-on:keydown.down.prevent="$focus.wrap().next()"
                x-transition:enter-start="fi-transition-enter-start"
                x-transition:leave-end="fi-transition-leave-end"
                x-bind:id="$id('results')"
                class="fi-global-search-results"
            >
                @if ($results->getCategories()->isEmpty())
                    <p class="fi-global-search-empty">
                        {{ __('filament-panels::global-search.no_results_message') }}
                    </p>
                @else
                    <ul class="fi-global-search-results-list">
                        @foreach ($results->getCategories() as $group => $groupedResults)
                            <li class="fi-global-search-group">
                                <h3 class="fi-global-search-group-label">{{ $group }}</h3>
                                <ul class="fi-global-search-group-items">
                                    @foreach ($groupedResults as $result)
                                        @php
                                            $resultVisibleActions = $result->getVisibleActions();
                                            $details = $result->details ?? [];
                                            $detailsAreAssoc = \Illuminate\Support\Arr::isAssoc($details);
                                        @endphp

                                        <li class="fi-global-search-result" role="option">
                                            <a
                                                {{ \Filament\Support\generate_href_html($result->url) }}
                                                x-on:click="isOpen = false"
                                                class="fi-global-search-result-link"
                                            >
                                                <span class="fi-global-search-result-title">{{ $result->title }}</span>

                                                @if (filled($details))
                                                    <span class="fi-global-search-result-details">
                                                        @foreach ($details as $label => $value)
                                                            {{ is_string($label) ? $label . ': ' : '' }}{{ $value }}
                                                        @endforeach
                                                    </span>
                                                @endif
                                            </a>

                                            @if (filled($resultVisibleActions))
                                                <div class="fi-global-search-result-actions">
                                                    @foreach ($resultVisibleActions as $action)
                                                        {{ $action }}
                                                    @endforeach
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif
    </div>

    {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_END) }}
</div>
