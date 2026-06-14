<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\StoreClientPaymentRequest;
use App\Models\ClientPaymentTransaction;
use App\Models\InsuranceCategory;
use App\Services\Payments\ClientPaymentTransactionService;
use Illuminate\Http\Request;

class PaymentsController extends Controller
{
    public function __construct(private readonly ClientPaymentTransactionService $paymentService)
    {
    }

    public function index(Request $request)
    {
        $payments = ClientPaymentTransaction::visibleTo($request->user())
            ->with(['insuranceCategory', 'createdBy', 'updatedBy'])
            ->latest()
            ->paginate(15);

        return view('clients.payments.index', compact('payments'));
    }

    public function create()
    {
        $categories = InsuranceCategory::query()->where('status', 'active')->orderBy('name')->get(['uuid', 'name', 'description']);

        return view('clients.payments.create', compact('categories'));
    }

    public function store(StoreClientPaymentRequest $request)
    {
        $payment = $this->paymentService->createForClient($request->user(), $request->validated());

        return redirect()->route('client.payments.show', $payment)->with('message', 'Payment submitted successfully.');
    }

    public function show(ClientPaymentTransaction $payment)
    {
        abort_unless($payment->client_id === auth()->user()->client_id, 404);

        return view('clients.payments.show', [
            'payment' => $payment->load(['insuranceCategory', 'createdBy', 'updatedBy']),
        ]);
    }
}
