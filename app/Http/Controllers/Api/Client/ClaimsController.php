<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\BrokerResource;
use App\Http\Resources\ClaimAttachmentResource;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClaimStatusHistoryResource;
use App\Models\Claim;
use Illuminate\Http\JsonResponse;

class ClaimsController extends ApiController
{
    public function index(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['serviceProvider', 'broker'])->latest()->paginate();

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims list.');
    }

    public function show(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(new ClaimResource($claim->load(['serviceProvider', 'broker', 'attachments.uploadedBy', 'statusHistories.changedByUser'])), 'Claim details.');
    }

    public function attachments(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(ClaimAttachmentResource::collection($claim->attachments()->with('uploadedBy')->latest()->get()), 'Claim attachments.');
    }

    public function timeline(Claim $claim): JsonResponse
    {
        $this->authorize('view', $claim);

        return $this->success(ClaimStatusHistoryResource::collection($claim->statusHistories()->with('changedByUser')->get()), 'Claim timeline.');
    }

    public function broker(): JsonResponse
    {
        return $this->success(new BrokerResource(request()->user()->client?->broker), 'Broker details.');
    }

    public function serviceHistory(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with('serviceProvider')->latest('service_date')->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Service history.');
    }
}
