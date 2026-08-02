<?php

namespace App\Providers;

use Illuminate\Cache\CacheManager;
use Illuminate\Cache\DatabaseStore;
use Illuminate\Cache\RedisStore;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Contracts\Cache\Store as StoreContract;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;
use Predis\Client as PredisClient;

class CacheServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->resolving(CacheManager::class, function ($manager) {
            $this->registerCustomStore($manager);
        });
    }

    private function registerCustomStore(CacheManager $manager): void
    {
        $manager->extend('redis-fallback', function ($app) {
            $prefix = $app['config']['cache.prefix'] ?? 'laravel-cache-';

            return $this->createRedisFallbackStore($prefix);
        });
    }

    private function createRedisFallbackStore(string $prefix): StoreContract
    {
        try {
            if ($this->isRedisAvailable()) {
                return $this->createRedisStore($prefix);
            }
        } catch (\Throwable $e) {
            Log::warning('Redis unavailable, falling back to database cache', [
                'error' => $e->getMessage(),
            ]);
        }

        return $this->createDatabaseStore($prefix);
    }

    private function isRedisAvailable(): bool
    {
        try {
            $client = $this->createPredisClient();
            $client->connect();
            $client->ping();

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function createPredisClient(): PredisClient
    {
        return new PredisClient([
            'scheme' => 'tcp',
            'host' => config('cache.stores.redis.connection.host', '127.0.0.1'),
            'port' => config('cache.stores.redis.connection.port', 6379),
        ]);
    }

    private function createRedisStore(string $prefix): Store
    {
        $client = $this->createPredisClient();

        return new RedisStore(
            $client,
            $prefix,
            config('cache.stores.redis.lock_connection', 'default')
        );
    }

    private function createDatabaseStore(string $prefix): Store
    {
        $connection = config('cache.stores.redis_fallback.database_connection');
        $table = config('cache.stores.redis_fallback.table', 'cache');

        return new DatabaseStore(
            DB::connection($connection),
            $table,
            $prefix
        );
    }
}
