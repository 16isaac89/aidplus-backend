@extends('layouts.app')
@section('content')
<div class="aidplus-login-card">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="aidplus-brand-mark">A+</div>
        <div>
            <p class="aidplus-eyebrow mb-1 text-muted">Healthcare Claims OS</p>
            <h1 class="h3 mb-0">Aidplus</h1>
        </div>
    </div>
    <p class="text-muted mb-4">Secure sign-in for internal teams, providers, brokers, and clients.</p>

    @if(session('message'))
        <div class="alert alert-info">{{ session('message') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="row g-3">
        @csrf
        <div class="col-12">
            <label class="form-label" for="email">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-user"></i></span>
                <input id="email" name="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" required autocomplete="email" autofocus value="{{ old('email') }}" placeholder="name@example.com">
                @if($errors->has('email'))<div class="invalid-feedback">{{ $errors->first('email') }}</div>@endif
            </div>
        </div>
        <div class="col-12">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa fa-lock"></i></span>
                <input id="password" name="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" required placeholder="Your password">
                @if($errors->has('password'))<div class="invalid-feedback">{{ $errors->first('password') }}</div>@endif
            </div>
        </div>
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input class="form-check-input" name="remember" type="checkbox" id="remember" />
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            @if(Route::has('password.request'))
                <a class="small text-decoration-none" href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100 py-2">Sign in to Aidplus</button>
        </div>
    </form>
</div>
@endsection
