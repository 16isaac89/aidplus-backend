<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceProviderOrder extends Model
{
    use Auditable, HasFactory, HasRouteUuid, SoftDeletes;

    public const STATUS_SELECT = [
        'submitted' => 'Submitted',
        'approved' => 'Approved',
        'fulfilled' => 'Fulfilled',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'uuid',
        'order_number',
        'service_provider_id',
        'total_amount',
        'status',
        'notes',
        'submitted_at',
        'approved_at',
        'fulfilled_at',
        'cancelled_at',
        'ordered_by',
        'approved_by',
        'fulfilled_by',
        'cancelled_by',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'submitted_at' => 'datetime',
        'approved_at' => 'datetime',
        'fulfilled_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD-'.date('Y').'-';
        $lastOrder = self::where('order_number', 'like', $prefix.'%')->latest('id')->first();
        $nextNumber = $lastOrder ? ((int) substr($lastOrder->order_number, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function items()
    {
        return $this->hasMany(ServiceProviderOrderItem::class);
    }

    public function orderedByUser()
    {
        return $this->belongsTo(User::class, 'ordered_by');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function fulfilledByUser()
    {
        return $this->belongsTo(User::class, 'fulfilled_by');
    }

    public function cancelledByUser()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function walletTransactions()
    {
        return $this->hasMany(ServiceProviderWalletTransaction::class);
    }
}
