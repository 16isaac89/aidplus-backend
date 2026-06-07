<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceProviderWallet extends Model
{
    use HasFactory, HasRouteUuid;

    protected $fillable = [
        'uuid',
        'service_provider_id',
        'balance',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function transactions()
    {
        return $this->hasMany(ServiceProviderWalletTransaction::class)->latest();
    }
}
