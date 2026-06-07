<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdjustGoodStockRequest;
use App\Http\Requests\Admin\StoreGoodRequest;
use App\Http\Requests\Admin\UpdateGoodRequest;
use App\Models\Good;
use App\Services\Inventory\GoodsInventoryService;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class GoodsController extends Controller
{
    public function __construct(private readonly GoodsInventoryService $inventoryService)
    {
    }

    public function index(): View
    {
        abort_if(Gate::denies('goods_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $goods = Good::with('stockMovements')->orderBy('name')->get();

        return view('admin.goods.index', compact('goods'));
    }

    public function create(): View
    {
        abort_if(Gate::denies('goods_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.goods.form', [
            'good' => new Good(['status' => 'active', 'unit_of_measure' => 'unit']),
            'action' => route('admin.goods.store'),
            'method' => 'POST',
        ]);
    }

    public function store(StoreGoodRequest $request): RedirectResponse
    {
        abort_if(Gate::denies('goods_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $initialStock = (int) $request->input('current_stock', 0);
        $payload = $request->validated();
        $payload['current_stock'] = 0;

        $good = Good::create($payload + [
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        if ($initialStock !== 0) {
            $this->inventoryService->adjustStock($good, $initialStock, 'restock', $request->user(), 'Initial stock setup');
        }

        return redirect()->route('admin.goods.index')->with('message', 'Good created successfully.');
    }

    public function show(Good $good): View
    {
        abort_if(Gate::denies('goods_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $good->load(['stockMovements.createdBy']);

        return view('admin.goods.show', compact('good'));
    }

    public function edit(Good $good): View
    {
        abort_if(Gate::denies('goods_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.goods.form', [
            'good' => $good,
            'action' => route('admin.goods.update', $good),
            'method' => 'PUT',
        ]);
    }

    public function update(UpdateGoodRequest $request, Good $good): RedirectResponse
    {
        abort_if(Gate::denies('goods_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $validated = $request->validated();
        $newStock = (int) ($validated['current_stock'] ?? $good->current_stock);
        $delta = $newStock - (int) $good->current_stock;

        $good->update(collect($validated)->except('current_stock')->all() + [
            'updated_by' => $request->user()->id,
        ]);

        if ($delta !== 0) {
            $this->inventoryService->adjustStock($good, $delta, 'adjustment', $request->user(), 'Stock updated from goods edit form.');
        }

        return redirect()->route('admin.goods.index')->with('message', 'Good updated successfully.');
    }

    public function adjustStock(AdjustGoodStockRequest $request, Good $good): RedirectResponse
    {
        abort_if(Gate::denies('goods_adjust_stock'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->inventoryService->adjustStock(
            $good,
            (int) $request->input('quantity'),
            $request->string('movement_type')->toString(),
            $request->user(),
            $request->input('notes'),
        );

        return back()->with('message', 'Stock updated successfully.');
    }

    public function destroy(Good $good): RedirectResponse
    {
        abort_if(Gate::denies('goods_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $good->delete();

        return back()->with('message', 'Good deleted successfully.');
    }
}
