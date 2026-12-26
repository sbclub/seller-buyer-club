@extends('admin.layouts.app')

@section('title', 'Home Page')

@section('content')
    <x-admin.breadcrumb>
        <li class="breadcrumb-item active" aria-current="page">Home Page</li>
    </x-admin.breadcrumb>

    <x-admin.page-header title="Home Page" description="Change the text and pictures of each section, or hide a section. They are listed in the order visitors see them.">
        <x-slot:actions>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light border"><i class="bi bi-box-arrow-up-right me-1"></i> View home page</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Section</th>
                        <th>Content</th>
                        <th>Visibility</th>
                        <th>Last change</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sections as $key => $section)
                        @php($row = $saved->get($key))
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-{{ $section['icon'] }} fs-5 text-secondary" aria-hidden="true"></i>
                                    <div>
                                        <a href="{{ route('admin.home-page.edit', $key) }}" class="fw-semibold text-dark text-decoration-none">{{ $section['label'] }}</a>
                                        <div class="small text-muted">{{ $section['description'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge {{ $row?->isEdited() ? 'text-bg-primary' : 'text-bg-light border' }}">{{ $row?->isEdited() ? 'Edited' : 'Original' }}</span></td>
                            <td>
                                @if($row && ! $row->is_visible)
                                    <span class="badge text-bg-secondary"><i class="bi bi-eye-slash me-1"></i>Hidden</span>
                                @else
                                    <span class="badge text-bg-success"><i class="bi bi-eye me-1"></i>Visible</span>
                                @endif
                            </td>
                            <td class="small text-muted text-nowrap">{{ $row?->updated_at->diffForHumans() ?? '—' }}</td>
                            <td class="text-end"><a href="{{ route('admin.home-page.edit', $key) }}" class="btn btn-sm btn-light border" aria-label="Edit {{ $section['label'] }}"><i class="bi bi-pencil me-1"></i>Edit</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
