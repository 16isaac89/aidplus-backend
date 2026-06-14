<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreZoneRequest;
use App\Http\Requests\UpdateZoneRequest;
use App\Models\Zone;
use Gate;
use Symfony\Component\HttpFoundation\Response;

class ZonesController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('zone_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $zones = Zone::withCount(['areas', 'clients'])->latest()->get();

        return view('admin.zones.index', compact('zones'));
    }

    public function create()
    {
        abort_if(Gate::denies('zone_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.zones.create');
    }

    public function store(StoreZoneRequest $request)
    {
        Zone::create($request->validated() + ['created_by' => $request->user()->id]);

        return redirect()->route('admin.zones.index')->with('message', 'Zone created successfully.');
    }

    public function edit(Zone $zone)
    {
        abort_if(Gate::denies('zone_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.zones.edit', compact('zone'));
    }

    public function update(UpdateZoneRequest $request, Zone $zone)
    {
        $zone->update($request->validated() + ['updated_by' => $request->user()->id]);

        return redirect()->route('admin.zones.index')->with('message', 'Zone updated successfully.');
    }

    public function destroy(Zone $zone)
    {
        abort_if(Gate::denies('zone_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $zone->delete();

        return back()->with('message', 'Zone deleted successfully.');
    }
}
