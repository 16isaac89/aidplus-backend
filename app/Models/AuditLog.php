<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasRouteUuid;

    public $table = 'audit_logs';

    protected $fillable = [
        'uuid',
        'description',
        'subject_id',
        'subject_type',
        'user_id',
        'properties',
        'host',
    ];

    protected $casts = [
        'properties' => 'collection',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
