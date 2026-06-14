<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Api\ApiController;
use App\Http\Requests\Payments\StoreClientPaymentRequest;
use App\Http\Resources\PaymentTransactionResource;
use App\Models\ClientPaymentTransaction;
use App\Models\InsuranceCategory;
use App\Services\Payments\ClientPaymentTransactionService;
use Illuminate\Http\JsonResponse;

class PaymentsController extends ApiController
{
    public function __construct(private readonly ClientPaymentTransactionService $paymentService)
    {
    }

    public function categories(): JsonResponse
    {
        $categories = InsuranceCategory::query()->where('status', 'active')->orderBy('name')->get(['uuid', 'name', 'description']);

        return $this->success($categories, 'Insurance categories list.');
    }

    public function index(): JsonResponse
    {
        $payments = ClientPaymentTransaction::visibleTo(request()->user())
            ->with(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])
            ->latest()
            ->paginate(25);

        return $this->paginated($payments, PaymentTransactionResource::collection($payments), 'Client payments list.');
    }

    public function store(StoreClientPaymentRequest $request): JsonResponse
    {
        $payment = $this->paymentService->createForClient($request->user(), $request->validated());

        return $this->success(new PaymentTransactionResource($payment->load(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])), 'Payment submitted successfully.', 201);
    }

    public function show(ClientPaymentTransaction $payment): JsonResponse
    {
        abort_unless($payment->client_id === request()->user()->client_id, 404);

        return $this->success(new PaymentTransactionResource($payment->load(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])), 'Payment details.');
    }
}
