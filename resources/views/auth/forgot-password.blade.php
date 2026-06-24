@extends('auth.layout')
@section('title','Forgot Password')
@section('content')
<p class="text-muted">Enter your email and we will send you a password reset link.</p><form method="POST" action="{{ route('password.email') }}">@csrf<div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div><button class="btn btn-primary w-100">Email reset link</button></form>
@endsection
