<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait Publishable
{
    public static function bootPublishable(): void
    {
        static::creating(function (Model $model): void {
            if ($model->getAttribute('sort') === null) {
                $model->setAttribute('sort', (int) static::query()->max('sort') + 1);
            }
        });
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort')->orderBy('id');
    }
}
