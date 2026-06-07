<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\ClaimStatusHistory;
use App\Models\Client;
use App\Models\ServiceProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class DashboardController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('claim_access');

        return $this->success([
            'service_providers' => ServiceProvider::count(),
            'brokers' => Broker::count(),
            'clients' => Client::count(),
            'claims' => Claim::count(),
            'pending_claims' => Claim::whereIn('status', ['draft', 'submitted', 'under_review'])->count(),
            'approved_claims' => Claim::whereIn('status', ['approved', 'partially_approved'])->count(),
            'rejected_claims' => Claim::where('status', 'rejected')->count(),
            'paid_claims' => Claim::where('status', 'paid')->count(),
            'total_amount_claimed' => (float) Claim::sum('amount_claimed'),
            'total_amount_approved' => (float) Claim::sum('amount_approved'),
            'claims_by_status' => Claim::query()->select('status', DB::raw('COUNT(*) as total'))->groupBy('status')->pluck('total', 'status'),
            'claims_by_month' => Claim::query()->selectRaw("DATE_TRUNC('month', claim_date) as month, COUNT(*) as total")->groupBy('month')->orderBy('month')->get(),
        ]);
    }

    public function claimsSummary(): JsonResponse
    {
        Gate::authorize('claim_access');

        return $this->success(Claim::query()->select('status', DB::raw('COUNT(*) as total'), DB::raw('SUM(amount_claimed) as amount_claimed'), DB::raw('SUM(COALESCE(amount_approved, 0)) as amount_approved'))->groupBy('status')->get());
    }

    public function recentActivity(): JsonResponse
    {
        Gate::authorize('audit_log_access');

        $activities = ClaimStatusHistory::with(['claim', 'changedByUser'])->latest()->take(15)->get()->map(function ($history) {
            return [
                'id' => $history->id,
                'claim_number' => $history->claim?->claim_number,
                'old_status' => $history->old_status,
                'new_status' => $history->new_status,
                'notes' => $history->notes,
                'changed_by' => $history->changedByUser?->name,
                'created_at' => $history->created_at,
            ];
        });

        $recentClaims = Claim::with(['serviceProvider', 'client', 'broker'])->latest()->take(10)->get();

        return $this->success([
            'timeline' => $activities,
            'recent_claims' => ClaimResource::collection($recentClaims),
        ]);
    }
}
