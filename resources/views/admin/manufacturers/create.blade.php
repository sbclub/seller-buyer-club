@extends('admin.layouts.app')

@section('title', 'Add Manufacturer')

@section('content')
    <x-admin.page-header title="Register Manufacturer" description="Save what you have as a private draft, or complete the profile and create the supplier with a login." />

    <form method="POST" action="{{ route('admin.manufacturers.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @include('admin.manufacturers._form', ['manufacturer' => $manufacturer])
            </div>
            <div class="card-footer bg-white text-end">
                <a class="btn btn-light border" href="{{ route('admin.manufacturers.index') }}">Cancel</a>
                <button class="btn btn-outline-primary" name="save_as_draft" value="1" data-save-draft>Save as private draft</button>
                <button class="btn btn-primary">Create Manufacturer</button>
            </div>
        </div>
    </form>
@endsection
