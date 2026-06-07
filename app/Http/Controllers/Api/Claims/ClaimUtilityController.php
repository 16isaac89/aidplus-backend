<?php

namespace App\Http\Controllers\Api\Claims;

use App\Http\Controllers\Api\ApiController;
use App\Models\Claim;
use App\Models\ClaimAttachment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ClaimUtilityController extends ApiController
{
    public function statuses(): JsonResponse
    {
        return $this->success(Claim::STATUS_SELECT, 'Claim statuses.');
    }

    public function attachmentTypes(): JsonResponse
    {
        return $this->success(Claim::ATTACHMENT_TYPE_SELECT, 'Claim attachment types.');
    }

    public function download(Claim $claim, ClaimAttachment $attachment)
    {
        abort_unless($attachment->claim_id === $claim->id, 404);
        Gate::authorize('view', $claim);

        return Storage::disk('private')->download($attachment->file_path, $attachment->original_name);
    }
}
