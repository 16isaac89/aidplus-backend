<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyClaimRequest;
use App\Http\Requests\StoreClaimRequest;
use App\Http\Requests\UpdateClaimRequest;
use App\Models\Claim;
use App\Models\ClaimAttachment;
use App\Models\ClaimStatusHistory;
use App\Models\Client;
use App\Models\Broker;
use App\Models\ServiceProvider;
use App\Services\Claims\ClaimWorkflowService;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class ClaimsController extends Controller
{
    public function __construct(private readonly ClaimWorkflowService $workflowService)
    {
    }

    public function index(Request $request)
    {
        abort_if(Gate::denies('claim_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $query = Claim::with(['serviceProvider', 'client', 'broker']);

        if ($request->filled('claim_number')) {
            $query->where('claim_number', 'like', '%' . $request->claim_number . '%');
        }

        if ($request->filled('service_provider_id')) {
            $query->where('service_provider_id', $request->service_provider_id);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('broker_id')) {
            $query->where('broker_id', $request->broker_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } elseif ($request->filled('status_bucket')) {
            $statusBuckets = [
                'new' => ['draft', 'submitted'],
                'assessed' => ['under_review', 'approved', 'partially_approved'],
                'pending_payment' => ['approved', 'partially_approved'],
                'paid' => ['paid'],
            ];

            if (isset($statusBuckets[$request->string('status_bucket')->toString()])) {
                $query->whereIn('status', $statusBuckets[$request->string('status_bucket')->toString()]);
            }
        }

        if ($request->filled('service_date_from')) {
            $query->where('service_date', '>=', $request->service_date_from);
        }

        if ($request->filled('service_date_to')) {
            $query->where('service_date', '<=', $request->service_date_to);
        }

        if ($request->filled('claim_date_from')) {
            $query->where('claim_date', '>=', $request->claim_date_from);
        }

        if ($request->filled('claim_date_to')) {
            $query->where('claim_date', '<=', $request->claim_date_to);
        }

        $claims = $query->latest()->get();
        $serviceProviders = ServiceProvider::orderBy('name')->get(['id', 'uuid', 'name']);
        $clients = Client::orderBy('first_name')->orderBy('company_name')->get();
        $brokers = Broker::orderBy('name')->get(['id', 'uuid', 'name']);

        return view('admin.claims.index', compact('claims', 'serviceProviders', 'clients', 'brokers'));
    }

    public function create()
    {
        abort_if(Gate::denies('claim_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProviders = ServiceProvider::pluck('name', 'id');
        $clients          = Client::with('broker')->get()->pluck('display_name', 'id');
        $brokers          = Broker::pluck('name', 'id');

        return view('admin.claims.create', compact('serviceProviders', 'clients', 'brokers'));
    }

    public function store(StoreClaimRequest $request)
    {
        $data = $request->all();
        $data['claim_number'] = Claim::generateClaimNumber();
        $data['created_by']   = auth()->id();
        $data['status']       = 'draft';

        $claim = Claim::create($data);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => null,
            'new_status' => 'draft',
            'notes'      => 'Claim created',
            'changed_by' => auth()->id(),
        ]);

        return redirect()->route('admin.claims.show', $claim);
    }

    public function edit(Claim $claim)
    {
        abort_if(Gate::denies('claim_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless(in_array($claim->status, ['draft', 'rejected']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $serviceProviders = ServiceProvider::pluck('name', 'id');
        $clients          = Client::with('broker')->get()->pluck('display_name', 'id');
        $brokers          = Broker::pluck('name', 'id');

        return view('admin.claims.edit', compact('claim', 'serviceProviders', 'clients', 'brokers'));
    }

    public function update(UpdateClaimRequest $request, Claim $claim)
    {
        $data = $request->all();
        $data['updated_by'] = auth()->id();

        $claim->update($data);

        return redirect()->route('admin.claims.show', $claim);
    }

    public function show(Claim $claim)
    {
        abort_if(Gate::denies('claim_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $claim->load([
            'serviceProvider',
            'client',
            'broker',
            'attachments',
            'statusHistories.changedByUser',
            'createdBy',
            'updatedBy',
            'submittedByUser',
            'reviewedByUser',
            'approvedByUser',
            'paidByUser',
        ]);

        return view('admin.claims.show', compact('claim'));
    }

    public function destroy(Claim $claim)
    {
        abort_if(Gate::denies('claim_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless($claim->status === 'draft', Response::HTTP_FORBIDDEN, '403 Forbidden');

        $claim->delete();

        return back();
    }

    public function massDestroy(MassDestroyClaimRequest $request)
    {
        $claims = Claim::whereIn('id', request('ids'))->where('status', 'draft')->get();

        foreach ($claims as $claim) {
            $claim->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function submit(Claim $claim)
    {
        abort_if(Gate::denies('claim_submit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless($claim->status === 'draft', Response::HTTP_FORBIDDEN, '403 Forbidden');

        $oldStatus = $claim->status;

        $claim->update([
            'status'       => 'submitted',
            'submitted_at' => now(),
            'submitted_by' => auth()->id(),
        ]);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => 'submitted',
            'notes'      => 'Claim submitted for review',
            'changed_by' => auth()->id(),
        ]);

        return back();
    }

    public function review(Claim $claim)
    {
        abort_if(Gate::denies('claim_review'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless($claim->status === 'submitted', Response::HTTP_FORBIDDEN, '403 Forbidden');

        $oldStatus = $claim->status;

        $claim->update([
            'status'       => 'under_review',
            'reviewed_at'  => now(),
            'reviewed_by'  => auth()->id(),
        ]);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => 'under_review',
            'notes'      => 'Claim is under review',
            'changed_by' => auth()->id(),
        ]);

        return back();
    }

    public function approve(Request $request, Claim $claim)
    {
        abort_if(Gate::denies('claim_approve'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless(in_array($claim->status, ['submitted', 'under_review']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'amount_approved' => 'required|numeric|min:0',
        ]);

        $oldStatus = $claim->status;

        $claim->update([
            'status'         => 'approved',
            'amount_approved' => $request->amount_approved,
            'approved_at'    => now(),
            'approved_by'    => auth()->id(),
        ]);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => 'approved',
            'notes'      => 'Claim approved',
            'changed_by' => auth()->id(),
        ]);

        return back();
    }

    public function partiallyApprove(Request $request, Claim $claim)
    {
        abort_if(Gate::denies('claim_approve'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless(in_array($claim->status, ['submitted', 'under_review']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'amount_approved' => 'required|numeric|min:0',
        ]);

        $oldStatus = $claim->status;

        $claim->update([
            'status'         => 'partially_approved',
            'amount_approved' => $request->amount_approved,
            'approved_at'    => now(),
            'approved_by'    => auth()->id(),
        ]);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => 'partially_approved',
            'notes'      => 'Claim partially approved',
            'changed_by' => auth()->id(),
        ]);

        return back();
    }

    public function reject(Request $request, Claim $claim)
    {
        abort_if(Gate::denies('claim_reject'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        abort_unless(in_array($claim->status, ['submitted', 'under_review']), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $oldStatus = $claim->status;

        $claim->update([
            'status'            => 'rejected',
            'rejection_reason'  => $request->rejection_reason,
        ]);

        ClaimStatusHistory::create([
            'claim_id'   => $claim->id,
            'old_status' => $oldStatus,
            'new_status' => 'rejected',
            'notes'      => $request->rejection_reason,
            'changed_by' => auth()->id(),
        ]);

        return back();
    }

    public function markAsPaid(Claim $claim)
    {
        abort_if(Gate::denies('claim_mark_paid'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->workflowService->markPaid($claim, request()->user());

        return back();
    }

    public function uploadAttachment(Request $request, Claim $claim)
    {
        abort_if(Gate::denies('claim_upload_attachment'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $request->validate([
            'file'            => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'attachment_type' => 'required|string',
        ]);

        $this->workflowService->storeAttachment($claim, $request->file('file'), $request->attachment_type, $request->user());

        return back();
    }

    public function deleteAttachment(ClaimAttachment $attachment)
    {
        abort_if(Gate::denies('claim_delete_attachment'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $this->workflowService->deleteAttachment($attachment);

        return back();
    }

    public function downloadAttachment(Claim $claim, ClaimAttachment $attachment)
    {
        abort_if(Gate::denies('claim_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        abort_unless($attachment->claim_id === $claim->id, Response::HTTP_NOT_FOUND, '404 Not Found');

        return Storage::disk('private')->download($attachment->file_path, $attachment->original_name);
    }

    public function dashboard()
    {
        abort_if(Gate::denies('claims_dashboard_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $totalClaims        = Claim::count();
        $draftClaims        = Claim::where('status', 'draft')->count();
        $pendingClaims      = Claim::where('status', 'submitted')->count();
        $underReviewClaims  = Claim::where('status', 'under_review')->count();
        $approvedClaims     = Claim::where('status', 'approved')->count();
        $partiallyApproved  = Claim::where('status', 'partially_approved')->count();
        $rejectedClaims     = Claim::where('status', 'rejected')->count();
        $paidClaims         = Claim::where('status', 'paid')->count();
        $recentClaims       = Claim::with(['client', 'serviceProvider', 'broker'])->latest()->take(10)->get();
        $totalAmountClaimed = Claim::sum('amount_claimed');
        $totalAmountApproved = Claim::sum('amount_approved');
        $totalAmountPaid = Claim::where('status', 'paid')->sum('amount_approved');

        $stats = [
            'total' => $totalClaims,
            'draft' => $draftClaims,
            'submitted' => $pendingClaims,
            'under_review' => $underReviewClaims,
            'approved' => $approvedClaims,
            'partially_approved' => $partiallyApproved,
            'rejected' => $rejectedClaims,
            'paid' => $paidClaims,
        ];

        $amounts = [
            'total_claimed' => $totalAmountClaimed,
            'total_approved' => $totalAmountApproved,
            'total_paid' => $totalAmountPaid,
        ];

        return view('admin.claims.dashboard', compact(
            'stats',
            'amounts',
            'totalClaims',
            'draftClaims',
            'pendingClaims',
            'underReviewClaims',
            'approvedClaims',
            'partiallyApproved',
            'rejectedClaims',
            'paidClaims',
            'recentClaims',
            'totalAmountClaimed',
            'totalAmountApproved'
        ));
    }
}
