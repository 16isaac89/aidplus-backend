<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceProviderOrderRequest;
use App\Models\Good;
use App\Models\ServiceProviderOrder;
use App\Services\ServiceProviders\ServiceProviderOrderService;
use Gate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class OrdersController extends Controller
{
    public function __construct(private readonly ServiceProviderOrderService $orderService)
    {
    }

    public function index(): View
    {
        abort_if(Gate::denies('goods_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $orders = ServiceProviderOrder::with(['items.good'])
            ->where('service_provider_id', auth()->user()->service_provider_id)
            ->latest()
            ->get();

        return view('service-providers.orders.index', compact('orders'));
    }

    public function create(): View
    {
        abort_if(Gate::denies('goods_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $goods = Good::where('status', 'active')->orderBy('name')->get();

        return view('service-providers.orders.create', compact('goods'));
    }

    public function store(StoreServiceProviderOrderRequest $request): RedirectResponse
    {
        abort_if(Gate::denies('goods_order_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $order = $this->orderService->createSubmittedOrder($request->validated(), $request->user());

        return redirect()->route('service-provider.orders.show', $order)->with('message', 'Order submitted successfully.');
    }

    public function show(ServiceProviderOrder $order): View
    {
        abort_if(Gate::denies('goods_order_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        abort_unless((int) $order->service_provider_id === (int) auth()->user()->service_provider_id, 404);

        $order->load(['items.good', 'walletTransactions']);

        return view('service-providers.orders.show', compact('order'));
    }
}
