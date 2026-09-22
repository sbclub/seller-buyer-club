<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ReturnRequestStoreRequest;
use App\Services\Marketplace\ReturnRequestService;
use Illuminate\Http\RedirectResponse;

class ReturnRequestController extends Controller
{
    public function __construct(
        private readonly ReturnRequestService $returnRequestService,
    ) {}

    public function store(ReturnRequestStoreRequest $request): RedirectResponse
    {
        $this->returnRequestService->create($request->validated());

        return redirect()
            ->route('pages.return-exchange')
            ->with('status', 'Your return / exchange request has been submitted. Our team will review it shortly.')
            ->with('open_return_form', false);
    }
}
