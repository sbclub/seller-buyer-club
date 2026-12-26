@extends('admin.layouts.app')

@section('title', 'Search')

@section('content')
    @if($term === '')
        <x-admin.page-header title="Search" description="Type a company, product, person, email, phone or reference number in the box above." />
    @else
        <x-admin.page-header :title="'Results for “'.$term.'”'" description="Only sections your role may open are searched." />

        @if($results === [])
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <p class="fw-semibold mb-1">Nothing matches “{{ $term }}”.</p>
                    <p class="text-muted mb-0">Check the spelling, or try part of the name or the full reference number.</p>
                </div>
            </div>
        @else
            <div class="row g-4">
                @foreach($results as $group)
                    <div class="col-xl-6">@include('admin.partials.result-list', $group)</div>
                @endforeach
            </div>
        @endif
    @endif
@endsection
