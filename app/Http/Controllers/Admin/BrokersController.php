<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyBrokerRequest;
use App\Http\Requests\StoreBrokerRequest;
use App\Http\Requests\UpdateBrokerRequest;
use App\Models\Broker;
use App\Models\Claim;
use App\Models\User;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BrokersController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('broker_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $brokers = Broker::with(['users', 'createdBy'])->get();

        return view('admin.brokers.index', compact('brokers'));
    }

    public function create()
    {
        abort_if(Gate::denies('broker_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.brokers.create');
    }

    public function store(StoreBrokerRequest $request)
    {
        $data = $request->all();
        $data['created_by'] = auth()->id();

        Broker::create($data);

        return redirect()->route('admin.brokers.index');
    }

    public function edit(Broker $broker)
    {
        abort_if(Gate::denies('broker_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.brokers.edit', compact('broker'));
    }

    public function update(UpdateBrokerRequest $request, Broker $broker)
    {
        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $broker->update($data);

        return redirect()->route('admin.brokers.index');
    }

    public function show(Broker $broker)
    {
        abort_if(Gate::denies('broker_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $broker->load(['users.roles', 'clients', 'claims']);

        return view('admin.brokers.show', compact('broker'));
    }

    public function destroy(Broker $broker)
    {
        abort_if(Gate::denies('broker_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $broker->delete();

        return back();
    }

    public function massDestroy(MassDestroyBrokerRequest $request)
    {
        $brokers = Broker::find(request('ids'));

        foreach ($brokers as $broker) {
            $broker->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function dashboard()
    {
        abort_if(Gate::denies('broker_dashboard_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totalClaims        = Claim::count();
        $pendingClaims      = Claim::where('status', 'submitted')->count();
        $approvedClaims     = Claim::where('status', 'approved')->count();
        $rejectedClaims     = Claim::where('status', 'rejected')->count();
        $paidClaims         = Claim::where('status', 'paid')->count();
        $recentClaims       = Claim::with(['client', 'serviceProvider'])->latest()->take(10)->get();
        $totalAmountClaimed = Claim::sum('amount_claimed');
        $totalAmountApproved = Claim::sum('amount_approved');

        return view('admin.brokers.dashboard', compact(
            'totalClaims',
            'pendingClaims',
            'approvedClaims',
            'rejectedClaims',
            'paidClaims',
            'recentClaims',
            'totalAmountClaimed',
            'totalAmountApproved'
        ));
    }

    public function manageUsers(Broker $broker)
    {
        abort_if(Gate::denies('manage_broker_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $broker->load('users');

        return view('admin.brokers.manage-users', compact('broker'));
    }

    public function storeUser(Request $request, Broker $broker)
    {
        abort_if(Gate::denies('manage_broker_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->all();
        $data['broker_id']  = $broker->id;
        $data['user_type']  = 'broker';

        User::create($data);

        return back();
    }
}
