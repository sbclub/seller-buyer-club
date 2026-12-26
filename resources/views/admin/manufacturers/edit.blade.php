@extends('admin.layouts.app')

@section('title', 'Edit Manufacturer')

@section('content')
    <x-admin.page-header title="Edit Manufacturer" :description="'Update profile for ' . $manufacturer->company_name" />

    <form method="POST" action="{{ route('admin.manufacturers.update', $manufacturer) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.manufacturers._form')
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.manufacturers.show', $manufacturer) }}">Cancel</a>
                @if($manufacturer->isDraft())
                    <button class="btn btn-outline-primary" name="save_as_draft" value="1" data-save-draft>Save as private draft</button>
                    <button class="btn btn-primary">Send for review</button>
                @else
                    <button class="btn btn-primary">Save Changes</button>
                @endif
            </div>
        </div>
    </form>
@endsection
