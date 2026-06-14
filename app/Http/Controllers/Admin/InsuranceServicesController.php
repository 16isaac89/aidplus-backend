<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInsuranceServiceRequest;
use App\Http\Requests\UpdateInsuranceServiceRequest;
use App\Models\InsuranceCategory;
use App\Models\InsuranceService;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class InsuranceServicesController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('insurance_service_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $services = InsuranceService::with('category')->latest()->get();

        return view('admin.insurance-services.index', compact('services'));
    }

    public function create()
    {
        abort_if(Gate::denies('insurance_service_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = InsuranceCategory::orderBy('name')->get();

        return view('admin.insurance-services.create', compact('categories'));
    }

    public function store(StoreInsuranceServiceRequest $request)
    {
        InsuranceService::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.insurance-services.index')->with('message', 'Insurance service created successfully.');
    }

    public function edit(InsuranceService $insuranceService)
    {
        abort_if(Gate::denies('insurance_service_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = InsuranceCategory::orderBy('name')->get();

        return view('admin.insurance-services.edit', compact('insuranceService', 'categories'));
    }

    public function update(UpdateInsuranceServiceRequest $request, InsuranceService $insuranceService)
    {
        $insuranceService->update($request->validated() + ['updated_by' => $request->user()->id]);

        return redirect()->route('admin.insurance-services.index')->with('message', 'Insurance service updated successfully.');
    }

    public function destroy(InsuranceService $insuranceService)
    {
        abort_if(Gate::denies('insurance_service_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $insuranceService->delete();

        return back()->with('message', 'Insurance service deleted successfully.');
    }
}
