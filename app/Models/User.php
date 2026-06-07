<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use Carbon\Carbon;
use DateTimeInterface;
use Hash;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class User extends Authenticatable implements HasMedia
{
    use Auditable;
    use HasApiTokens;
    use HasFactory;
    use HasRouteUuid;
    use InteractsWithMedia;
    use Notifiable;
    use SoftDeletes;

    public $table = 'users';

    protected $appends = ['picture'];

    protected $hidden = ['remember_token', 'password'];

    public const STATUS_SELECT = [
        '1' => 'Active',
        '0' => 'Inactive',
    ];

    public const TYPE_SELECT = [
        'user' => 'Normal User',
        'admin' => 'Admin',
    ];

    public const USER_TYPE_SELECT = [
        'admin' => 'Admin',
        'internal' => 'Internal',
        'service_provider' => 'Service Provider',
        'broker' => 'Broker',
        'client' => 'Client',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'uuid',
        'name',
        'second_name',
        'email',
        'email_verified_at',
        'password',
        'remember_token',
        'username',
        'phonenumber',
        'status',
        'type',
        'service_provider_id',
        'broker_id',
        'client_id',
        'user_type',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function scopeVisibleTo(Builder $query, self $user): Builder
    {
        if ($user->canAccessAdminPortal()) {
            return $query;
        }

        return match ($user->user_type) {
            'service_provider' => $query->where('service_provider_id', $user->service_provider_id),
            'broker' => $query->where('broker_id', $user->broker_id),
            'client' => $query->whereKey($user->id),
            default => $query->whereKey($user->id),
        };
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->roles()->where('id', 1)->exists();
    }

    public function canAccessAdminPortal(): bool
    {
        return $this->is_admin || in_array($this->user_type, ['admin', 'internal'], true);
    }

    public function isActive(): bool
    {
        return in_array((string) $this->status, ['1', 'active'], true);
    }

    public function isServiceProviderUser(): bool
    {
        return $this->user_type === 'service_provider' && ! empty($this->service_provider_id);
    }

    public function isBrokerUser(): bool
    {
        return $this->user_type === 'broker' && ! empty($this->broker_id);
    }

    public function isClientUser(): bool
    {
        return $this->user_type === 'client' && ! empty($this->client_id);
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->fit('crop', 50, 50);
        $this->addMediaConversion('preview')->fit('crop', 120, 120);
    }

    public function getEmailVerifiedAtAttribute($value): ?string
    {
        return $value
            ? Carbon::parse($value)->format(config('panel.date_format').' '.config('panel.time_format'))
            : null;
    }

    public function setEmailVerifiedAtAttribute($value): void
    {
        $this->attributes['email_verified_at'] = $value
            ? Carbon::createFromFormat(config('panel.date_format').' '.config('panel.time_format'), $value)->format('Y-m-d H:i:s')
            : null;
    }

    public function setPasswordAttribute($input): void
    {
        if ($input) {
            $this->attributes['password'] = app('hash')->needsRehash($input) ? Hash::make($input) : $input;
        }
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPassword($token));
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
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

    public function availableRoles()
    {
        if ($this->canAccessAdminPortal()) {
            return Role::globalAdmin();
        }

        if ($this->isServiceProviderUser()) {
            return Role::forModule('service_provider', $this->service_provider_id);
        }

        if ($this->isBrokerUser()) {
            return Role::forModule('broker', $this->broker_id);
        }

        if ($this->isClientUser()) {
            return Role::forModule('client', $this->client_id);
        }

        return Role::query()->whereRaw('1 = 0');
    }

    public function getPictureAttribute()
    {
        $file = $this->getMedia('picture')->last();

        if ($file) {
            $file->url = $file->getUrl();
            $file->thumbnail = $file->getUrl('thumb');
            $file->preview = $file->getUrl('preview');
        }

        return $file;
    }
}
