@extends('auth.layout')
@section('title','Reset Password')
@section('content')
<form method="POST" action="{{ route('password.store') }}">@csrf<input type="hidden" name="token" value="{{ $request->route('token') }}"><div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email',$request->email) }}" required></div><div class="mb-3"><label class="form-label" for="password">New password</label><input class="form-control" id="password" name="password" type="password" required></div><div class="mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required></div>@if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif<button class="btn btn-primary w-100">Reset password</button></form>
@endsection
