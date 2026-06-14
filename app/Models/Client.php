<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes, HasFactory, Auditable, HasRouteUuid;

    public $table = 'clients';

    public const CLIENT_TYPE_SELECT = [
        'individual' => 'Individual',
        'company' => 'Company',
    ];

    public const GENDER_SELECT = [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ];

    public const STATUS_SELECT = [
        'active' => 'Active',
        'inactive' => 'Inactive',
        'suspended' => 'Suspended',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'uuid',
        'client_type',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'national_id',
        'company_name',
        'registration_number',
        'contact_person_name',
        'contact_person_phone',
        'contact_person_email',
        'phone',
        'email',
        'address',
        'insurance_category_id',
        'zone_id',
        'area_id',
        'district',
        'city',
        'broker_id',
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

        return match ($user->user_type) {
            'service_provider' => $query->whereHas('claims', fn (Builder $claimQuery) => $claimQuery->where('service_provider_id', $user->service_provider_id)),
            'broker' => $query->where('broker_id', $user->broker_id),
            'client' => $query->whereKey($user->client_id),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function insuranceCategory()
    {
        return $this->belongsTo(InsuranceCategory::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->client_type === 'company') {
            return $this->company_name ?? 'Unknown Company';
        }

        return trim(($this->first_name ?? '').' '.($this->last_name ?? '')) ?: 'Unknown Client';
    }
}
