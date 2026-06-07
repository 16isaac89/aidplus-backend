@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.claim.title_singular') }}
    </div>

    <div class="card-body">
        @if($claim->status !== 'draft' && $claim->status !== 'rejected')
            <div class="alert alert-warning">
                {{ trans('cruds.claim.messages.cannot_edit') }}
            </div>
        @else
            <form method="POST" action="{{ route("admin.claims.update", [$claim->id]) }}">
                @method('PUT')
                @csrf
                <div class="form-group">
                    <label class="required" for="service_provider_id">{{ trans('cruds.claim.fields.service_provider') }}</label>
                    <select class="form-control select2 {{ $errors->has('service_provider_id') ? 'is-invalid' : '' }}" name="service_provider_id" id="service_provider_id" required>
                        <option value disabled {{ old('service_provider_id', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                        @foreach($serviceProviders as $id => $name)
                            <option value="{{ $id }}" {{ old('service_provider_id', $claim->service_provider_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('service_provider_id'))
                        <div class="invalid-feedback">
                            {{ $errors->first('service_provider_id') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="required" for="client_id">{{ trans('cruds.claim.fields.client') }}</label>
                    <select class="form-control select2 {{ $errors->has('client_id') ? 'is-invalid' : '' }}" name="client_id" id="client_id" required>
                        <option value disabled {{ old('client_id', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                        @foreach($clients as $id => $name)
                            <option value="{{ $id }}" {{ old('client_id', $claim->client_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('client_id'))
                        <div class="invalid-feedback">
                            {{ $errors->first('client_id') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="broker_id">{{ trans('cruds.claim.fields.broker') }}</label>
                    <select class="form-control select2 {{ $errors->has('broker_id') ? 'is-invalid' : '' }}" name="broker_id" id="broker_id">
                        <option value="">{{ trans('global.pleaseSelect') }}</option>
                        @foreach($brokers as $id => $name)
                            <option value="{{ $id }}" {{ old('broker_id', $claim->broker_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('broker_id'))
                        <div class="invalid-feedback">
                            {{ $errors->first('broker_id') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="required" for="service_date">{{ trans('cruds.claim.fields.service_date') }}</label>
                    <input class="form-control {{ $errors->has('service_date') ? 'is-invalid' : '' }}" type="date" name="service_date" id="service_date" value="{{ old('service_date', $claim->service_date ? $claim->service_date->format('Y-m-d') : '') }}" required>
                    @if($errors->has('service_date'))
                        <div class="invalid-feedback">
                            {{ $errors->first('service_date') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="required" for="claim_date">{{ trans('cruds.claim.fields.claim_date') }}</label>
                    <input class="form-control {{ $errors->has('claim_date') ? 'is-invalid' : '' }}" type="date" name="claim_date" id="claim_date" value="{{ old('claim_date', $claim->claim_date ? $claim->claim_date->format('Y-m-d') : '') }}" required>
                    @if($errors->has('claim_date'))
                        <div class="invalid-feedback">
                            {{ $errors->first('claim_date') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="required" for="service_description">{{ trans('cruds.claim.fields.service_description') }}</label>
                    <textarea class="form-control {{ $errors->has('service_description') ? 'is-invalid' : '' }}" name="service_description" id="service_description" rows="3" required>{{ old('service_description', $claim->service_description) }}</textarea>
                    @if($errors->has('service_description'))
                        <div class="invalid-feedback">
                            {{ $errors->first('service_description') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label for="diagnosis">{{ trans('cruds.claim.fields.diagnosis') }}</label>
                    <textarea class="form-control {{ $errors->has('diagnosis') ? 'is-invalid' : '' }}" name="diagnosis" id="diagnosis" rows="3">{{ old('diagnosis', $claim->diagnosis) }}</textarea>
                    @if($errors->has('diagnosis'))
                        <div class="invalid-feedback">
                            {{ $errors->first('diagnosis') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="required" for="amount_claimed">{{ trans('cruds.claim.fields.amount_claimed') }}</label>
                    <input class="form-control {{ $errors->has('amount_claimed') ? 'is-invalid' : '' }}" type="number" step="0.01" name="amount_claimed" id="amount_claimed" value="{{ old('amount_claimed', $claim->amount_claimed) }}" required>
                    @if($errors->has('amount_claimed'))
                        <div class="invalid-feedback">
                            {{ $errors->first('amount_claimed') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <label>{{ trans('cruds.claim.fields.status') }}</label>
                    <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                        <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                        <option value="draft" {{ old('status', $claim->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="submitted" {{ old('status', $claim->status) === 'submitted' ? 'selected' : '' }}>Submitted</option>
                    </select>
                    @if($errors->has('status'))
                        <div class="invalid-feedback">
                            {{ $errors->first('status') }}
                        </div>
                    @endif
                </div>
                <div class="form-group">
                    <button class="btn btn-danger" type="submit">
                        {{ trans('global.save') }}
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>



@endsection
