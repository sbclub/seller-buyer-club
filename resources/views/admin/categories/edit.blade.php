@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')
    <x-admin.page-header title="Edit Category" :description="'Update details for ' . $category->name" />

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.categories.update', $category) }}">
        @csrf @method('PUT')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.categories._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.categories.show', $category) }}">Cancel</a>
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </form>
@endsection
