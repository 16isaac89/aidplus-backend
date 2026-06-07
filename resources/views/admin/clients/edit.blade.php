@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.client.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.clients.update", [$client->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="client_type">{{ trans('cruds.client.fields.client_type') }}</label>
                <select class="form-control {{ $errors->has('client_type') ? 'is-invalid' : '' }}" name="client_type" id="client_type" required>
                    <option value disabled {{ old('client_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Client::CLIENT_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('client_type', $client->client_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('client_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('client_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.client_type_helper') }}</span>
            </div>

            <div id="individual-fields" style="display: none;">
                <div class="form-group">
                    <label for="first_name" id="first_name_label">{{ trans('cruds.client.fields.first_name') }}</label>
                    <input class="form-control {{ $errors->has('first_name') ? 'is-invalid' : '' }}" type="text" name="first_name" id="first_name" value="{{ old('first_name', $client->first_name) }}">
                    @if($errors->has('first_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('first_name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.first_name_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="last_name" id="last_name_label">{{ trans('cruds.client.fields.last_name') }}</label>
                    <input class="form-control {{ $errors->has('last_name') ? 'is-invalid' : '' }}" type="text" name="last_name" id="last_name" value="{{ old('last_name', $client->last_name) }}">
                    @if($errors->has('last_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('last_name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.last_name_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="gender">{{ trans('cruds.client.fields.gender') }}</label>
                    <select class="form-control {{ $errors->has('gender') ? 'is-invalid' : '' }}" name="gender" id="gender">
                        <option value disabled {{ old('gender', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                        @foreach(App\Models\Client::GENDER_SELECT as $key => $label)
                            <option value="{{ $key }}" {{ old('gender', $client->gender) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @if($errors->has('gender'))
                        <div class="invalid-feedback">
                            {{ $errors->first('gender') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.gender_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="date_of_birth">{{ trans('cruds.client.fields.date_of_birth') }}</label>
                    <input class="form-control {{ $errors->has('date_of_birth') ? 'is-invalid' : '' }}" type="date" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth', $client->date_of_birth ? $client->date_of_birth->format('Y-m-d') : '') }}">
                    @if($errors->has('date_of_birth'))
                        <div class="invalid-feedback">
                            {{ $errors->first('date_of_birth') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.date_of_birth_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="national_id">{{ trans('cruds.client.fields.national_id') }}</label>
                    <input class="form-control {{ $errors->has('national_id') ? 'is-invalid' : '' }}" type="text" name="national_id" id="national_id" value="{{ old('national_id', $client->national_id) }}">
                    @if($errors->has('national_id'))
                        <div class="invalid-feedback">
                            {{ $errors->first('national_id') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.national_id_helper') }}</span>
                </div>
            </div>

            <div id="company-fields" style="display: none;">
                <div class="form-group">
                    <label for="company_name" id="company_name_label">{{ trans('cruds.client.fields.company_name') }}</label>
                    <input class="form-control {{ $errors->has('company_name') ? 'is-invalid' : '' }}" type="text" name="company_name" id="company_name" value="{{ old('company_name', $client->company_name) }}">
                    @if($errors->has('company_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('company_name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.company_name_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="registration_number">{{ trans('cruds.client.fields.registration_number') }}</label>
                    <input class="form-control {{ $errors->has('registration_number') ? 'is-invalid' : '' }}" type="text" name="registration_number" id="registration_number" value="{{ old('registration_number', $client->registration_number) }}">
                    @if($errors->has('registration_number'))
                        <div class="invalid-feedback">
                            {{ $errors->first('registration_number') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.registration_number_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="contact_person_name">{{ trans('cruds.client.fields.contact_person_name') }}</label>
                    <input class="form-control {{ $errors->has('contact_person_name') ? 'is-invalid' : '' }}" type="text" name="contact_person_name" id="contact_person_name" value="{{ old('contact_person_name', $client->contact_person_name) }}">
                    @if($errors->has('contact_person_name'))
                        <div class="invalid-feedback">
                            {{ $errors->first('contact_person_name') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.contact_person_name_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="contact_person_phone">{{ trans('cruds.client.fields.contact_person_phone') }}</label>
                    <input class="form-control {{ $errors->has('contact_person_phone') ? 'is-invalid' : '' }}" type="text" name="contact_person_phone" id="contact_person_phone" value="{{ old('contact_person_phone', $client->contact_person_phone) }}">
                    @if($errors->has('contact_person_phone'))
                        <div class="invalid-feedback">
                            {{ $errors->first('contact_person_phone') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.contact_person_phone_helper') }}</span>
                </div>
                <div class="form-group">
                    <label for="contact_person_email">{{ trans('cruds.client.fields.contact_person_email') }}</label>
                    <input class="form-control {{ $errors->has('contact_person_email') ? 'is-invalid' : '' }}" type="email" name="contact_person_email" id="contact_person_email" value="{{ old('contact_person_email', $client->contact_person_email) }}">
                    @if($errors->has('contact_person_email'))
                        <div class="invalid-feedback">
                            {{ $errors->first('contact_person_email') }}
                        </div>
                    @endif
                    <span class="help-block">{{ trans('cruds.client.fields.contact_person_email_helper') }}</span>
                </div>
            </div>

            <hr>
            <h5>{{ trans('cruds.client.fields.contact_info') }}</h5>

            <div class="form-group">
                <label for="phone">{{ trans('cruds.client.fields.phone') }}</label>
                <input class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" type="text" name="phone" id="phone" value="{{ old('phone', $client->phone) }}">
                @if($errors->has('phone'))
                    <div class="invalid-feedback">
                        {{ $errors->first('phone') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.phone_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="email">{{ trans('cruds.client.fields.email') }}</label>
                <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email" name="email" id="email" value="{{ old('email', $client->email) }}">
                @if($errors->has('email'))
                    <div class="invalid-feedback">
                        {{ $errors->first('email') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.email_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="address">{{ trans('cruds.client.fields.address') }}</label>
                <textarea class="form-control {{ $errors->has('address') ? 'is-invalid' : '' }}" name="address" id="address" rows="3">{{ old('address', $client->address) }}</textarea>
                @if($errors->has('address'))
                    <div class="invalid-feedback">
                        {{ $errors->first('address') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.address_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="district">{{ trans('cruds.client.fields.district') }}</label>
                <input class="form-control {{ $errors->has('district') ? 'is-invalid' : '' }}" type="text" name="district" id="district" value="{{ old('district', $client->district) }}">
                @if($errors->has('district'))
                    <div class="invalid-feedback">
                        {{ $errors->first('district') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.district_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="city">{{ trans('cruds.client.fields.city') }}</label>
                <input class="form-control {{ $errors->has('city') ? 'is-invalid' : '' }}" type="text" name="city" id="city" value="{{ old('city', $client->city) }}">
                @if($errors->has('city'))
                    <div class="invalid-feedback">
                        {{ $errors->first('city') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.city_helper') }}</span>
            </div>

            <div class="form-group">
                <label for="broker_id">{{ trans('cruds.client.fields.broker') }}</label>
                <select class="form-control select2 {{ $errors->has('broker_id') ? 'is-invalid' : '' }}" name="broker_id" id="broker_id">
                    <option value disabled {{ old('broker_id', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach($brokers as $broker)
                        <option value="{{ $broker->id }}" {{ old('broker_id', $client->broker_id) == $broker->id ? 'selected' : '' }}>{{ $broker->name }}</option>
                    @endforeach
                </select>
                @if($errors->has('broker_id'))
                    <div class="invalid-feedback">
                        {{ $errors->first('broker_id') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.broker_helper') }}</span>
            </div>

            <div class="form-group">
                <label class="required" for="status">{{ trans('cruds.client.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status" required>
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Client::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $client->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.status_helper') }}</span>
            </div>

            <div class="form-group">
                <label for="notes">{{ trans('cruds.client.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes" rows="3">{{ old('notes', $client->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.client.fields.notes_helper') }}</span>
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
<script>
    function toggleClientFields() {
        var clientType = $('#client_type').val();
        var $individualFields = $('#individual-fields');
        var $companyFields = $('#company-fields');

        if (clientType === 'individual') {
            $individualFields.show();
            $companyFields.hide();
            $('#first_name_label').addClass('required');
            $('#first_name').prop('required', true);
            $('#last_name_label').addClass('required');
            $('#last_name').prop('required', true);
            $('#company_name').prop('required', false);
        } else if (clientType === 'company') {
            $individualFields.hide();
            $companyFields.show();
            $('#first_name_label').removeClass('required');
            $('#first_name').prop('required', false);
            $('#last_name_label').removeClass('required');
            $('#last_name').prop('required', false);
            $('#company_name_label').addClass('required');
            $('#company_name').prop('required', true);
        } else {
            $individualFields.hide();
            $companyFields.hide();
        }
    }

    $(document).ready(function() {
        toggleClientFields();
        $('#client_type').on('change', function() {
            toggleClientFields();
        });
    });
</script>
@endsection
