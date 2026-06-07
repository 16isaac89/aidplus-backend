<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\StoreBrokerRequest;
use App\Http\Requests\Api\Organizations\UpdateBrokerRequest;
use App\Http\Resources\BrokerResource;
use App\Models\Broker;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class BrokersController extends ApiController
{
    public function index(): JsonResponse
    {
        Gate::authorize('broker_access');

        $brokers = Broker::withCount(['clients', 'claims'])->latest()->paginate();

        return $this->paginated($brokers, BrokerResource::collection($brokers), 'Brokers list.');
    }

    public function store(StoreBrokerRequest $request): JsonResponse
    {
        Gate::authorize('broker_create');

        $broker = Broker::create($request->validated() + ['created_by' => $request->user()->id]);

        return $this->success(new BrokerResource($broker), 'Broker created successfully.', 201);
    }

    public function show(Broker $broker): JsonResponse
    {
        Gate::authorize('broker_show');

        return $this->success(new BrokerResource($broker->loadCount(['clients', 'claims'])), 'Broker details.');
    }

    public function update(UpdateBrokerRequest $request, Broker $broker): JsonResponse
    {
        Gate::authorize('broker_edit');

        $broker->update($request->validated() + ['updated_by' => $request->user()->id]);

        return $this->success(new BrokerResource($broker->fresh()), 'Broker updated successfully.');
    }

    public function destroy(Broker $broker): JsonResponse
    {
        Gate::authorize('broker_delete');
        $broker->delete();

        return $this->success(null, 'Broker deleted successfully.');
    }
}
