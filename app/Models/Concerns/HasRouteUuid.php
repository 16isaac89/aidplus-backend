<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasRouteUuid
{
    public static function bootHasRouteUuid(): void
    {
        static::creating(function (Model $model): void {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        $field ??= $this->getRouteKeyName();

        $query = $this->newQuery();

        if ($field === 'uuid') {
            $record = $query->where('uuid', $value)->first();

            if ($record) {
                return $record;
            }

            if (is_numeric($value)) {
                return $query->whereKey($value)->first();
            }
        }

        return $query->where($field, $value)->first();
    }
}
