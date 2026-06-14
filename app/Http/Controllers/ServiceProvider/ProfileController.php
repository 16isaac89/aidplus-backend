<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Organizations\UpdateServiceProviderRequest;
use App\Services\ServiceProviders\ServiceProviderManagementService;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends Controller
{
    public function __construct(private readonly ServiceProviderManagementService $managementService)
    {
    }

    public function show()
    {
        $provider = auth()->user()->serviceProvider()->withCount(['users', 'claims'])->firstOrFail();

        return view('service-providers.profile', compact('provider'));
    }

    public function update(UpdateServiceProviderRequest $request)
    {
        $provider = $request->user()->serviceProvider;
        $this->managementService->update($provider, $request->validated() + ['updated_by' => $request->user()->id], $request->file('practicing_license'));

        return back()->with('message', 'Profile updated successfully.');
    }

    public function downloadLicense()
    {
        $provider = request()->user()->serviceProvider;
        abort_unless($provider?->hasPracticingLicense(), Response::HTTP_NOT_FOUND, 'Practicing license not found.');

        return Storage::disk('local')->download($provider->practicing_license_path, $provider->practicing_license_original_name);
    }
}
