<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Branch;
use App\Support\BranchContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Automatically assigns branch_id on creation and scopes queries to the active branch
 * when a branch-restricted user is logged in.
 */
trait BelongsToBranch
{
    public static function bootBelongsToBranch(): void
    {
        static::creating(static function (Model $model): void {
            if (empty($model->getAttribute('branch_id'))) {
                $branchId = app(BranchContext::class)->activeBranchId()
                    ?? app(BranchContext::class)->defaultBranchId();

                if ($branchId !== null) {
                    $model->setAttribute('branch_id', $branchId);
                }
            }
        });

        static::addGlobalScope('branch', static function (Builder $builder): void {
            if (app()->runningInConsole() && ! app()->runningUnitTests()) {
                return;
            }

            if (! auth()->check()) {
                return;
            }

            $activeBranchId = app(BranchContext::class)->activeBranchId();

            if ($activeBranchId !== null) {
                $table = $builder->getModel()->getTable();
                $builder->where(static function (Builder $q) use ($table, $activeBranchId): void {
                    $q->where("{$table}.branch_id", $activeBranchId)
                        ->orWhereNull("{$table}.branch_id");
                });
            }
        });
    }

    /**
     * @return BelongsTo<Branch, $this>
     */
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }
}
