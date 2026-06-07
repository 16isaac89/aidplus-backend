<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceProviderOrder;
use App\Models\ServiceProvider;
use App\Services\ServiceProviders\ServiceProviderOrderService;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ServiceProviderOrdersController extends Controller
{
    public function __construct(private readonly ServiceProviderOrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        abort_if(Gate::denies('goods_orders_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $query = ServiceProviderOrder::with(['serviceProvider', 'items.good', 'orderedByUser', 'approvedByUser', 'fulfilledByUser']);

        if ($request->filled('service_provider_id')) {
            $query->where('service_provider_id', $request->service_provider_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();
        $serviceProviders = ServiceProvider::orderBy('name')->get(['id', 'uuid', 'name']);

        return view('admin.orders.index', compact('orders', 'serviceProviders'));
    }

    public function show(ServiceProviderOrder $order): View
    {
        abort_if(Gate::denies('goods_orders_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order->load(['serviceProvider.wallet', 'items.good', 'orderedByUser', 'approvedByUser', 'fulfilledByUser', 'walletTransactions']);

        return view('admin.orders.show', compact('order'));
    }

    public function approve(ServiceProviderOrder $order): RedirectResponse
    {
        abort_if(Gate::denies('goods_orders_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->orderService->approve($order, request()->user());

        return back()->with('message', 'Order approved successfully.');
    }

    public function fulfill(ServiceProviderOrder $order): RedirectResponse
    {
        abort_if(Gate::denies('goods_orders_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->orderService->fulfill($order, request()->user());

        return back()->with('message', 'Order fulfilled successfully.');
    }

    public function cancel(ServiceProviderOrder $order): RedirectResponse
    {
        abort_if(Gate::denies('goods_orders_manage'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->orderService->cancel($order, request()->user());

        return back()->with('message', 'Order cancelled successfully.');
    }
}
