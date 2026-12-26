@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')
    <x-admin.page-header title="Edit Product" :description="'Update ' . $product->name" />

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.post-update', $product) }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.products._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.products.show', $product) }}">Cancel</a>
                @if(in_array($product->status, [\App\Enums\ProductStatus::Draft, \App\Enums\ProductStatus::Rejected], true))
                    <button class="btn btn-outline-primary" name="status" value="draft">Save private draft</button>
                    <button class="btn btn-primary" name="status" value="pending_approval">Send for approval</button>
                @else
                    <button class="btn btn-primary">Save Changes</button>
                @endif
            </div>
        </div>
    </form>
@endsection
