<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimStatusHistory extends Model
{
    use HasFactory, Auditable, HasRouteUuid;

    public $table = 'claim_status_histories';

    protected $fillable = [
        'uuid',
        'claim_id',
        'old_status',
        'new_status',
        'notes',
        'changed_by',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }

    public function changedByUser()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
