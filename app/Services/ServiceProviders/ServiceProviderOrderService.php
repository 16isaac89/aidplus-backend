<?php

namespace App\Services\ServiceProviders;

use App\Models\Good;
use App\Models\ServiceProviderOrder;
use App\Models\ServiceProviderOrderItem;
use App\Models\User;
use App\Services\Inventory\GoodsInventoryService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServiceProviderOrderService
{
    public function __construct(
        private readonly GoodsInventoryService $inventoryService,
        private readonly ServiceProviderWalletService $walletService,
    ) {
    }

    public function createSubmittedOrder(array $data, User $actor): ServiceProviderOrder
    {
        return DB::transaction(function () use ($data, $actor) {
            $items = collect($data['items'])->filter(fn ($item) => (int) ($item['quantity'] ?? 0) > 0)->values();

            $order = ServiceProviderOrder::create([
                'order_number' => ServiceProviderOrder::generateOrderNumber(),
                'service_provider_id' => $actor->service_provider_id,
                'status' => 'submitted',
                'notes' => Arr::get($data, 'notes'),
                'submitted_at' => now(),
                'ordered_by' => $actor->id,
            ]);

            $total = 0;

            foreach ($items as $itemData) {
                $good = Good::where('status', 'active')->findOrFail($itemData['good_id']);
                $quantity = (int) $itemData['quantity'];
                $lineTotal = $quantity * (float) $good->unit_price;
                $total += $lineTotal;

                ServiceProviderOrderItem::create([
                    'service_provider_order_id' => $order->id,
                    'good_id' => $good->id,
                    'quantity' => $quantity,
                    'unit_price' => $good->unit_price,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update(['total_amount' => $total]);

            return $order->load(['items.good', 'serviceProvider', 'orderedByUser']);
        });
    }

    public function approve(ServiceProviderOrder $order, User $actor): ServiceProviderOrder
    {
        if ($order->status !== 'submitted') {
            throw ValidationException::withMessages(['status' => ['Only submitted orders can be approved.']]);
        }

        $order->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $actor->id,
        ]);

        return $order->refresh();
    }

    public function fulfill(ServiceProviderOrder $order, User $actor): ServiceProviderOrder
    {
        if ($order->status !== 'approved') {
            throw ValidationException::withMessages(['status' => ['Only approved orders can be fulfilled.']]);
        }

        return DB::transaction(function () use ($order, $actor) {
            $order->loadMissing('items.good', 'serviceProvider');

            foreach ($order->items as $item) {
                if ($item->good->current_stock < $item->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => ['Insufficient stock for '.$item->good->name.'.'],
                    ]);
                }
            }

            foreach ($order->items as $item) {
                $this->inventoryService->adjustStock(
                    $item->good,
                    0 - (int) $item->quantity,
                    'order_fulfilled',
                    $actor,
                    'Stock deducted for order '.$order->order_number,
                    ServiceProviderOrder::class,
                    $order->id,
                );
            }

            $this->walletService->debitOrder($order, $actor);

            $order->update([
                'status' => 'fulfilled',
                'fulfilled_at' => now(),
                'fulfilled_by' => $actor->id,
            ]);

            return $order->refresh();
        });
    }

    public function cancel(ServiceProviderOrder $order, User $actor): ServiceProviderOrder
    {
        if ($order->status === 'fulfilled') {
            throw ValidationException::withMessages(['status' => ['Fulfilled orders cannot be cancelled.']]);
        }

        $order->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => $actor->id,
        ]);

        return $order->refresh();
    }
}
