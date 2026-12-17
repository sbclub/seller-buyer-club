@extends('admin.layouts.app')

@section('title', 'Edit: '.$post->title)

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item"><a href="{{ route('admin.blog-posts.index') }}">Blog</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($post->title, 60) }}</li>
    </x-admin.breadcrumb>

    @php($badge = $post->statusBadge())
    <x-admin.page-header title="Edit Blog Post" :description="'Last updated '.$post->updated_at->diffForHumans().' · '.$post->views_count.' views'">
        <x-slot:actions>
            <span class="badge text-bg-{{ $badge['color'] }} align-self-center fs-6 fw-medium">{{ $badge['label'] }}</span>
            <a href="{{ route('admin.blog-posts.show', $post) }}" class="btn btn-light border"><i class="bi bi-eye me-1"></i> Details</a>
            @can('delete', $post)
                <form method="POST" action="{{ route('admin.blog-posts.destroy', $post) }}" onsubmit="return confirm('Delete this post? It will be removed from the website.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger"><i class="bi bi-trash me-1"></i> Delete</button>
                </form>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('admin.blog-posts.update', $post) }}" enctype="multipart/form-data" data-blog-post-form>
        @csrf
        @method('PUT')
        @include('admin.blog-posts._form')
    </form>
@endsection
