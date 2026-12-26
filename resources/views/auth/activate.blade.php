@extends('auth.layout')

@section('title', 'Set Up Your Account')

@section('content')
<form method="POST" action="{{ route('account.activate.store') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <p class="text-muted">Choose a password to confirm your email address and start using your account.</p>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input class="form-control" id="email" name="email" type="email" autocomplete="username" value="{{ old('email', $email) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">New password</label>
        <input class="form-control" id="password" name="password" type="password" autocomplete="new-password" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password_confirmation">Confirm password</label>
        <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
    </div>
    <button class="btn btn-primary w-100">Set up my account</button>
</form>
@endsection
