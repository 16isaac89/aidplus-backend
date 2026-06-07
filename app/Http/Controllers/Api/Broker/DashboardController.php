<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClientResource;
use App\Models\Claim;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function index(): JsonResponse
    {
        $brokerId = request()->user()->broker_id;

        return $this->success([
            'total_clients' => Client::where('broker_id', $brokerId)->count(),
            'active_clients' => Client::where('broker_id', $brokerId)->where('status', 'active')->count(),
            'claims_linked' => Claim::where('broker_id', $brokerId)->count(),
            'claims_by_status' => Claim::where('broker_id', $brokerId)->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function clientSummary(): JsonResponse
    {
        $clients = Client::visibleTo(request()->user())->withCount('claims')->latest()->take(10)->get();

        return $this->success(ClientResource::collection($clients), 'Client summary.');
    }

    public function claimsSummary(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'serviceProvider'])->latest()->take(10)->get();

        return $this->success(ClaimResource::collection($claims), 'Claims summary.');
    }
}
