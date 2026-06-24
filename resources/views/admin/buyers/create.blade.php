@extends('admin.layouts.app')

@section('title', 'Add Buyer')

@section('content')
    <x-admin.page-header title="Add Buyer" description="Create a buyer profile with addresses and contacts." />

    <form method="POST" action="{{ route('admin.buyers.store') }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.buyers._form', ['buyer' => $buyer])
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.buyers.index') }}">Cancel</a>
                <button class="btn btn-primary">Create Buyer</button>
            </div>
        </div>
    </form>
@endsection
