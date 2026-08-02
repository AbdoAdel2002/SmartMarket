<?php

namespace App\Models\Scopes;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class BranchScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        if (session()->has('current_branch_id')) {
            $branchId = session('current_branch_id');
            $table = $model->getTable();

            if ($model instanceof Coupon) {
                $builder->where(function ($query) use ($table, $branchId) {
                    $query->where($table.'.branch_id', $branchId)
                        ->orWhereNull($table.'.branch_id');
                });
            } else {
                $builder->where($table.'.branch_id', $branchId);
            }
        }
    }
}
