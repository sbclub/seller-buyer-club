@extends('admin.layouts.app')

@section('title', 'Add Product')

@section('content')
    <x-admin.page-header title="Add Product" description="Save a private draft with what is confirmed so far, or send a complete product for approval." />

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.products._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.products.index') }}">Cancel</a>
                <button class="btn btn-outline-primary" name="status" value="draft">Save private draft</button>
                <button class="btn btn-primary" name="status" value="pending_approval">Send for approval</button>
            </div>
        </div>
    </form>
@endsection
