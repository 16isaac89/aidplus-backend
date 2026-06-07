<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProviderWalletTransaction extends Model
{
    use HasFactory, HasRouteUuid;

    public const TYPE_SELECT = [
        'claim_credit' => 'Claim Credit',
        'order_debit' => 'Order Debit',
        'manual_credit' => 'Manual Credit',
        'manual_debit' => 'Manual Debit',
    ];

    protected $fillable = [
        'uuid',
        'service_provider_wallet_id',
        'service_provider_id',
        'claim_id',
        'service_provider_order_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference',
        'description',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function wallet()
    {
        return $this->belongsTo(ServiceProviderWallet::class, 'service_provider_wallet_id');
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }

    public function order()
    {
        return $this->belongsTo(ServiceProviderOrder::class, 'service_provider_order_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
