@extends('admin.layouts.app')

@section('title', 'Edit Attribute')

@section('content')
    <x-admin.page-header title="Edit Category Attribute" :description="'Update ' . $categoryAttribute->name" />

    <form method="POST" action="{{ route('admin.category-attributes.update', $categoryAttribute) }}">
        @csrf @method('PUT')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.category-attributes._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.category-attributes.show', $categoryAttribute) }}">Cancel</a>
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </form>
@endsection
