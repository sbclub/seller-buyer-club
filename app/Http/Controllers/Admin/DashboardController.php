<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminOverviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AdminOverviewService $overview): View
    {
        return view('admin.dashboard.index', [
            'tiles' => $overview->tiles($request->user()),
            'queues' => $overview->approvalQueues($request->user()),
        ]);
    }
}
