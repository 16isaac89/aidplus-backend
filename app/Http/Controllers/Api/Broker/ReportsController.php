<?php

namespace App\Http\Controllers\Api\Broker;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClaimResource;
use App\Http\Resources\ClientResource;
use App\Models\Claim;
use App\Models\Client;
use Illuminate\Http\JsonResponse;

class ReportsController extends ApiController
{
    public function clients(): JsonResponse
    {
        $clients = Client::visibleTo(request()->user())->withCount('claims')->paginate(25);

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients report.');
    }

    public function claims(): JsonResponse
    {
        $claims = Claim::visibleTo(request()->user())->with(['client', 'serviceProvider'])->paginate(25);

        return $this->paginated($claims, ClaimResource::collection($claims), 'Claims report.');
    }
}
