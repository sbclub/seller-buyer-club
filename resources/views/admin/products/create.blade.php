@extends('admin.layouts.app')

@section('title', 'Add Product')

@section('content')
    <x-admin.page-header title="Add Product" description="Create a marketplace listing with media, attributes, and pricing tiers." />

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.products._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.products.index') }}">Cancel</a>
                <button class="btn btn-primary">Create Product</button>
            </div>
        </div>
    </form>
@endsection
