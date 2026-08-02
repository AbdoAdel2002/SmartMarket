<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class HealthController extends Controller
{
    public function check(): JsonResponse
    {
        $checks = [
            'application' => $this->checkApplication(),
            'database' => $this->checkDatabase(),
            'redis' => $this->checkRedis(),
            'queue' => $this->checkQueue(),
            'disk' => $this->checkDisk(),
            'memory' => $this->checkMemory(),
        ];

        $status = collect($checks)->contains('status', 'error')
            ? 'unhealthy'
            : 'healthy';

        return response()->json([
            'status' => $status,
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $status === 'healthy' ? 200 : 503);
    }

    public function simple(): JsonResponse
    {
        try {
            DB::connection()->getPdo();

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error'], 503);
        }
    }

    private function checkApplication(): array
    {
        return [
            'status' => 'ok',
            'message' => 'Application is running',
        ];
    }

    private function checkDatabase(): array
    {
        try {
            $start = microtime(true);
            DB::connection()->getPdo();
            $time = (microtime(true) - $start) * 1000;

            $pendingMigrations = DB::table('migrations')
                ->whereNotIn('migration', function ($query) {
                    $query->select('migration')
                        ->from('migrations');
                })
                ->count();

            return [
                'status' => 'ok',
                'latency_ms' => round($time, 2),
                'pending_migrations' => $pendingMigrations,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function checkRedis(): array
    {
        try {
            if (! extension_loaded('redis')) {
                return [
                    'status' => 'skipped',
                    'message' => 'Redis extension not loaded',
                ];
            }

            $redis = Redis::connection()->client();
            $start = microtime(true);
            $redis->ping();
            $time = (microtime(true) - $start) * 1000;

            $info = $redis->info('memory');
            $usedMemory = $info['used_memory'] ?? 0;

            return [
                'status' => 'ok',
                'latency_ms' => round($time, 2),
                'memory_used' => $usedMemory,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function checkQueue(): array
    {
        try {
            if (! extension_loaded('redis')) {
                return [
                    'status' => 'skipped',
                    'message' => 'Redis extension not loaded',
                ];
            }

            $redis = Redis::connection('default')->client();
            $queueSize = $redis->llen('queues:default');

            $failedJobs = DB::table('failed_jobs')->count();

            return [
                'status' => 'ok',
                'queue_size' => (int) $queueSize,
                'failed_jobs' => $failedJobs,
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function checkDisk(): array
    {
        try {
            $path = base_path();
            $total = disk_total_space($path);
            $free = disk_free_space($path);
            $used = $total - $free;
            $percent = ($used / $total) * 100;

            return [
                'status' => $percent > 90 ? 'warning' : 'ok',
                'percent_used' => round($percent, 1),
                'total_gb' => round($total / 1024 / 1024 / 1024, 2),
                'free_gb' => round($free / 1024 / 1024 / 1024, 2),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

    private function checkMemory(): array
    {
        try {
            $memoryLimit = ini_get('memory_limit');
            $memoryUsed = memory_get_usage(true);
            $memoryPeak = memory_get_peak_usage(true);

            return [
                'status' => 'ok',
                'limit' => $memoryLimit,
                'used_mb' => round($memoryUsed / 1024 / 1024, 2),
                'peak_mb' => round($memoryPeak / 1024 / 1024, 2),
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }
}