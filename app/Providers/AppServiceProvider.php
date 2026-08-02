<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'local') {
            URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();
        
        \Filament\Notifications\Livewire\Notifications::alignment(\Filament\Support\Enums\Alignment::Center);
        \Filament\Notifications\Livewire\Notifications::verticalAlignment(\Filament\Support\Enums\VerticalAlignment::Center);

        \Filament\Notifications\Notification::configureUsing(function (\Filament\Notifications\Notification $notification): void {
            $notification->duration(1500);
        });

        \Filament\Support\Facades\FilamentView::registerRenderHook(
            'panels::head.end',
            fn (): string => \Illuminate\Support\Facades\Blade::render('<style>
                /* ── Notifications: center-screen, premium style ── */
                .fi-no {
                    position: fixed !important;
                    inset: 0 !important;
                    display: flex !important;
                    flex-direction: column !important;
                    align-items: center !important;
                    justify-content: center !important;
                    pointer-events: none !important;
                    z-index: 9999 !important;
                    padding: 1.5rem !important;
                }

                .fi-no-notification {
                    pointer-events: auto !important;
                    width: 100% !important;
                    max-width: 400px !important;
                    margin-bottom: 0.75rem !important;
                    border-radius: 1rem !important;
                    overflow: hidden !important;
                    backdrop-filter: blur(16px) !important;
                    border: 1px solid rgba(255, 255, 255, 0.12) !important;
                    box-shadow:
                        0 0 0 1px rgba(0,0,0,0.06),
                        0 10px 30px rgba(0,0,0,0.2),
                        0 30px 60px rgba(0,0,0,0.15) !important;
                    animation: notifyPop 0.45s cubic-bezier(0.34, 1.56, 0.64, 1) forwards !important;
                }

                @keyframes notifyPop {
                    0%   { opacity: 0; transform: scale(0.7) translateY(12px); }
                    100% { opacity: 1; transform: scale(1) translateY(0); }
                }

                /* ── Modals: smooth 3D entry, keep Filament\'s own positioning ── */
                .fi-modal-window {
                    border-radius: 1.25rem !important;
                    overflow: hidden !important;
                    border: 1px solid rgba(255,255,255,0.08) !important;
                    box-shadow:
                        0 0 0 1px rgba(0,0,0,0.05),
                        0 20px 60px rgba(0,0,0,0.25),
                        0 60px 80px rgba(0,0,0,0.15) !important;
                    animation: modalSlideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards !important;
                }

                @keyframes modalSlideIn {
                    0%   { opacity: 0; transform: translateY(24px) scale(0.96); }
                    100% { opacity: 1; transform: translateY(0) scale(1); }
                }

                /* ── Form fields: cleaner, more spacious ── */
                .fi-fo-field-wrp {
                    margin-bottom: 0.25rem;
                }

                .fi-input-wrp {
                    border-radius: 0.625rem !important;
                    border: 1.5px solid rgba(148,163,184,0.25) !important;
                    transition: border-color 0.2s, box-shadow 0.2s !important;
                }

                .fi-input-wrp:focus-within {
                    border-color: rgba(59,130,246,0.6) !important;
                    box-shadow: 0 0 0 3px rgba(59,130,246,0.15) !important;
                }

                /* ── Save / Cancel buttons at bottom of modal ── */
                .fi-ac-btn-action[data-type="submit"],
                .fi-ac-btn-action[wire\\:click*="save"],
                button[type="submit"].fi-btn {
                    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
                    color: #fff !important;
                    border-radius: 0.625rem !important;
                    font-weight: 700 !important;
                    padding: 0.55rem 1.5rem !important;
                    border: none !important;
                    box-shadow: 0 4px 14px rgba(37,99,235,0.35) !important;
                    transition: all 0.2s !important;
                }

                /* ── Section headings in modals ── */
                .fi-section-header-ctn {
                    background: rgba(59,130,246,0.05) !important;
                    border-radius: 0.75rem 0.75rem 0 0 !important;
                    border-bottom: 1px solid rgba(148,163,184,0.15) !important;
                    padding: 0.875rem 1rem !important;
                }
            </style>')
        );

        $this->registerRateLimiters();
        $this->registerApiRoutes();

        View::composer('*', function ($view): void {
            if (
                app()->runningInConsole()
                || ! request()
                || ! Schema::hasTable('categories')
                || ! Schema::hasTable('carts')
            ) {
                $view->with('headerCategories', collect());
                $view->with('cartItemCount', 0);
                $view->with('wishlistCount', 0);
                $view->with('ordersCount', 0);

                return;
            }

            $headerCategories = Category::query()
                ->visible()
                ->orderByRaw('COALESCE(parent_id, 0) = 0 DESC')
                ->orderBy('name')
                ->get();

            $cartCountQuery = Cart::query()->withCount('items');
            if (auth()->check()) {
                $cartCountQuery->where('user_id', auth()->id());
            } elseif (request()->hasSession()) {
                $cartCountQuery
                    ->whereNull('user_id')
                    ->where('session_id', request()->session()->getId());
            }

            $cartItemCount = (int) optional($cartCountQuery->first())->items_count;

            $wishlistCount = 0;
            if (auth()->check()) {
                $wishlistCount = (int) auth()->user()->wishlistProducts()->count();
            }

            $ordersCount = 0;
            if (auth()->check()) {
                $ordersCount = (int) auth()->user()->orders()->count();
            }

            $view->with('headerCategories', $headerCategories);
            $view->with('cartItemCount', $cartItemCount);
            $view->with('wishlistCount', $wishlistCount);
            $view->with('ordersCount', $ordersCount);
        });
    }

    protected function registerRateLimiters(): void
    {
        RateLimiter::for('webhooks', function (Request $request) {
            $key = $request->ip().'|webhooks';
            $limit = match ($request->path()) {
                'webhooks/stripe' => Limit::perMinute(30)->by($key),
                'webhooks/paymob' => Limit::perMinute(30)->by($key),
                default => Limit::perMinute(60)->by($key),
            };

            return $limit;
        });

        RateLimiter::for('api', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();

            return Limit::perMinute(120)->by('api:'.$key);
        });

        RateLimiter::for('auth', function (Request $request) {
            $key = $request->ip();

            return Limit::perMinute(10)->by('auth:'.$key);
        });

        RateLimiter::for('public', function (Request $request) {
            $key = $request->ip();

            return Limit::perMinute(60)->by('public:'.$key);
        });
    }

    private function registerApiRoutes(): void
    {
        Route::get('/api/docs', function () {
            $config = config('api');

            return response()->json([
                'openapi' => '3.0.0',
                'info' => [
                    'title' => $config['title'],
                    'version' => $config['version'],
                    'description' => $config['description'],
                ],
                'servers' => $config['servers'],
                'paths' => $this->generateOpenApiPaths($config),
                'components' => [
                    'securitySchemes' => [
                        'bearerAuth' => [
                            'type' => 'http',
                            'scheme' => 'bearer',
                            'description' => 'Use token from /api/auth/login',
                        ],
                    ],
                    'schemas' => $this->generateSchemas(),
                ],
            ]);
        })->name('api.docs');

        Route::get('/api/docs/json', function () {
            return response()->json(config('api'));
        })->name('api.docs.json');
    }

    private function generateOpenApiPaths(array $config): array
    {
        $paths = [];

        foreach ($config['endpoints'] as $group => $endpoints) {
            foreach ($endpoints as $name => $endpoint) {
                $path = $endpoint['path'];
                $method = strtolower($endpoint['method']);
                $paths[$path][$method] = [
                    'summary' => ucfirst($group).' '.ucfirst($name),
                    'description' => $endpoint['description'] ?? '',
                    'tags' => [$group],
                    'security' => ($endpoint['auth'] ?? false) ? [['bearerAuth']] : [],
                    'parameters' => $this->generateParameters($endpoint['params'] ?? []),
                    'requestBody' => $this->generateRequestBody($endpoint['body'] ?? []),
                    'responses' => [
                        '200' => ['description' => 'Success'],
                        '401' => ['description' => 'Unauthorized'],
                        '422' => ['description' => 'Validation Error'],
                    ],
                ];
            }
        }

        return $paths;
    }

    private function generateParameters(array $params): array
    {
        $parameters = [];
        foreach ($params as $name => $type) {
            $parameters[] = [
                'name' => $name,
                'in' => 'query',
                'schema' => ['type' => $this->mapType($type)],
                'description' => $type,
            ];
        }

        return $parameters;
    }

    private function generateRequestBody(array $body): ?array
    {
        if (empty($body)) {
            return null;
        }

        $schema = ['type' => 'object', 'properties' => []];
        foreach ($body as $field => $type) {
            $schema['properties'][$field] = [
                'type' => $this->mapType($type),
                'description' => $type,
            ];
        }

        return [
            'required' => true,
            'content' => [
                'application/json' => ['schema' => $schema],
            ],
        ];
    }

    private function generateSchemas(): array
    {
        return [
            'User' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'name' => ['type' => 'string'],
                    'email' => ['type' => 'string', 'format' => 'email'],
                    'role' => ['type' => 'string'],
                ],
            ],
            'Product' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'name' => ['type' => 'string'],
                    'slug' => ['type' => 'string'],
                    'price' => ['type' => 'number'],
                    'stock_quantity' => ['type' => 'integer'],
                ],
            ],
            'Order' => [
                'type' => 'object',
                'properties' => [
                    'id' => ['type' => 'integer'],
                    'order_number' => ['type' => 'string'],
                    'status' => ['type' => 'string'],
                    'total_amount' => ['type' => 'number'],
                ],
            ],
        ];
    }

    private function mapType(string $type): string
    {
        $type = explode('|', $type)[0];

        return match ($type) {
            'integer' => 'integer',
            'string' => 'string',
            'email' => 'string',
            'float', 'double' => 'number',
            'boolean' => 'boolean',
            default => 'string',
        };
    }
}
