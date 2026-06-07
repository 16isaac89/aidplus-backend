<?php

namespace App\Http\Controllers\Api\ServiceProvider;

use App\Http\Controllers\Api\ApiController;
use App\Http\Resources\ClientResource;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientsController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $clients = Client::visibleTo($request->user())
            ->with('broker')
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.$request->string('search').'%';
                $query->where(function ($inner) use ($term) {
                    $inner->where('first_name', 'like', $term)
                        ->orWhere('last_name', 'like', $term)
                        ->orWhere('company_name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('phone', 'like', $term);
                });
            })
            ->paginate();

        return $this->paginated($clients, ClientResource::collection($clients), 'Clients list.');
    }

    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return $this->success(new ClientResource($client->load('broker')), 'Client details.');
    }
}
