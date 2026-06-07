<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Api\Organizations\UpdateBrokerRequest;
use App\Http\Resources\BrokerResource;
use Illuminate\Http\JsonResponse;

class ProfileController extends ApiController
{
    public function show(): JsonResponse
    {
        $broker = request()->user()->broker()->withCount(['clients', 'claims'])->firstOrFail();

        return $this->success(new BrokerResource($broker), 'Broker profile.');
    }

    public function update(UpdateBrokerRequest $request): JsonResponse
    {
        $broker = $request->user()->broker;
        $broker->update($request->validated() + ['updated_by' => $request->user()->id]);

        return $this->success(new BrokerResource($broker->fresh()), 'Broker profile updated successfully.');
    }
}
