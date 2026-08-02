<?php

return [
    'title' => config('app.name').' API',
    'version' => '1.0.0',
    'description' => 'E-commerce API with Sanctum authentication',

    'servers' => [
        [
            'url' => env('APP_URL', 'http://127.0.0.1:9001'),
            'description' => env('APP_ENV') === 'production' ? 'Production' : 'Development',
        ],
    ],

    'auth' => [
        'type' => 'bearerAuth',
        'format' => 'Bearer {token}',
        'description' => 'Use the token from /api/auth/login or /api/auth/register',
    ],

    'endpoints' => [
        'auth' => [
            'login' => [
                'method' => 'POST',
                'path' => '/api/auth/login',
                'description' => 'Login with email and password',
                'body' => [
                    'email' => 'required|email',
                    'password' => 'required|string',
                ],
                'response' => [
                    'token' => 'string',
                    'token_type' => 'Bearer',
                    'expires_at' => 'ISO8601 datetime',
                    'user' => ['id', 'name', 'email', 'role'],
                ],
            ],
            'register' => [
                'method' => 'POST',
                'path' => '/api/auth/register',
                'description' => 'Register new user account',
                'body' => [
                    'name' => 'required|string',
                    'email' => 'required|email|unique',
                    'password' => 'required|string|min:8',
                ],
                'response' => [
                    'token' => 'string',
                    'token_type' => 'Bearer',
                    'user' => ['id', 'name', 'email'],
                ],
            ],
            'logout' => [
                'method' => 'POST',
                'path' => '/api/auth/logout',
                'description' => 'Logout and revoke token',
                'auth' => true,
            ],
            'me' => [
                'method' => 'GET',
                'path' => '/api/auth/me',
                'description' => 'Get current user info',
                'auth' => true,
                'response' => ['user', 'abilities'],
            ],
        ],

        'products' => [
            'list' => [
                'method' => 'GET',
                'path' => '/api/products',
                'description' => 'List products with pagination',
                'params' => [
                    'page' => 'integer',
                    'limit' => 'integer|max:50',
                    'category_id' => 'integer',
                    'search' => 'string',
                ],
                'response' => [
                    'data' => [['id', 'name', 'slug', 'price', 'stock_quantity', 'status']],
                    'meta' => ['current_page', 'last_page', 'total'],
                ],
            ],
        ],

        'orders' => [
            'list' => [
                'method' => 'GET',
                'path' => '/api/orders',
                'description' => 'List user orders',
                'auth' => true,
                'params' => ['page', 'limit', 'status'],
            ],
            'create' => [
                'method' => 'POST',
                'path' => '/api/orders',
                'description' => 'Create order from cart',
                'auth' => true,
                'body' => [
                    'shipping_address_id' => 'required|exists:addresses,id',
                    'billing_address_id' => 'nullable|exists:addresses,id',
                    'payment_method' => 'required|in:cod,stripe,paymob',
                    'notes' => 'nullable|string',
                ],
            ],
        ],
    ],

    'rate_limits' => [
        'auth' => '5-per-minute',
        'api' => '60-per-minute',
        'public' => '30-per-minute',
    ],

    'error_codes' => [
        401 => 'Unauthorized - Invalid or missing token',
        403 => 'Forbidden - Insufficient permissions',
        404 => 'Not found',
        422 => 'Validation error',
        429 => 'Rate limit exceeded',
        500 => 'Server error',
    ],
];
