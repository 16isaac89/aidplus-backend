<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInsuranceCategoryRequest;
use App\Http\Requests\UpdateInsuranceCategoryRequest;
use App\Models\InsuranceCategory;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class InsuranceCategoriesController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('insurance_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $categories = InsuranceCategory::withCount('services')->latest()->get();

        return view('admin.insurance-categories.index', compact('categories'));
    }

    public function create()
    {
        abort_if(Gate::denies('insurance_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.insurance-categories.create');
    }

    public function store(StoreInsuranceCategoryRequest $request)
    {
        InsuranceCategory::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.insurance-categories.index')->with('message', 'Insurance category created successfully.');
    }

    public function edit(InsuranceCategory $insuranceCategory)
    {
        abort_if(Gate::denies('insurance_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.insurance-categories.edit', compact('insuranceCategory'));
    }

    public function update(UpdateInsuranceCategoryRequest $request, InsuranceCategory $insuranceCategory)
    {
        $insuranceCategory->update($request->validated() + ['updated_by' => $request->user()->id]);

        return redirect()->route('admin.insurance-categories.index')->with('message', 'Insurance category updated successfully.');
    }

    public function destroy(InsuranceCategory $insuranceCategory)
    {
        abort_if(Gate::denies('insurance_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $insuranceCategory->delete();

        return back()->with('message', 'Insurance category deleted successfully.');
    }
}
