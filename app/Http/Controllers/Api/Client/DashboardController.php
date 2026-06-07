<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Models\Claim;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function index(): JsonResponse
    {
        return $this->success([
            'profile_summary' => [
                'display_name' => request()->user()->client?->display_name,
                'broker' => request()->user()->client?->broker?->name,
                'status' => request()->user()->client?->status,
            ],
            'claims_by_status' => Claim::visibleTo(request()->user())->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'recent_claims' => ClaimResource::collection(Claim::visibleTo(request()->user())->with(['serviceProvider', 'broker'])->latest()->take(10)->get()),
        ]);
    }

    public function claimsSummary(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->select('status', DB::raw('COUNT(*) as total'), DB::raw('SUM(amount_claimed) as amount_claimed'), DB::raw('SUM(COALESCE(amount_approved,0)) as amount_approved'))->groupBy('status')->get();

        return $this->success($claims, 'Claims summary.');
    }
}
