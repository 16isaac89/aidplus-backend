<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyClientRequest;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Area;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\Client;
use App\Models\Zone;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientsController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('client_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $query = Client::with(['broker', 'zone', 'area', 'createdBy']);

        if ($request->filled('client_type')) {
            $query->where('client_type', $request->client_type);
        }

        if ($request->filled('broker_id')) {
            $query->where('broker_id', $request->broker_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->zone_id);
        }

        $clients = $query->get();
        $zones = Zone::orderBy('name')->get(['id', 'name']);

        return view('admin.clients.index', compact('clients', 'zones'));
    }

    public function create()
    {
        abort_if(Gate::denies('client_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $brokers = Broker::orderBy('name')->get(['id', 'name']);
        $zones = Zone::with(['areas' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();

        return view('admin.clients.create', compact('brokers', 'zones'));
    }

    public function store(StoreClientRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();
        $data['district'] = Area::find($data['area_id'] ?? null)?->name ?? ($data['district'] ?? null);

        Client::create($data);

        return redirect()->route('admin.clients.index');
    }

    public function edit(Client $client)
    {
        abort_if(Gate::denies('client_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $brokers = Broker::orderBy('name')->get(['id', 'name']);
        $zones = Zone::with(['areas' => fn ($query) => $query->orderBy('name')])->orderBy('name')->get();

        return view('admin.clients.edit', compact('client', 'brokers', 'zones'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();
        $data['district'] = Area::find($data['area_id'] ?? null)?->name ?? ($data['district'] ?? null);

        $client->update($data);

        return redirect()->route('admin.clients.index');
    }

    public function show(Client $client)
    {
        abort_if(Gate::denies('client_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $client->load(['broker', 'zone', 'area', 'claims', 'createdBy', 'users.roles']);

        return view('admin.clients.show', compact('client'));
    }

    public function destroy(Client $client)
    {
        abort_if(Gate::denies('client_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $client->delete();

        return back();
    }

    public function massDestroy(MassDestroyClientRequest $request)
    {
        $clients = Client::find(request('ids'));

        foreach ($clients as $client) {
            $client->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function dashboard()
    {
        abort_if(Gate::denies('client_dashboard_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totalClients        = Client::count();
        $activeClients       = Client::where('status', 'active')->count();
        $inactiveClients     = Client::where('status', 'inactive')->count();
        $individualClients   = Client::where('client_type', 'individual')->count();
        $companyClients      = Client::where('client_type', 'company')->count();
        $totalClaims         = Claim::count();
        $recentClaims        = Claim::with(['serviceProvider', 'broker'])->latest()->take(10)->get();
        $totalAmountClaimed  = Claim::sum('amount_claimed');
        $totalAmountApproved = Claim::sum('amount_approved');

        return view('admin.clients.dashboard', compact(
            'totalClients',
            'activeClients',
            'inactiveClients',
            'individualClients',
            'companyClients',
            'totalClaims',
            'recentClaims',
            'totalAmountClaimed',
            'totalAmountApproved'
        ));
    }
}
