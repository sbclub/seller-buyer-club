@extends('admin.layouts.app')

@section('title', 'Import Manufacturers')

@section('content')
    <x-admin.page-header title="Import from Spreadsheet" description="Suppliers are saved as private drafts. Nothing becomes public and no invitation is sent." />

    <div class="row g-4">
        <div class="col-lg-5">
            <x-admin.form-card title="1. Upload a file" description="You will see a preview before anything is saved.">
                <form method="POST" action="{{ route('admin.manufacturer-imports.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="file">CSV or Excel file</label>
                        <input class="form-control @error('file') is-invalid @enderror" type="file" id="file" name="file" accept=".csv,.xlsx" required>
                        @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Up to {{ number_format(config('sbc.imports.max_rows')) }} rows and {{ \App\Support\UploadLimits::label(\App\Support\UploadLimits::perFileKb(config('sbc.imports.max_kb'))) }}. In a workbook, the sheet named “Manufacturers” is used, or the first sheet.</div>
                    </div>
                    <button class="btn btn-primary">Show preview</button>
                </form>
            </x-admin.form-card>
            <x-admin.form-card title="What is recognised">
                <p class="small mb-2">The first row holds the headings. These fields are matched automatically and can be changed in the preview:</p>
                <p class="small text-muted mb-3">{{ collect($fields)->map(fn ($field) => $field[0])->join(', ') }}.</p>
                <p class="small mb-0">Columns with GST, PAN, Aadhaar, bank details, documents or passwords are never read or stored. Add those on the supplier’s own record.</p>
            </x-admin.form-card>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h2 class="h6 mb-0">Earlier uploads</h2></div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light"><tr><th>File</th><th>Uploaded</th><th>Result</th><th></th></tr></thead>
                        <tbody>
                            @forelse($batches as $batch)
                                <tr>
                                    <td class="text-break">{{ $batch->file_name }}<div class="small text-muted">{{ $batch->statusLabel() }}</div></td>
                                    <td class="small">{{ $batch->created_at->timezone(config('app.display_timezone'))->format('d M Y, H:i') }}<div class="text-muted">{{ $batch->creator?->name ?? '—' }}</div></td>
                                    <td class="small">@if($batch->imported_at){{ $batch->created_count }} created, {{ $batch->skipped_count }} skipped @else — @endif</td>
                                    <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.manufacturer-imports.show', $batch) }}">Open</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-5">No files uploaded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <x-pagination.footer :paginator="$batches" class="card-footer bg-white border-top px-3 py-3" />
            </div>
        </div>
    </div>
@endsection
