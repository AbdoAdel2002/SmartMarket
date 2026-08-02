<?php

namespace App\Services;

use App\Models\Branch;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BranchService
{
    protected const CACHE_KEY = 'branches.active';
    protected const CACHE_TTL = 3600;

    public function setCurrentBranch(int $branchId): void
    {
        session(['current_branch_id' => $branchId]);
    }

    public function getCurrentBranchId(): ?int
    {
        return session('current_branch_id');
    }

    public function clearCurrentBranch(): void
    {
        session()->forget('current_branch_id');
    }

    public function getActiveBranches(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Branch::where('is_active', true)->get();
        });
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public static function invalidateBranchesCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
