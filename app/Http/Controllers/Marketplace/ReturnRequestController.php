<?php

namespace App\Http\Controllers\Marketplace;

use App\Http\Controllers\Controller;
use App\Http\Requests\Marketplace\ReturnRequestStoreRequest;
use App\Services\Marketplace\CustomerSubmissionService;
use App\Services\Marketplace\ReturnRequestService;
use Illuminate\Http\RedirectResponse;

class ReturnRequestController extends Controller
{
    public function __construct(
        private readonly ReturnRequestService $returnRequestService,
        private readonly CustomerSubmissionService $submissions,
    ) {}

    public function store(ReturnRequestStoreRequest $request): RedirectResponse
    {
        $return = $this->returnRequestService->create($request->validated());
        $files = $return->attachments()->count();

        return redirect()
            ->route('pages.return-exchange')
            ->with('submission', [
                ...$this->submissions->receipt($return, 'return request', $return->reference_number, $return->email),
                'note' => $files === 0
                    ? 'No evidence was attached. Send photos of the problem to '.config('sbc.support.teams.returns.email').' and quote the reference.'
                    : $files.' '.str('evidence file')->plural($files).' received.',
            ]);
    }
}
