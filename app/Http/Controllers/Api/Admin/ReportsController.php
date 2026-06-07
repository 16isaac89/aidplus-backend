<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\BrokerResource;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClientResource;
use App\Http\Resources\ServiceProviderResource;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\Client;
use App\Models\ServiceProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ReportsController extends ApiController
{
    public function claims(): JsonResponse
    {
        Gate::authorize('claim_access');

        $claims = Claim::with(['serviceProvider', 'client', 'broker'])->latest()->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims report.');
    }

    public function payments(): JsonResponse
    {
        Gate::authorize('claim_access');

        $claims = Claim::with(['serviceProvider', 'client', 'broker'])->where('status', 'paid')->latest('paid_at')->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Payments report.');
    }

    public function serviceProviders(): JsonResponse
    {
        Gate::authorize('service_provider_access');

        $providers = ServiceProvider::withCount(['users', 'claims'])->paginate(25);

        return $this->paginated($providers, ServiceProviderResource::collection($providers), 'Service providers report.');
    }

    public function brokers(): JsonResponse
    {
        Gate::authorize('broker_access');

        $brokers = Broker::withCount(['clients', 'claims'])->paginate(25);

        return $this->paginated($brokers, BrokerResource::collection($brokers), 'Brokers report.');
    }

    public function clients(): JsonResponse
    {
        Gate::authorize('client_access');

        $clients = Client::with('broker')->withCount('claims')->paginate(25);

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients report.');
    }
}
