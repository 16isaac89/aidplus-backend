<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyClientRequest;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\Client;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ClientsController extends Controller
{
    public function index(Request $request)
    {
        abort_if(Gate::denies('client_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $query = Client::with(['broker', 'createdBy']);

        if ($request->filled('client_type')) {
            $query->where('client_type', $request->client_type);
        }

        if ($request->filled('broker_id')) {
            $query->where('broker_id', $request->broker_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clients = $query->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        abort_if(Gate::denies('client_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $brokers = Broker::pluck('name', 'id');

        return view('admin.clients.create', compact('brokers'));
    }

    public function store(StoreClientRequest $request)
    {
        $data = $request->all();
        $data['created_by'] = auth()->id();

        Client::create($data);

        return redirect()->route('admin.clients.index');
    }

    public function edit(Client $client)
    {
        abort_if(Gate::denies('client_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $brokers = Broker::pluck('name', 'id');

        return view('admin.clients.edit', compact('client', 'brokers'));
    }

    public function update(UpdateClientRequest $request, Client $client)
    {
        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $client->update($data);

        return redirect()->route('admin.clients.index');
    }

    public function show(Client $client)
    {
        abort_if(Gate::denies('client_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $client->load(['broker', 'claims', 'createdBy', 'users.roles']);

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
