<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAreaRequest;
use App\Http\Requests\UpdateAreaRequest;
use App\Models\Area;
use App\Models\Zone;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class AreasController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('area_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $areas = Area::with(['zone'])->withCount('clients')->latest()->get();

        return view('admin.areas.index', compact('areas'));
    }

    public function create()
    {
        abort_if(Gate::denies('area_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $zones = Zone::orderBy('name')->get();

        return view('admin.areas.create', compact('zones'));
    }

    public function store(StoreAreaRequest $request)
    {
        Area::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.areas.index')->with('message', 'Area created successfully.');
    }

    public function edit(Area $area)
    {
        abort_if(Gate::denies('area_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $zones = Zone::orderBy('name')->get();

        return view('admin.areas.edit', compact('area', 'zones'));
    }

    public function update(UpdateAreaRequest $request, Area $area)
    {
        $area->update($request->validated() + ['updated_by' => $request->user()->id]);

        return redirect()->route('admin.areas.index')->with('message', 'Area updated successfully.');
    }

    public function destroy(Area $area)
    {
        abort_if(Gate::denies('area_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $area->delete();

        return back()->with('message', 'Area deleted successfully.');
    }
}
