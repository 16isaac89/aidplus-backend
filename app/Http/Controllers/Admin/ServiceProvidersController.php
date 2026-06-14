<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyServiceProviderRequest;
use App\Http\Requests\StoreServiceProviderRequest;
use App\Http\Requests\UpdateServiceProviderRequest;
use App\Models\Claim;
use App\Models\ServiceProvider;
use App\Models\User;
use App\Services\ServiceProviders\ServiceProviderManagementService;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ServiceProvidersController extends Controller
{
    public function __construct(private readonly ServiceProviderManagementService $managementService)
    {
    }

    public function index()
    {
        abort_if(Gate::denies('service_provider_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProviders = ServiceProvider::with(['users', 'createdBy'])->get();

        return view('admin.service-providers.index', compact('serviceProviders'));
    }

    public function create()
    {
        abort_if(Gate::denies('service_provider_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.service-providers.create');
    }

    public function store(StoreServiceProviderRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $this->managementService->create($data, $request->file('practicing_license'));

        return redirect()->route('admin.service-providers.index');
    }

    public function edit(ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('service_provider_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.service-providers.edit', compact('serviceProvider'));
    }

    public function update(UpdateServiceProviderRequest $request, ServiceProvider $serviceProvider)
    {
        $data = $request->validated();
        $data['updated_by'] = auth()->id();

        $this->managementService->update($serviceProvider, $data, $request->file('practicing_license'));

        return redirect()->route('admin.service-providers.index');
    }

    public function show(ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('service_provider_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProvider->load(['users.roles', 'claims', 'wallet']);

        return view('admin.service-providers.show', compact('serviceProvider'));
    }

    public function downloadLicense(ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('service_provider_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        abort_unless($serviceProvider->hasPracticingLicense(), Response::HTTP_NOT_FOUND, 'Practicing license not found.');

        return Storage::disk('local')->download(
            $serviceProvider->practicing_license_path,
            $serviceProvider->practicing_license_original_name
        );
    }

    public function destroy(ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('service_provider_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProvider->delete();

        return back();
    }

    public function massDestroy(MassDestroyServiceProviderRequest $request)
    {
        $serviceProviders = ServiceProvider::find(request('ids'));

        foreach ($serviceProviders as $serviceProvider) {
            $serviceProvider->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function dashboard()
    {
        abort_if(Gate::denies('service_provider_dashboard_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totalClaims        = Claim::count();
        $pendingClaims      = Claim::where('status', 'submitted')->count();
        $approvedClaims     = Claim::where('status', 'approved')->count();
        $rejectedClaims     = Claim::where('status', 'rejected')->count();
        $paidClaims         = Claim::where('status', 'paid')->count();
        $recentClaims       = Claim::with(['client', 'serviceProvider'])->latest()->take(10)->get();
        $totalAmountClaimed = Claim::sum('amount_claimed');
        $totalAmountApproved = Claim::sum('amount_approved');

        return view('admin.service-providers.dashboard', compact(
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

    public function manageUsers(ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('manage_service_provider_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProvider->load('users');

        return view('admin.service-providers.manage-users', compact('serviceProvider'));
    }

    public function storeUser(Request $request, ServiceProvider $serviceProvider)
    {
        abort_if(Gate::denies('manage_service_provider_users'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data = $request->all();
        $data['service_provider_id'] = $serviceProvider->id;
        $data['user_type']           = 'service_provider';

        User::create($data);

        return back();
    }
}
