<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\UpdateClientPaymentStatusRequest;
use App\Models\ClientPaymentTransaction;
use App\Services\Payments\ClientPaymentTransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public function __construct(private readonly ClientPaymentTransactionService $paymentService)
    {
    }

    public function index(Request $request)
    {
        $payments = ClientPaymentTransaction::with(['client', 'insuranceCategory', 'createdBy', 'updatedBy'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('payment_method'), fn ($query) => $query->where('payment_method', $request->string('payment_method')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(ClientPaymentTransaction $payment)
    {
        return view('admin.payments.show', [
            'payment' => $payment->load(['client', 'insuranceCategory', 'createdBy', 'updatedBy']),
        ]);
    }

    public function complete(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): RedirectResponse
    {
        $this->paymentService->markStatus($payment, $request->user(), 'completed', $request->validated());

        return back()->with('message', 'Payment marked as completed.');
    }

    public function fail(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): RedirectResponse
    {
        $this->paymentService->markStatus($payment, $request->user(), 'failed', $request->validated());

        return back()->with('message', 'Payment marked as failed.');
    }

    public function cancel(UpdateClientPaymentStatusRequest $request, ClientPaymentTransaction $payment): RedirectResponse
    {
        $this->paymentService->markStatus($payment, $request->user(), 'cancelled', $request->validated());

        return back()->with('message', 'Payment cancelled.');
    }
}
