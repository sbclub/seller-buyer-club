@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')
    <x-admin.page-header title="My Profile" description="Your own details and password." />
    @include('account._profile-forms')
@endsection
