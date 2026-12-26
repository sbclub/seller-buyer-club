<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminOverviewService;
use App\Support\AdminArea;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request, AdminOverviewService $overview): View
    {
        abort_unless(AdminArea::homeFor($request->user()) !== null, 403);

        $term = trim((string) ($request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? ''));

        return view('admin.search', [
            'term' => $term,
            'results' => $term === '' ? [] : $overview->search($request->user(), $term),
        ]);
    }
}
