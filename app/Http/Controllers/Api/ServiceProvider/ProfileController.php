<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\UpdateServiceProviderRequest;
use App\Http\Resources\ServiceProviderResource;
use Illuminate\Http\JsonResponse;

class ProfileController extends ApiController
{
    public function show(): JsonResponse
    {
        $provider = request()->user()->serviceProvider()->withCount(['users', 'claims'])->firstOrFail();

        return $this->success(new ServiceProviderResource($provider), 'Provider profile.');
    }

    public function update(UpdateServiceProviderRequest $request): JsonResponse
    {
        $provider = request()->user()->serviceProvider;
        $provider->update($request->validated() + ['updated_by' => $request->user()->id]);

        return $this->success(new ServiceProviderResource($provider->fresh()), 'Provider profile updated successfully.');
    }
}
