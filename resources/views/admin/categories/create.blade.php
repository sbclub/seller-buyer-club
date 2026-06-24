@extends('admin.layouts.app')

@section('title', 'Add Category')

@section('content')
    <x-admin.page-header title="Add Category" description="Create a category in the product catalog hierarchy." />

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.store') }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.categories._form', ['category' => $category])
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.categories.index') }}">Cancel</a>
                <button class="btn btn-primary">Create Category</button>
            </div>
        </div>
    </form>
@endsection
