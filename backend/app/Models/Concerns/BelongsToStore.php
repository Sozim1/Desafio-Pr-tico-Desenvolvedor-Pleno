<?php

namespace App\Models\Concerns;

use App\Support\CurrentStore;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToStore
{
    public static function bootBelongsToStore(): void
    {
        static::addGlobalScope('store', function (Builder $builder): void {
            $storeId = CurrentStore::id();
            if ($storeId !== null) {
                $builder->where($builder->getModel()->getTable() . '.store_id', $storeId);
            }
        });

        static::creating(function ($model): void {
            if (empty($model->store_id) && CurrentStore::id() !== null) {
                $model->store_id = CurrentStore::id();
            }
        });
    }
}
