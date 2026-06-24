@extends('admin.layouts.app')

@section('title', 'Add Attribute')

@section('content')
    <x-admin.page-header title="Add Category Attribute" description="Assign a dynamic field to a category with optional selectable values." />

    <form method="POST" action="{{ route('admin.category-attributes.store') }}">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.category-attributes._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.category-attributes.index', request()->only('category_id')) }}">Cancel</a>
                <button class="btn btn-primary">Create Attribute</button>
            </div>
        </div>
    </form>
@endsection
