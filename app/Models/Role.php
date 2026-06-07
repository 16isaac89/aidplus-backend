<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use SoftDeletes;
    use HasFactory;
    use HasRouteUuid;

    public const MODULE_SELECT = [
        'admin' => 'Admin',
        'service_provider' => 'Service Provider',
        'broker' => 'Broker',
        'client' => 'Client',
    ];

    public $table = 'roles';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'uuid',
        'title',
        'module',
        'service_provider_id',
        'broker_id',
        'client_id',
        'is_system',
        'description',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'is_system' => 'boolean',
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeForModule($query, string $module, ?int $organizationId = null)
    {
        $query->where('module', $module);

        return match ($module) {
            'service_provider' => $query->where('service_provider_id', $organizationId),
            'broker' => $query->where('broker_id', $organizationId),
            'client' => $query->where('client_id', $organizationId),
            default => $query->whereNull('service_provider_id')->whereNull('broker_id')->whereNull('client_id'),
        };
    }

    public function scopeGlobalAdmin($query)
    {
        return $query->forModule('admin');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
