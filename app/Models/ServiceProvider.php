<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceProvider extends Model
{
    use SoftDeletes, HasFactory, Auditable, HasRouteUuid;

    public $table = 'service_providers';

    public const PROVIDER_TYPE_SELECT = [
        'clinic' => 'Clinic',
        'hospital' => 'Hospital',
        'pharmacy' => 'Pharmacy',
        'other' => 'Other',
    ];

    public const OWNERSHIP_TYPE_SELECT = [
        'private' => 'Private',
        'government' => 'Government',
    ];

    public const STATUS_SELECT = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'suspended' => 'Suspended',
    ];

    protected $casts = [
        'owner_qualifications' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'uuid',
        'name',
        'provider_type',
        'ownership_type',
        'registration_number',
        'license_issuing_authority',
        'practicing_license_path',
        'practicing_license_original_name',
        'owner_qualifications',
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

        if ($user->isServiceProviderUser()) {
            return $query->whereKey($user->service_provider_id);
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

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function goodsOrders()
    {
        return $this->hasMany(ServiceProviderOrder::class);
    }

    public function wallet()
    {
        return $this->hasOne(ServiceProviderWallet::class);
    }

    public function hasPracticingLicense(): bool
    {
        return ! empty($this->practicing_license_path) && ! empty($this->practicing_license_original_name);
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
