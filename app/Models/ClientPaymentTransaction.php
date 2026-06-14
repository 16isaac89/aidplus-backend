<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ClientPaymentTransaction extends Model
{
    use SoftDeletes, HasFactory, Auditable, HasRouteUuid;

    public const PAYMENT_METHOD_SELECT = [
        'mtn_mobile_money' => 'MTN Mobile Money',
        'airtel_money' => 'Airtel Money',
    ];

    public const STATUS_SELECT = [
        'pending' => 'Pending',
        'completed' => 'Completed',
        'failed' => 'Failed',
        'cancelled' => 'Cancelled',
    ];

    protected $table = 'client_payment_transactions';

    protected $fillable = [
        'uuid',
        'reference_number',
        'client_id',
        'insurance_category_id',
        'payment_method',
        'amount',
        'currency',
        'phone_number',
        'status',
        'transaction_reference',
        'provider_reference',
        'notes',
        'failure_reason',
        'paid_at',
        'created_by',
        'updated_by',
        'meta',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'meta' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->canAccessAdminPortal()) {
            return $query;
        }

        return match ($user->user_type) {
            'client' => $query->where('client_id', $user->client_id),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function insuranceCategory()
    {
        return $this->belongsTo(InsuranceCategory::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
}
