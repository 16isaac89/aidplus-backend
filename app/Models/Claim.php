<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Claim extends Model
{
    use SoftDeletes, HasFactory, Auditable, HasRouteUuid;

    public $table = 'claims';

    public const STATUS_SELECT = [
        'draft' => 'Draft',
        'submitted' => 'Submitted',
        'under_review' => 'Under Review',
        'approved' => 'Approved',
        'partially_approved' => 'Partially Approved',
        'rejected' => 'Rejected',
        'paid' => 'Paid',
    ];

    public const ATTACHMENT_TYPE_SELECT = [
        'proof_of_service' => 'Proof of Service',
        'invoice' => 'Invoice',
        'prescription' => 'Prescription',
        'medical_report' => 'Medical Report',
        'receipt' => 'Receipt',
        'other' => 'Other',
    ];

    protected $casts = [
        'service_date' => 'date',
        'claim_date' => 'date',
        'amount_claimed' => 'decimal:2',
        'amount_approved' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'paid_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $fillable = [
        'uuid',
        'claim_number',
        'service_provider_id',
        'client_id',
        'broker_id',
        'service_date',
        'claim_date',
        'service_description',
        'diagnosis',
        'amount_claimed',
        'amount_approved',
        'status',
        'rejection_reason',
        'review_notes',
        'submitted_by',
        'reviewed_by',
        'approved_by',
        'paid_by',
        'submitted_at',
        'reviewed_at',
        'approved_at',
        'paid_at',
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
            'service_provider' => $query->where('service_provider_id', $user->service_provider_id),
            'broker' => $query->where('broker_id', $user->broker_id),
            'client' => $query->where('client_id', $user->client_id),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public static function generateClaimNumber(): string
    {
        $prefix = 'CLM-'.date('Y').'-';
        $lastClaim = self::where('claim_number', 'like', $prefix.'%')->latest('id')->first();

        $nextNumber = $lastClaim
            ? ((int) substr($lastClaim->claim_number, strlen($prefix))) + 1
            : 1;

        return $prefix.str_pad((string) $nextNumber, 6, '0', STR_PAD_LEFT);
    }

    public function serviceProvider()
    {
        return $this->belongsTo(ServiceProvider::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function broker()
    {
        return $this->belongsTo(Broker::class);
    }

    public function attachments()
    {
        return $this->hasMany(ClaimAttachment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ClaimStatusHistory::class)->latest();
    }

    public function submittedByUser()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedByUser()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function paidByUser()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'secondary',
            'submitted' => 'info',
            'under_review' => 'warning',
            'approved' => 'success',
            'partially_approved' => 'primary',
            'rejected' => 'danger',
            'paid' => 'dark',
            default => 'secondary',
        };
    }
}
