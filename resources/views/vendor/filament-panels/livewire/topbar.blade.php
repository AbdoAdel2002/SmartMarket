@php
    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $hasNavigation = filament()->hasNavigation();

    $homeUrl = filament()->getHomeUrl() ?: url('/');
    $storeUrl = url('/');

    $panelTitle = app()->getLocale() === 'ar' ? 'إدارة المتجر' : 'Store Admin';
    $visitStoreLabel = app()->getLocale() === 'ar' ? 'زيارة المتجر' : 'Visit Store';
@endphp

<div class="fi-topbar-ctn" dir="ltr" style="background-color: var(--fi-admin-bg-1); border-bottom: 1px solid var(--fi-admin-border); transition: background-color 0.3s ease;">
    <nav class="fi-topbar-custom-wrap" style="height: 4rem; max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 0 1rem;">
        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_START) }}
        {{-- LEFT (Clean Logo shifted left and larger) --}}
        <div class="fi-topbar-custom-start" style="display: flex; align-items: center; gap: 1rem; margin-left: -5rem;">

            <div class="fi-topbar-logo-link" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none;">
                <div style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(37, 99, 235, 0.4);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white" class="bi bi-bag-fill" viewBox="0 0 16 16">
                      <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5z"/>
                    </svg>
                </div>
                <span style="color: var(--fi-admin-text); font-size: 1.6rem; font-weight: 900; letter-spacing: -0.03em; line-height: 1;">
                    Market <span style="color: #3b82f6;">Hub</span>
                </span>
            </div>
        </div>
        
        <style>
            /* Override the annoying white background for the search bar in the custom wrapper */
            .custom-admin-search-wrapper .fi-input-wrp {
                background-color: var(--fi-admin-surface) !important;
                border: 1px solid var(--fi-admin-border) !important;
            }
            .custom-admin-search-wrapper input {
                background-color: transparent !important;
                color: var(--fi-admin-text) !important;
            }
            .custom-admin-search-wrapper .fi-input-wrp::after {
                background-color: var(--fi-admin-surface-hover) !important;
                color: var(--fi-admin-text) !important;
                border-left: 1px solid var(--fi-admin-border) !important;
            }
        </style>

        {{-- CENTER (Search Bar) --}}
        <div class="fi-topbar-custom-center" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" style="flex: 1; max-width: 600px; margin: 0 2rem;">
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_BEFORE) }}
            @if (filament()->isGlobalSearchEnabled() && filament()->getGlobalSearchPosition() === \Filament\Enums\GlobalSearchPosition::Topbar)
                <div class="custom-admin-search-wrapper" style="width: 100%;">
                    @livewire(\Filament\Livewire\GlobalSearch::class)
                </div>
            @endif
            {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::GLOBAL_SEARCH_AFTER) }}
        </div>

        {{-- RIGHT (AR/EN Toggle, Theme, User Avatar) --}}
        <div class="fi-topbar-custom-end" style="display: flex; align-items: center; gap: 1rem;">
            
            {{-- Language Switcher (Segmented) --}}
            <div style="display: flex; background: var(--fi-admin-bg-2); border-radius: 0.5rem; overflow: hidden; border: 1px solid var(--fi-admin-border);">
                <a href="{{ route('locale.switch', 'ar') }}" style="padding: 0.4rem 0.8rem; color: {{ app()->getLocale() === 'ar' ? 'white' : 'var(--fi-admin-text-soft)' }}; background: {{ app()->getLocale() === 'ar' ? '#2563eb' : 'transparent' }}; font-weight: bold; font-size: 0.75rem; text-decoration: none;">AR</a>
                <a href="{{ route('locale.switch', 'en') }}" style="padding: 0.4rem 0.8rem; color: {{ app()->getLocale() === 'en' ? 'white' : 'var(--fi-admin-text-soft)' }}; background: {{ app()->getLocale() === 'en' ? '#2563eb' : 'transparent' }}; font-weight: bold; font-size: 0.75rem; text-decoration: none;">EN</a>
            </div>

            {{-- Dark/Light Mode Toggle --}}
            <button type="button" title="Toggle Theme" style="background: var(--fi-admin-bg-2); color: var(--fi-admin-text-soft); border: 1px solid var(--fi-admin-border); padding: 0.5rem; border-radius: 0.5rem; cursor: pointer; display: flex; align-items: center; justify-content: center;" x-data="{
                toggleTheme() {
                    let theme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
                    if (theme === 'dark') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    }
                    window.dispatchEvent(new CustomEvent('theme-changed', { detail: theme }));
                }
            }" x-on:click="toggleTheme()">
                <svg x-show="!document.documentElement.classList.contains('dark')" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M6 .278a.77.77 0 0 1 .08.858 7.2 7.2 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277q.792-.001 1.533-.16a.79.79 0 0 1 .81.316.73.73 0 0 1-.031.893A8.35 8.35 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.75.75 0 0 1 6 .278"/>
                  <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.73 1.73 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.73 1.73 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.73 1.73 0 0 0 1.097-1.097zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.16 1.16 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.16 1.16 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732z"/>
                </svg>
                <svg x-show="document.documentElement.classList.contains('dark')" style="display:none;" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                  <path d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0M8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0m0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13m8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5M3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8m10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0m-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0m9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707M4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708"/>
                </svg>
            </button>

            {{-- User Button Dropdown --}}
            @if (filament()->auth()->check())
                <div x-data="{ open: false }" class="relative" style="position: relative;">
                    <button @click="open = !open" title="User Menu" style="background: var(--fi-admin-bg-2); border: 1px solid var(--fi-admin-border); cursor: pointer; padding: 0.3rem 0.6rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; color: var(--fi-admin-text);">
                        <div style="background: #f59e0b; color: white; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16">
                              <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            </svg>
                        </div>
                        <span style="font-weight: 600; font-size: 0.8rem;">{{ filament()->auth()->user()->name ?? 'Verox' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" fill="var(--fi-admin-text-soft)" viewBox="0 0 16 16">
                            <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                        </svg>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" style="display: none; position: absolute; right: 0; top: 100%; margin-top: 0.5rem; width: 12rem; background: var(--fi-admin-surface, #1f2937); border: 1px solid var(--db-border, #374151); border-radius: 0.5rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); z-index: 50; overflow: hidden;" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                        <form action="{{ filament()->getLogoutUrl() }}" method="post" style="margin: 0;">
                            @csrf
                            <button type="submit" style="width: 100%; text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }}; padding: 0.75rem 1rem; color: #ef4444; background: transparent; border: none; cursor: pointer; display: flex; align-items: center; gap: 0.5rem; font-weight: 600;" onmouseover="this.style.backgroundColor='rgba(239, 68, 68, 0.1)'" onmouseout="this.style.backgroundColor='transparent'">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-right" viewBox="0 0 16 16">
                                  <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0z"/>
                                  <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708z"/>
                                </svg>
                                <span>{{ app()->getLocale() === 'ar' ? 'تسجيل الخروج' : 'Log out' }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::TOPBAR_END) }}
    </nav>
    <x-filament-actions::modals />
</div>