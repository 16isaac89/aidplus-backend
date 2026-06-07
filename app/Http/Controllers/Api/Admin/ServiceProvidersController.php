<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreServiceProviderRequest;
use App\Http\Requests\Api\Organizations\UpdateServiceProviderRequest;
use App\Http\Resources\ServiceProviderResource;
use App\Models\ServiceProvider;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class ServiceProvidersController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('service_provider_access');

        $providers = ServiceProvider::withCount(['users', 'claims'])->latest()->paginate();

        return $this->paginated($providers, ServiceProviderResource::collection($providers), 'Service providers list.');
    }

    public function store(StoreServiceProviderRequest $request): JsonResponse
    {
        Gate::authorize('service_provider_create');

        $provider = ServiceProvider::create($request->validated() + ['created_by' => $request->user()->id]);

        return $this->success(new ServiceProviderResource($provider), 'Service provider created successfully.', 201);
    }

    public function show(ServiceProvider $serviceProvider): JsonResponse
    {
        Gate::authorize('service_provider_show');

        return $this->success(new ServiceProviderResource($serviceProvider->loadCount(['users', 'claims'])), 'Service provider details.');
    }

    public function update(UpdateServiceProviderRequest $request, ServiceProvider $serviceProvider): JsonResponse
    {
        Gate::authorize('service_provider_edit');

        $serviceProvider->update($request->validated() + ['updated_by' => $request->user()->id]);

        return $this->success(new ServiceProviderResource($serviceProvider->fresh()), 'Service provider updated successfully.');
    }

    public function destroy(ServiceProvider $serviceProvider): JsonResponse
    {
        Gate::authorize('service_provider_delete');
        $serviceProvider->delete();

        return $this->success(null, 'Service provider deleted successfully.');
    }
}
