<?php

use Illuminate\Support\Str;

return [

    'domain' => env('HORIZON_DOMAIN'),

    'path' => env('HORIZON_PATH', 'horizon'),

    'middleware' => ['web', 'auth:sanctum'],

    'env' => env('HORIZON_ENV'),

    'queue' => env('HORIZON_QUEUE', 'default'),

    'balance' => env('HORIZON_BALANCE', 'auto'),

    'maxProcesses' => env('HORIZON_MAX_PROCESSES', 10),

    'maxTime' => 3600,

    'maxJobs' => 0,

    'maxTries' => 3,

    'maxExceptions' => 3,

    'retryUntil' => 3600,

    'timeout' => 60,

    'sleep' => 3,

    'maxBatchSize' => 100,

    'maxBatchJobs' => 100,

    'supervisor' => [

        'balance' => Str::of(env('HORIZON_BALANCE', 'auto'))->lower()->exactly('auto') ? 'auto' : env('HORIZON_BALANCE', 'simple'),

        'maxProcesses' => env('HORIZON_MAX_PROCESSES', 10),

        'maxTime' => 3600,

        'maxJobs' => 0,

        'maxTries' => 3,

        'maxExceptions' => 3,

        'memory' => 512,

        'longRun' => 60,

        'sleep' => 3,

        'maxBatchSize' => 100,

        'suppressCart' => true,

    ],

    'scopes' => [

        'default',

        'high',

        'low',

    ],

    'waits' => [

        'redis:default' => 60,

        'redis:high' => 3,

        'redis:low' => 60,

    ],

    'metrics' => [

        'refresh_interval' => 60,

    ],

    'trim' => [

        'recentJobs' => 1440,

        'pendingJobs' => 1440,

        'completedJobs' => 1440,

        'failedJobs' => 10080,

    ],

    'alarms' => [

        'size' => 1000,

        'time' => 60,

    ],

    'fast_termination' => true,

    'horizontal' => [

        'enabled' => true,

        'timeout' => 60,

    ],

    'monitoring' => [

        'default' => true,

        'longPolling' => true,

    ],

];