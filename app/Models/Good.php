<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Good extends Model
{
    use Auditable, HasFactory, HasRouteUuid, SoftDeletes;

    public const STATUS_SELECT = [
        'active' => 'Active',
        'inactive' => 'Inactive',
    ];

    protected $fillable = [
        'uuid',
        'name',
        'sku',
        'unit_of_measure',
        'unit_price',
        'current_stock',
        'reorder_level',
        'status',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function stockMovements()
    {
        return $this->hasMany(GoodStockMovement::class);
    }

    public function orderItems()
    {
        return $this->hasMany(ServiceProviderOrderItem::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
