@extends('admin.layouts.app')

@section('title', $categoryAttribute->name)

@section('content')
    <x-admin.page-header :title="$categoryAttribute->name" description="Category attribute details and mapped values.">
        <x-slot:actions>
            @can('update', $categoryAttribute)
                <a class="btn btn-primary" href="{{ route('admin.category-attributes.edit', $categoryAttribute) }}">Edit</a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Category</div>
                    <div class="fw-semibold">
                        <a href="{{ route('admin.categories.show', $categoryAttribute->category) }}">{{ $categoryAttribute->category->name }}</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Input Type</div>
                    <div class="fw-semibold">{{ $categoryAttribute->input_type->label() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Options</div>
                    <div class="fw-semibold">{{ $categoryAttribute->options->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Status</div>
                    <div class="fw-semibold">{{ $categoryAttribute->is_active ? 'Active' : 'Inactive' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <x-admin.form-card title="Attribute Configuration">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Slug</dt>
                    <dd class="col-sm-9"><code>{{ $categoryAttribute->slug }}</code></dd>
                    <dt class="col-sm-3">Sort Order</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->sort_order }}</dd>
                    <dt class="col-sm-3">Unit</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->unit ?: 'None' }}</dd>
                    <dt class="col-sm-3">Used by subcategories</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->applies_to_children ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-3">Required</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->is_required ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-3">Filterable</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->is_filterable ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-3">Variant</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->is_variant ? 'Yes' : 'No' }}</dd>
                    <dt class="col-sm-3">Created</dt>
                    <dd class="col-sm-9">{{ $categoryAttribute->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </x-admin.form-card>

            <x-admin.form-card title="Attribute Values">
                @if($categoryAttribute->requiresOptions())
                    @if($categoryAttribute->options->isEmpty())
                        <p class="text-muted mb-0">No values defined.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Label</th>
                                        <th>Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($categoryAttribute->options as $option)
                                        <tr>
                                            <td>{{ $option->sort_order + 1 }}</td>
                                            <td>{{ $option->label }}</td>
                                            <td><code>{{ $option->value }}</code></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @else
                    <p class="text-muted mb-0">This input type stores free-form values and does not use predefined options.</p>
                @endif
            </x-admin.form-card>
        </div>

        <div class="col-lg-4">
            <x-admin.form-card title="Activity Log">
                @if($activities->isEmpty())
                    <p class="text-muted mb-0">No activity recorded yet.</p>
                @else
                    <ul class="list-group list-group-flush">
                        @foreach($activities as $activity)
                            <li class="list-group-item px-0">
                                <div class="small fw-semibold">{{ $activity->description }}</div>
                                <div class="small text-muted">{{ $activity->created_at->diffForHumans() }} · {{ $activity->causer?->name ?? 'System' }}</div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.form-card>
        </div>
    </div>
@endsection
