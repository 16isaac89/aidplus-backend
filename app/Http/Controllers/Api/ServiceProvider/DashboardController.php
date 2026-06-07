<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Models\Claim;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function index(): JsonResponse
    {
        $providerId = request()->user()->service_provider_id;

        return $this->success([
            'claims_submitted' => Claim::where('service_provider_id', $providerId)->count(),
            'claims_by_status' => Claim::where('service_provider_id', $providerId)->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'total_claimed' => (float) Claim::where('service_provider_id', $providerId)->sum('amount_claimed'),
            'total_approved' => (float) Claim::where('service_provider_id', $providerId)->sum('amount_approved'),
            'total_paid' => (float) Claim::where('service_provider_id', $providerId)->where('status', 'paid')->sum('amount_approved'),
        ]);
    }

    public function claimsSummary(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->select('status', DB::raw('COUNT(*) as total'), DB::raw('SUM(amount_claimed) as amount_claimed'), DB::raw('SUM(COALESCE(amount_approved, 0)) as amount_approved'))->groupBy('status')->get();

        return $this->success($claims, 'Claims summary.');
    }

    public function recentClaims(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'broker'])->latest()->take(10)->get();

        return $this->success(ClaimResource::collection($claims), 'Recent claims.');
    }
}
