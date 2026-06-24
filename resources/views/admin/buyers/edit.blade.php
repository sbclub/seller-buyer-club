@extends('admin.layouts.app')

@section('title', 'Edit Buyer')

@section('content')
    <x-admin.page-header :title="'Edit ' . $buyer->company_name" description="Update buyer profile, addresses, and contacts." />

    <form method="POST" action="{{ route('admin.buyers.update', $buyer) }}">
        @csrf @method('PUT')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.buyers._form', ['buyer' => $buyer])
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.buyers.show', $buyer) }}">Cancel</a>
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </form>
@endsection
