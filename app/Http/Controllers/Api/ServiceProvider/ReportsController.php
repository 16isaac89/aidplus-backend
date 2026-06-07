<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Models\Claim;
use Illuminate\Http\JsonResponse;

class ReportsController extends ApiController
{
    public function claims(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'broker'])->latest()->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims report.');
    }

    public function payments(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'broker'])->where('status', 'paid')->latest('paid_at')->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Payments report.');
    }
}
