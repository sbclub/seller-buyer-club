<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManufacturerImportBatch;
use App\Services\Admin\ManufacturerImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManufacturerImportController extends Controller
{
    public function __construct(private readonly ManufacturerImportService $service) {}

    public function index(): View
    {
        return view('admin.manufacturer-imports.index', [
            'batches' => ManufacturerImportBatch::query()->with('creator')->latest()->paginate(15),
            'fields' => ManufacturerImportService::FIELDS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => ['required', 'file', 'extensions:csv,xlsx', 'max:'.config('sbc.imports.max_kb')],
        ], [
            'file.extensions' => 'Upload a CSV or Excel (.xlsx) file.',
            'file.max' => 'The file must not be larger than '.(config('sbc.imports.max_kb') / 1024).' MB.',
        ]);

        $batch = $this->service->preview($validated['file'], $request->user()->id);

        return redirect()
            ->route('admin.manufacturer-imports.show', $batch)
            ->with('status', 'Preview ready. No supplier has been saved yet.');
    }

    public function show(ManufacturerImportBatch $batch): View
    {
        return view('admin.manufacturer-imports.show', [
            'batch' => $batch->load('creator'),
            'rows' => $batch->status === ManufacturerImportBatch::PREVIEW ? $this->service->analyse($batch) : [],
            'fields' => ManufacturerImportService::FIELDS,
        ]);
    }

    public function update(Request $request, ManufacturerImportBatch $batch): RedirectResponse
    {
        $validated = $request->validate(['columns' => ['required', 'array'], 'columns.*' => ['nullable', 'string']]);
        $this->service->remap($batch, $validated['columns']);

        return redirect()->route('admin.manufacturer-imports.show', $batch)->with('status', 'Column mapping updated.');
    }

    public function import(Request $request, ManufacturerImportBatch $batch): RedirectResponse
    {
        $batch = $this->service->import($batch, $request->boolean('solo_is_sole_proprietorship'));

        return redirect()
            ->route('admin.manufacturer-imports.show', $batch)
            ->with('status', "{$batch->created_count} private drafts created, {$batch->skipped_count} rows skipped.");
    }

    public function rollBack(ManufacturerImportBatch $batch): RedirectResponse
    {
        $result = $this->service->rollBack($batch);

        return redirect()
            ->route('admin.manufacturer-imports.show', $batch)
            ->with('status', "{$result['removed']} drafts removed, {$result['kept']} kept.");
    }
}
