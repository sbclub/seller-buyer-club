<?php

namespace App\Services\Admin;

use App\Enums\ContactMessageStatus;
use App\Enums\InquiryStatus;
use App\Enums\ProductStatus;
use App\Enums\ReturnRequestStatus;
use App\Enums\SampleRequestStatus;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Dashboard numbers and the header search. Both ask the same list services, with the same
 * filters, as the pages they link to, so a tile can never disagree with its list.
 */
class AdminOverviewService
{
    public function __construct(
        private readonly ManufacturerService $manufacturers,
        private readonly ProductService $products,
        private readonly BuyerService $buyers,
        private readonly InquiryService $inquiries,
        private readonly SampleRequestService $samples,
        private readonly ReturnRequestAdminService $returns,
        private readonly ContactMessageAdminService $messages,
    ) {}

    /**
     * @return list<array{title: string, icon: string, color: string, count: int, url: string}>
     */
    public function tiles(User $user): array
    {
        return $this->build($user, [
            ['manufacturers', 'Suppliers', 'building', 'primary', []],
            ['manufacturers', 'Suppliers awaiting review', 'hourglass-split', 'warning', ['queue' => 'review']],
            ['products', 'Products', 'box-seam', 'info', []],
            ['products', 'Products awaiting approval', 'clipboard-check', 'warning', ['status' => ProductStatus::PendingApproval->value]],
            ['buyers', 'Buyers', 'person-badge', 'success', []],
            ['inquiries', 'Open inquiries', 'chat-square-text', 'primary', ['status' => InquiryStatus::Open->value]],
            ['sample-requests', 'New sample requests', 'box', 'info', ['status' => SampleRequestStatus::Requested->value]],
            ['return-requests', 'Open return requests', 'arrow-repeat', 'danger', ['status' => ReturnRequestStatus::Open->value]],
            ['contact-messages', 'Open contact messages', 'envelope-open', 'secondary', ['status' => ContactMessageStatus::Open->value]],
        ]);
    }

    /**
     * What is waiting for a decision, each with the first few rows and the full queue behind "View all".
     *
     * @return list<array{title: string, url: string, total: int, rows: list<array{title: string, detail: string, status: string, url: string}>}>
     */
    public function approvalQueues(User $user, int $limit = 5): array
    {
        $queues = [
            ['manufacturers', 'Suppliers awaiting review', ['queue' => 'review', 'sort_dir' => 'asc']],
            ['products', 'Products awaiting approval', ['status' => ProductStatus::PendingApproval->value, 'sort_dir' => 'asc']],
        ];

        return collect($queues)
            ->filter(fn (array $queue) => $user->can($this->permission($queue[0])))
            ->map(function (array $queue) use ($limit) {
                [$section, $title, $filters] = $queue;
                $page = $this->query($section, $filters, $limit);

                return [
                    'title' => $title,
                    'url' => route("admin.{$section}.index", $filters),
                    'total' => $page->total(),
                    'rows' => $this->rows($section, $page),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return list<array{title: string, total: int, url: string, rows: list<array{title: string, detail: string, status: string, url: string}>}>
     */
    public function search(User $user, string $term): array
    {
        $sections = [
            'manufacturers' => 'Suppliers',
            'products' => 'Products',
            'buyers' => 'Buyers',
            'inquiries' => 'Inquiries',
            'sample-requests' => 'Sample requests',
            'return-requests' => 'Return requests',
            'contact-messages' => 'Contact messages',
        ];

        $results = [];

        foreach ($sections as $section => $title) {
            if (! $user->can($this->permission($section))) {
                continue;
            }

            $page = $this->query($section, ['search' => $term], 5);

            if ($page->total() > 0) {
                $results[] = [
                    'title' => $title,
                    'total' => $page->total(),
                    'url' => route("admin.{$section}.index", ['search' => $term]),
                    'rows' => $this->rows($section, $page),
                ];
            }
        }

        return $results;
    }

    private function build(User $user, array $tiles): array
    {
        return collect($tiles)
            ->filter(fn (array $tile) => $user->can($this->permission($tile[0])))
            ->map(fn (array $tile) => [
                'title' => $tile[1],
                'icon' => $tile[2],
                'color' => $tile[3],
                'count' => $this->query($tile[0], $tile[4], 1)->total(),
                'url' => route("admin.{$tile[0]}.index", $tile[4]),
            ])
            ->values()
            ->all();
    }

    private function query(string $section, array $filters, int $perPage): LengthAwarePaginator
    {
        $service = match ($section) {
            'manufacturers' => $this->manufacturers,
            'products' => $this->products,
            'buyers' => $this->buyers,
            'inquiries' => $this->inquiries,
            'sample-requests' => $this->samples,
            'return-requests' => $this->returns,
            'contact-messages' => $this->messages,
        };

        return $service->paginate($filters, $perPage);
    }

    private function permission(string $section): string
    {
        return match ($section) {
            'manufacturers' => 'manufacturer.view',
            'products' => 'product.view',
            'buyers' => 'buyer.view',
            'inquiries' => 'inquiry.view',
            'sample-requests' => 'sample_request.view',
            'return-requests' => 'return_request.view',
            'contact-messages' => 'contact_message.view',
        };
    }

    private function rows(string $section, LengthAwarePaginator $page): array
    {
        return collect($page->items())->map(fn ($record) => [
            'title' => match ($section) {
                'manufacturers', 'buyers' => $record->company_name,
                'products' => $record->name,
                'inquiries' => $record->inquiry_number,
                'sample-requests' => $record->request_number,
                default => $record->reference_number,
            },
            'detail' => match ($section) {
                'manufacturers' => $record->contact_person_name ?: 'No contact yet',
                'products' => $record->manufacturer?->company_name ?? 'No supplier yet',
                'buyers' => (string) $record->user?->email,
                'inquiries', 'sample-requests' => $record->productLabel().' · '.$record->contactLabel(),
                'return-requests' => $record->order_id.' · '.$record->name,
                'contact-messages' => $record->subject.' · '.$record->name,
            },
            'status' => $section === 'manufacturers' ? $record->approval_status->label() : $record->status->label(),
            'url' => route("admin.{$section}.show", $record),
        ])->all();
    }
}
