<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GoodStockMovement extends Model
{
    use HasFactory, HasRouteUuid;

    public const TYPE_SELECT = [
        'restock' => 'Restock',
        'adjustment' => 'Adjustment',
        'order_fulfilled' => 'Order Fulfilled',
    ];

    protected $fillable = [
        'uuid',
        'good_id',
        'movement_type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reference_type',
        'reference_id',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function good()
    {
        return $this->belongsTo(Good::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
