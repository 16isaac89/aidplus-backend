@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.serviceProvider.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.service-providers.update", [$serviceProvider->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.serviceProvider.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $serviceProvider->name) }}" required>
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="provider_type">{{ trans('cruds.serviceProvider.fields.provider_type') }}</label>
                <select class="form-control {{ $errors->has('provider_type') ? 'is-invalid' : '' }}" name="provider_type" id="provider_type" required>
                    <option value disabled {{ old('provider_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\ServiceProvider::PROVIDER_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('provider_type', $serviceProvider->provider_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('provider_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('provider_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.provider_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="ownership_type">{{ trans('cruds.serviceProvider.fields.ownership_type') }}</label>
                <select class="form-control {{ $errors->has('ownership_type') ? 'is-invalid' : '' }}" name="ownership_type" id="ownership_type" required>
                    <option value disabled {{ old('ownership_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\ServiceProvider::OWNERSHIP_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('ownership_type', $serviceProvider->ownership_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('ownership_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('ownership_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.ownership_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="registration_number">{{ trans('cruds.serviceProvider.fields.registration_number') }}</label>
                <input class="form-control {{ $errors->has('registration_number') ? 'is-invalid' : '' }}" type="text" name="registration_number" id="registration_number" value="{{ old('registration_number', $serviceProvider->registration_number) }}">
                @if($errors->has('registration_number'))
                    <div class="invalid-feedback">
                        {{ $errors->first('registration_number') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.registration_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="phone">{{ trans('cruds.serviceProvider.fields.phone') }}</label>
                <input class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" type="text" name="phone" id="phone" value="{{ old('phone', $serviceProvider->phone) }}">
                @if($errors->has('phone'))
                    <div class="invalid-feedback">
                        {{ $errors->first('phone') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.phone_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="email">{{ trans('cruds.serviceProvider.fields.email') }}</label>
                <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email" name="email" id="email" value="{{ old('email', $serviceProvider->email) }}">
                @if($errors->has('email'))
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.email_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="address">{{ trans('cruds.serviceProvider.fields.address') }}</label>
                <textarea class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" name="address" id="address">{{ old('address', $serviceProvider->address) }}</textarea>
                @if($errors->has('address'))
                    <div class="invalid-feedback">
                        {{ $errors->first('address') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.address_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="district">{{ trans('cruds.serviceProvider.fields.district') }}</label>
                <input class="form-control {{ $errors->has('district') ? 'is-invalid' : '' }}" type="text" name="district" id="district" value="{{ old('district', $serviceProvider->district) }}">
                @if($errors->has('district'))
                    <div class="invalid-feedback">
                        {{ $errors->first('district') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.district_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="city">{{ trans('cruds.serviceProvider.fields.city') }}</label>
                <input class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}" type="text" name="city" id="city" value="{{ old('city', $serviceProvider->city) }}">
                @if($errors->has('city'))
                    <div class="invalid-feedback">
                        {{ $errors->first('city') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.city_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="status">{{ trans('cruds.serviceProvider.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status" required>
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\ServiceProvider::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $serviceProvider->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.status_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.serviceProvider.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $serviceProvider->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.serviceProvider.fields.notes_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection

@section('scripts')

@endsection
