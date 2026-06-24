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
                <button class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </form>
@endsection
