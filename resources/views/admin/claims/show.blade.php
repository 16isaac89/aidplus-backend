@extends('layouts.admin')
@section('content')

<div class="card aidplus-surface">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.claim.title') }} - {{ $claim->claim_number }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.claims.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.claim_number') }}
                        </th>
                        <td>
                            {{ $claim->claim_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.service_provider') }}
                        </th>
                        <td>
                            {{ $claim->serviceProvider->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.client') }}
                        </th>
                        <td>
                            {{ $claim->client->display_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.broker') }}
                        </th>
                        <td>
                            {{ $claim->broker->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.service_date') }}
                        </th>
                        <td>
                            {{ $claim->service_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.claim_date') }}
                        </th>
                        <td>
                            {{ $claim->claim_date ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.service_description') }}
                        </th>
                        <td>
                            {{ $claim->service_description ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.diagnosis') }}
                        </th>
                        <td>
                            {{ $claim->diagnosis ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.amount_claimed') }}
                        </th>
                        <td>
                            {{ number_format($claim->amount_claimed, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.amount_approved') }}
                        </th>
                        <td>
                            {{ $claim->amount_approved ? number_format($claim->amount_approved, 2) : 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.status') }}
                        </th>
                        <td>
                            <span class="badge {{ $claim->status_badge }}">
                                {{ App\Models\Claim::STATUS_SELECT[$claim->status] ?? '' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.rejection_reason') }}
                        </th>
                        <td>
                            {{ $claim->rejection_reason ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.review_notes') }}
                        </th>
                        <td>
                            {{ $claim->review_notes ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.submitted_by') }}
                        </th>
                        <td>
                            {{ $claim->submittedByUser->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.submitted_at') }}
                        </th>
                        <td>
                            {{ $claim->submitted_at ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.reviewed_by') }}
                        </th>
                        <td>
                            {{ $claim->reviewedByUser->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.reviewed_at') }}
                        </th>
                        <td>
                            {{ $claim->reviewed_at ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.approved_by') }}
                        </th>
                        <td>
                            {{ $claim->approvedByUser->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.approved_at') }}
                        </th>
                        <td>
                            {{ $claim->approved_at ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.paid_by') }}
                        </th>
                        <td>
                            {{ $claim->paidByUser->name ?? 'N/A' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.claim.fields.paid_at') }}
                        </th>
                        <td>
                            {{ $claim->paid_at ?? 'N/A' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- Workflow Action Buttons --}}
            <div class="mb-4">
                <h5>{{ trans('cruds.claim.actions.workflow') }}</h5>

                @if($claim->status === 'draft')
                    @can('claim_submit')
                        <form action="{{ route('admin.claims.submit', $claim) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Submit this claim?')">Submit Claim</button>
                        </form>
                    @endcan
                @endif

                @if($claim->status === 'submitted')
                    @can('claim_review')
                        <form action="{{ route('admin.claims.review', $claim) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-warning" onclick="return confirm('Begin reviewing this claim?')">Review Claim</button>
                        </form>
                    @endcan
                @endif

                @if($claim->status === 'under_review')
                    @can('claim_approve')
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">Approve</button>
                    @endcan
                    @can('claim_approve')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#partialApproveModal">Partially Approve</button>
                    @endcan
                    @can('claim_reject')
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Reject</button>
                    @endcan
                @endif

                @if($claim->status === 'approved' || $claim->status === 'partially_approved')
                    @can('claim_mark_paid')
                        <form action="{{ route('admin.claims.markAsPaid', $claim) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-dark" onclick="return confirm('Mark this claim as paid?')">Mark as Paid</button>
                        </form>
                    @endcan
                @endif
            </div>

            {{-- Approve Modal --}}
            @can('claim_approve')
                <div class="modal fade" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{ route('admin.claims.approve', $claim) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="approveModalLabel">Approve Claim</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                        
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="required" for="amount_approved">{{ trans('cruds.claim.fields.amount_approved') }}</label>
                                        <input class="form-control" type="number" step="0.01" name="amount_approved" id="amount_approved" value="{{ $claim->amount_claimed }}" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-success">Approve</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Partially Approve Modal --}}
            @can('claim_approve')
                <div class="modal fade" id="partialApproveModal" tabindex="-1" role="dialog" aria-labelledby="partialApproveModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{ route('admin.claims.partiallyApprove', $claim) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="partialApproveModalLabel">Partially Approve Claim</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                        
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="required" for="amount_approved">{{ trans('cruds.claim.fields.amount_approved') }}</label>
                                        <input class="form-control" type="number" step="0.01" name="amount_approved" id="amount_approved" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Partially Approve</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Reject Modal --}}
            @can('claim_reject')
                <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <form action="{{ route('admin.claims.reject', $claim) }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title" id="rejectModalLabel">Reject Claim</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                                        
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label class="required" for="rejection_reason">Rejection Reason</label>
                                        <textarea class="form-control" name="rejection_reason" id="rejection_reason" rows="4" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-danger">Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endcan

            {{-- Attachments Section --}}
            <div class="mb-4">
                <h5>{{ trans('cruds.claim.attachments.title') }}</h5>

                @if($claim->attachments->count() > 0)
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>{{ trans('cruds.claim.fields.attachment_type') }}</th>
                                <th>{{ trans('cruds.claim.fields.file_name') }}</th>
                                <th>{{ trans('cruds.claim.fields.file_size') }}</th>
                                <th>{{ trans('cruds.claim.fields.uploaded_by') }}</th>
                                <th>&nbsp;</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($claim->attachments as $attachment)
                                <tr>
                                    <td>
                                        {{ App\Models\Claim::ATTACHMENT_TYPE_SELECT[$attachment->attachment_type] ?? '' }}
                                    </td>
                                    <td>
                                        {{ $attachment->original_name }}
                                    </td>
                                    <td>
                                        {{ $attachment->file_size_formatted }}
                                    </td>
                                    <td>
                                        {{ $attachment->uploadedBy->name ?? '' }}
                                    </td>
                                    <td>
                                        <a href="{{ $attachment->file_url }}" target="_blank" class="btn btn-xs btn-primary">
                                            <i class="fas fa-download"></i> {{ trans('global.download') }}
                                        </a>
                                        @can('claim_delete')
                                            <form action="{{ route('admin.claims.deleteAttachment', [$claim->id, $attachment->id]) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                                @method('DELETE')
                                                @csrf
                                                <button type="submit" class="btn btn-xs btn-danger">
                                                    <i class="fas fa-trash"></i> {{ trans('global.delete') }}
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>{{ trans('cruds.claim.attachments.no_attachments') }}</p>
                @endif

                @can('claim_edit')
                    <div class="mt-3">
                        <h6>{{ trans('cruds.claim.attachments.upload_new') }}</h6>
                        <div class="form-group">
                            <label for="attachment_type">{{ trans('cruds.claim.fields.attachment_type') }}</label>
                            <select class="form-control" name="attachment_type" id="attachment_type">
                                @foreach(App\Models\Claim::ATTACHMENT_TYPE_SELECT as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="needsclick dropzone" id="attachment-dropzone"></div>
                    </div>
                @endcan
            </div>

            {{-- Status History Timeline --}}
            <div class="mb-4">
                <h5>{{ trans('cruds.claim.status_history.title') }}</h5>

                @if($claim->statusHistories->count() > 0)
                    <div class="timeline">
                        @foreach($claim->statusHistories as $history)
                            <div class="timeline-item mb-3">
                                <div class="card">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <div>
                                                <span class="badge badge-secondary">
                                                    {{ App\Models\Claim::STATUS_SELECT[$history->old_status] ?? 'N/A' }}
                                                </span>
                                                <i class="fas fa-arrow-right mx-1"></i>
                                                <span class="badge {{ in_array($history->new_status, array_keys(App\Models\Claim::STATUS_SELECT)) ? '' : 'badge-secondary' }}">
                                                    @php
                                                        $badgeMap = [
                                                            'draft'              => 'badge-secondary',
                                                            'submitted'          => 'badge-info',
                                                            'under_review'       => 'badge-warning',
                                                            'approved'           => 'badge-success',
                                                            'partially_approved' => 'badge-primary',
                                                            'rejected'           => 'badge-danger',
                                                            'paid'               => 'badge-dark',
                                                        ];
                                                    @endphp
                                                    <span class="badge {{ $badgeMap[$history->new_status] ?? 'badge-secondary' }}">
                                                        {{ App\Models\Claim::STATUS_SELECT[$history->new_status] ?? $history->new_status }}
                                                    </span>
                                                </span>
                                            </div>
                                            <small class="text-muted">{{ $history->created_at }}</small>
                                        </div>
                                        @if($history->notes)
                                            <p class="mb-1">{{ $history->notes }}</p>
                                        @endif
                                        <small class="text-muted">
                                            {{ trans('cruds.claim.status_history.changed_by') }}: {{ $history->changedByUser->name ?? '' }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>{{ trans('cruds.claim.status_history.no_history') }}</p>
                @endif
            </div>

            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.claims.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection

@section('scripts')
<script>
    Dropzone.options.attachmentDropzone = {
        url: '{{ route("admin.claims.uploadAttachment", $claim) }}',
        maxFilesize: 10,
        acceptedFiles: '.pdf,.jpg,.jpeg,.png,.doc,.docx',
        headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
        params: {
            attachment_type: function() {
                return document.getElementById('attachment_type').value;
            }
        },
        success: function(file, response) {
            location.reload();
        },
        error: function(file, response) {
            if ($.type(response) === 'string') {
                var message = response;
            } else {
                var message = response.errors.file;
            }
            file.previewElement.classList.add('dz-error');
            _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]');
            _results = [];
            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                node = _ref[_i];
                _results.push(node.textContent = message);
            }
            return _results;
        }
    };
</script>
@endsection
