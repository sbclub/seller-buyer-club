@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-header title="Overview" description="Live counts. Each number opens the list it was counted from." />

    <div class="row g-3 mb-4">
        @foreach($tiles as $tile)
            <div class="col-6 col-lg-4 col-xxl-3">
                <a href="{{ $tile['url'] }}" class="text-decoration-none d-block h-100">
                    <x-admin.stat-card :title="$tile['title']" :value="number_format($tile['count'])" :icon="$tile['icon']" :color="$tile['color']" />
                </a>
            </div>
        @endforeach
    </div>

    @if($queues !== [])
        <h2 class="h5 mb-3">Approval queue</h2>
        <div class="row g-4">
            @foreach($queues as $queue)
                <div class="col-xl-6">
                    @include('admin.partials.result-list', [...$queue, 'empty' => 'Nothing is waiting for a decision.'])
                </div>
            @endforeach
        </div>
    @endif
@endsection
