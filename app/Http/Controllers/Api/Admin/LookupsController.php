<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Area;
use App\Models\InsuranceCategory;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LookupsController extends ApiController
{
    public function insuranceCategories(): JsonResponse
    {
        Gate::authorize('client_access');

        return $this->success(
            InsuranceCategory::query()
                ->where('status', 'active')
                ->orderBy('name')
                ->get()
                ->map(fn (InsuranceCategory $category) => [
                    'id' => $category->uuid,
                    'uuid' => $category->uuid,
                    'internal_id' => $category->id,
                    'name' => $category->name,
                    'description' => $category->description,
                ]),
            'Insurance categories list.'
        );
    }

    public function zones(Request $request): JsonResponse
    {
        Gate::authorize('client_access');

        return $this->success(
            Zone::query()
                ->where('status', 'active')
                ->with(['areas' => fn ($query) => $query->where('status', 'active')->orderBy('name')])
                ->orderBy('name')
                ->get()
                ->map(fn (Zone $zone) => [
                    'id' => $zone->uuid,
                    'uuid' => $zone->uuid,
                    'internal_id' => $zone->id,
                    'name' => $zone->name,
                    'code' => $zone->code,
                    'areas' => $zone->areas->map(fn (Area $area) => [
                        'id' => $area->uuid,
                        'uuid' => $area->uuid,
                        'internal_id' => $area->id,
                        'name' => $area->name,
                        'zone_id' => $zone->uuid,
                    ])->values(),
                ]),
            'Zones list.'
        );
    }

    public function areas(Request $request): JsonResponse
    {
        Gate::authorize('client_access');

        $query = Area::query()->where('status', 'active')->orderBy('name');
        if ($request->filled('zone_id')) {
            $query->whereHas('zone', fn ($zoneQuery) => $zoneQuery->where('uuid', $request->string('zone_id')));
        }

        return $this->success(
            $query->get()->map(fn (Area $area) => [
                'id' => $area->uuid,
                'uuid' => $area->uuid,
                'internal_id' => $area->id,
                'name' => $area->name,
                'zone_id' => $area->zone?->uuid,
                'zone_name' => $area->zone?->name,
            ]),
            'Areas list.'
        );
    }
}
