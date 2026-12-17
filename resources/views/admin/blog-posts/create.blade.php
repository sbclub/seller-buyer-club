@extends('admin.layouts.app')

@section('title', 'Add Blog Post')

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add post</li>
    </x-admin.breadcrumb>

    <x-admin.page-header title="Add Blog Post" description="Write an article for the public blog. Save as draft until it's ready." />

    <form method="POST" action="{{ route('admin.blog-posts.store') }}" enctype="multipart/form-data" data-blog-post-form>
        @csrf
        @include('admin.blog-posts._form')
    </form>
@endsection
