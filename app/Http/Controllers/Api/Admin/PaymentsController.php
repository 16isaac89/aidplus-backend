<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Payments\UpdateClientPaymentStatusRequest;
use App\Http\Resources\PaymentTransactionResource;
use App\Models\ClientPaymentTransaction;
use App\Services\Payments\ClientPaymentTransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentsController extends ApiController
{
    public function __construct(private readonly ClientPaymentTransactionService $paymentService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $payments = ClientPaymentTransaction::with(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('payment_method'), fn ($query) => $query->where('payment_method', $request->string('payment_method')))
            ->latest()
            ->paginate(25);

        return $this->paginated($payments, PaymentTransactionResource::collection($payments), 'Payments list.');
    }

    public function show(ClientPaymentTransaction $payment): JsonResponse
    {
        return $this->success(new PaymentTransactionResource($payment->load(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])), 'Payment details.');
    }

    public function complete(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): JsonResponse
    {
        $payment = $this->paymentService->markStatus($payment, $request->user(), 'completed', $request->validated());

        return $this->success(new PaymentTransactionResource($payment), 'Payment marked as completed.');
    }

    public function fail(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): JsonResponse
    {
        $payment = $this->paymentService->markStatus($payment, $request->user(), 'failed', $request->validated());

        return $this->success(new PaymentTransactionResource($payment), 'Payment marked as failed.');
    }

    public function cancel(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): JsonResponse
    {
        $payment = $this->paymentService->markStatus($payment, $request->user(), 'cancelled', $request->validated());

        return $this->success(new PaymentTransactionResource($payment), 'Payment cancelled.');
    }
}
