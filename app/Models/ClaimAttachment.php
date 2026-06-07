<?php

namespace App\Models;

use App\Models\Concerns\HasRouteUuid;
use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClaimAttachment extends Model
{
    use HasFactory, Auditable, HasRouteUuid;

    public $table = 'claim_attachments';

    protected $fillable = [
        'uuid',
        'claim_id',
        'file_name',
        'original_name',
        'file_path',
        'file_type',
        'file_size',
        'attachment_type',
        'uploaded_by',
    ];

    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }

    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (! $this->claim_id) {
            return null;
        }

        return route('admin.claims.downloadAttachment', [
            'claim' => $this->claim,
            'attachment' => $this,
        ]);
    }

    public function getFileSizeFormattedAttribute(): string
    {
        if (! $this->file_size) {
            return 'N/A';
        }

        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
