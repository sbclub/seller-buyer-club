@extends('admin.layouts.app')

@section('title', 'Add Blog Category')

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add Blog Category</li>
    </x-admin.breadcrumb>

    <x-admin.page-header title="Add Blog Category" description="Categories group related articles and get their own page on the blog." />

    <form method="POST" action="{{ route('admin.blog-categories.store') }}">
        @csrf

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                @include('admin.blog-categories._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.blog-categories.index') }}">Cancel</a>
                <button class="btn btn-primary">Create Category</button>
            </div>
        </div>
    </form>
@endsection
