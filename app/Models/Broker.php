<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Broker extends Model
{
    use SoftDeletes, HasFactory, Auditable, HasRouteUuid;

    public $table = 'brokers';

    public const BROKER_TYPE_SELECT = [
        'individual' => 'Individual',
        'company' => 'Company',
    ];

    public const STATUS_SELECT = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'suspended' => 'Suspended',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'uuid',
        'broker_type',
        'name',
        'company_name',
        'registration_number',
        'national_id',
        'phone',
        'email',
        'address',
        'district',
        'city',
        'status',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->canAccessAdminPortal()) {
            return $query;
        }

        if ($user->isBrokerUser()) {
            return $query->whereKey($user->broker_id);
        }

        if ($user->isClientUser()) {
            return $query->whereHas('clients', fn (Builder $clientQuery) => $clientQuery->whereKey($user->client_id));
        }

        return $query->whereRaw('1 = 0');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function clients()
    {
        return $this->hasMany(Client::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->company_name ?: $this->name;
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
