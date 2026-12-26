<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\ProductInquiry;
use App\Models\ReturnRequest;
use App\Models\SampleRequest;
use App\Models\User;
use App\Notifications\StaffSubmissionAlert;
use App\Notifications\SubmissionReceived;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

/** QA-03, QA-10, QA-11, QA-12, QA-13, QA-20, QA-21, QA-28. */
class CustomerCaseTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Notification::fake();
    }

    public function test_guest_quote_keeps_the_search_and_returns_one_reference(): void
    {
        $cricket = Category::where('slug', 'cricket')->firstOrFail();
        $this->get(route('quote.create', ['search' => 'kashmir bats', 'category_id' => $cricket->id]))->assertOk()->assertSee('kashmir bats')->assertSee('No account is needed');

        $data = [
            'submission_token' => (string) Str::uuid(), 'search_context' => 'kashmir bats', 'category_id' => $cricket->id, 'company_name' => 'Bat Shop',
            'contact_name' => 'Ravi', 'contact_email' => 'ravi@shop.test', 'contact_phone' => '+91 98765 43210', 'message' => 'Need 200 bats', 'quantity' => 200,
        ];
        $this->post(route('quote.store'), $data)->assertRedirect(route('quote.create'))->assertSessionHas('submission');
        $this->post(route('quote.store'), $data);

        $inquiry = ProductInquiry::query()->sole();
        $this->assertSame(['kashmir bats', $cricket->id, 'Bat Shop', '+919876543210', null], [$inquiry->search_context, $inquiry->category_id, $inquiry->company_name, $inquiry->contact_phone, $inquiry->product_id]);
        $this->get(route('quote.create'))->assertSee($inquiry->inquiry_number);

        $this->actingAs($this->admin());
        $this->get(route('admin.inquiries.index'))->assertOk()->assertSee($inquiry->inquiry_number);
        $this->get(route('admin.inquiries.show', $inquiry))->assertOk()->assertSee('Bat Shop')->assertSee('kashmir bats');
    }

    public function test_quote_for_a_product_survives_the_product_being_unpublished(): void
    {
        $product = $this->product();
        $this->get(route('quote.create', ['product' => $product->slug]))->assertOk()->assertSee($product->name);
        $product->update(['status' => 'draft']);

        $this->post(route('quote.store'), ['product' => $product->slug, 'contact_name' => 'R', 'contact_email' => 'r@shop.test', 'contact_phone' => '9876543210', 'message' => 'Hi'])
            ->assertSessionHasNoErrors()->assertRedirect(route('quote.create'));
        $this->assertSame(1, ProductInquiry::count());
    }

    public function test_contact_message_retry_gives_the_same_reference_and_one_email(): void
    {
        config(['sbc.support.staff_inbox' => 'desk@sbc.test']);
        $data = $this->contactData();

        $this->post(route('pages.contact.store'), $data)->assertSessionHasNoErrors();
        $first = session('submission')['reference'];
        $this->post(route('pages.contact.store'), $data);
        $this->assertSame($first, session('submission')['reference']);
        $this->post(route('pages.contact.store'), [...$data, 'submission_token' => (string) Str::uuid()]);

        $this->assertSame(1, ContactMessage::count());
        Notification::assertSentTimes(SubmissionReceived::class, 1);
        Notification::assertSentTimes(StaffSubmissionAlert::class, 1);
        Notification::assertSentTo(new AnonymousNotifiable, SubmissionReceived::class, fn ($n, $channels, $to) => $to->routes['mail'] === $data['email']);
        $this->get(route('pages.contact'))->assertSee($first);

        $this->post(route('pages.contact.store'), [...$data, 'message' => 'A different question']);
        $this->assertSame(2, ContactMessage::count());
    }

    public function test_return_request_records_delivery_time_and_private_evidence(): void
    {
        $this->travelTo('2026-12-20 12:00:00');
        $this->get(route('pages.return-exchange'))->assertOk()->assertSee('Up to 5 files')->assertSee('48 hours');

        $this->post(route('pages.return-exchange.store'), [
            ...$this->returnData(['delivered_at' => '2026-12-19T10:30']),
            'evidence' => [UploadedFile::fake()->image('crack.jpg'), UploadedFile::fake()->create('invoice.pdf', 100, 'application/pdf')],
        ])->assertSessionHasNoErrors();

        $return = ReturnRequest::query()->sole();
        $this->assertSame('2026-12-19 05:00:00', $return->delivered_at->format('Y-m-d H:i:s'));
        $this->assertTrue($return->reportedInTime());
        $this->assertCount(2, $return->attachments);
        $this->assertStringContainsString('2 evidence files received', session('submission')['note']);
        $file = $return->attachments->first();
        Storage::disk('local')->assertExists($file->file_path);
        Storage::disk('public')->assertMissing($file->file_path);

        $url = route('admin.return-requests.evidence', [$return, $file]);
        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs($this->admin())->get($url)->assertOk();
        $this->get(route('admin.return-requests.show', $return))->assertOk()->assertSee('crack.jpg')->assertSee('Within the 48-hour window');
    }

    public function test_return_window_on_both_sides_of_the_deadline(): void
    {
        $this->travelTo('2026-12-20 12:00:00');
        $local = fn (int $seconds) => now()->subHours(48)->subSeconds($seconds)->timezone(config('app.display_timezone'))->format('Y-m-d\TH:i:s');

        foreach ([['EXACT', 0, true], ['EARLY', -60, true], ['LATE', 60, false]] as [$order, $seconds, $inTime]) {
            $this->post(route('pages.return-exchange.store'), $this->returnData(['order_id' => $order, 'delivered_at' => $local($seconds)]))->assertSessionHasNoErrors();
            $this->assertSame($inTime, ReturnRequest::where('order_id', $order)->sole()->reportedInTime(), $order);
        }
        $this->post(route('pages.return-exchange.store'), $this->returnData(['delivered_at' => '2026-12-25T10:00']))->assertSessionHasErrors('delivered_at');
        $this->post(route('pages.return-exchange.store'), $this->returnData(['evidence' => [UploadedFile::fake()->create('virus.exe', 10)]]))->assertSessionHasErrors('evidence.0');
    }

    public function test_every_policy_page_states_the_same_return_window(): void
    {
        config(['sbc.returns.report_window_hours' => 60]);

        foreach (['pages.return-exchange', 'pages.terms', 'pages.faq', 'pages.contact'] as $page) {
            $this->get(route($page))->assertOk()->assertSee('60 hours')->assertDontSee('7 days of delivery')->assertDontSee('48 hours');
        }
    }

    public function test_queues_open_for_permitted_roles_only_and_can_be_owned_and_closed(): void
    {
        $this->post(route('pages.contact.store'), $this->contactData());
        $this->post(route('pages.return-exchange.store'), $this->returnData());
        $message = ContactMessage::query()->sole();
        $return = ReturnRequest::query()->sole();

        $support = $this->staff('Support Desk', ['contact_message.view', 'contact_message.update', 'return_request.view', 'return_request.update']);
        $viewer = $this->staff('Support Viewer', ['contact_message.view']);
        $catalog = $this->staff('Catalog Only', ['product.view']);

        foreach ([$this->admin(), $support] as $user) {
            $this->actingAs($user);
            $this->get(route('admin.contact-messages.index'))->assertOk()->assertSee($message->reference_number);
            $this->get(route('admin.contact-messages.show', $message))->assertOk()->assertSee('Owner and notes');
            $this->get(route('admin.return-requests.index'))->assertOk()->assertSee($return->reference_number);
            $this->get(route('admin.return-requests.show', $return))->assertOk();
        }

        $this->actingAs($catalog);
        $this->get(route('admin.contact-messages.index'))->assertForbidden();
        $this->get(route('admin.return-requests.show', $return))->assertForbidden();

        $this->actingAs($viewer);
        $this->get(route('admin.contact-messages.show', $message))->assertOk()->assertDontSee('Save owner and notes');
        $this->patch(route('admin.cases.update', ['contact-messages', $message->id]), ['assigned_to' => $support->id])->assertForbidden();
        $this->delete(route('admin.cases.archive', ['contact-messages', $message->id]))->assertForbidden();

        $this->actingAs($support);
        $this->patch(route('admin.cases.update', ['contact-messages', $message->id]), ['assigned_to' => $catalog->id])->assertSessionHasErrors('assigned_to');
        $this->patch(route('admin.cases.update', ['contact-messages', $message->id]), ['assigned_to' => $support->id, 'staff_notes' => 'Called back'])->assertSessionHasNoErrors();
        $this->get(route('admin.contact-messages.index', ['owner' => 'me']))->assertSee($message->reference_number);
        $this->get(route('admin.contact-messages.index', ['owner' => 'none']))->assertDontSee($message->reference_number);
        $this->patch(route('admin.contact-messages.update-status', $message), ['status' => 'closed'])->assertSessionHasNoErrors();
        $this->assertNotNull($message->refresh()->closed_at);
        $this->assertSame('Called back', $message->staff_notes);
    }

    public function test_dashboard_numbers_match_the_lists_they_open(): void
    {
        $this->supplier(['approval_status' => 'pending']);
        $this->supplier(['approval_status' => 'under_review']);
        $this->supplier(['approval_status' => 'draft']);
        $this->product(['name' => 'Waiting Bat', 'status' => 'pending_approval']);
        $this->post(route('pages.contact.store'), $this->contactData());
        $this->actingAs($this->admin());

        $page = $this->get(route('admin.dashboard'))->assertOk()->assertSee('Waiting Bat')->assertSee('View all');
        $tiles = $page->viewData('tiles');
        $this->assertNotEmpty($tiles);
        foreach ($tiles as $tile) {
            $list = $this->get($tile['url'])->assertOk();
            $paginator = collect($list->original->getData())->first(fn ($value) => $value instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator);
            $this->assertSame($tile['count'], $paginator->total(), $tile['title']);
        }
        $this->assertSame(2, collect($tiles)->firstWhere('title', 'Suppliers awaiting review')['count']);
    }

    public function test_header_search_is_limited_to_what_the_role_may_see(): void
    {
        $this->post(route('pages.contact.store'), $this->contactData(['name' => 'Findme Person']));
        $this->product(['name' => 'Findme Bat']);

        $this->actingAs($this->admin())->get(route('admin.search', ['q' => 'Findme']))->assertOk()->assertSee('Findme Bat')->assertSee('Findme Person');
        $this->actingAs($this->staff('Catalog Only', ['product.view']))->get(route('admin.search', ['q' => 'Findme']))->assertOk()->assertSee('Findme Bat')->assertDontSee('Findme Person');
        $this->get(route('admin.search', ['q' => 'nothing-like-this']))->assertOk()->assertSee('Nothing matches');
    }

    public function test_requests_for_deleted_products_are_labelled_and_test_entries_can_be_archived(): void
    {
        $product = $this->product(['name' => 'Gone Bat']);
        $contact = ['contact_name' => 'R', 'contact_email' => 'r@shop.test', 'contact_phone' => '9876543210', 'message' => 'Hi'];
        $this->post(route('products.inquiries.store', $product), $contact);
        $this->post(route('products.sample-requests.store', $product), [...$contact, 'quantity' => 1, 'shipping_address' => 'Pune']);
        $product->delete();
        $users = User::count();
        $this->actingAs($this->admin());

        foreach (['inquiries' => ProductInquiry::query()->sole(), 'sample-requests' => SampleRequest::query()->sole()] as $type => $case) {
            $this->get(route("admin.{$type}.index"))->assertOk()->assertSee('Gone Bat')->assertSee('Deleted item');
            $this->get(route("admin.{$type}.show", $case))->assertOk()->assertSee('Deleted item');
            $this->delete(route('admin.cases.archive', [$type, $case->id]))->assertRedirect(route("admin.{$type}.index"));
            $this->assertSoftDeleted($case);
            $this->get(route("admin.{$type}.index"))->assertDontSee('Gone Bat');
        }
        $this->assertSame($users, User::count());
    }

    private function contactData(array $overrides = []): array
    {
        return [
            'submission_token' => (string) Str::uuid(), 'inquiry_type' => array_key_first(ContactMessage::inquiryTypeOptions()), 'name' => 'Ravi',
            'email' => 'ravi@shop.test', 'phone' => '9876543210', 'subject' => 'Bats', 'message' => 'Question', ...$overrides,
        ];
    }

    private function returnData(array $overrides = []): array
    {
        return [
            'submission_token' => (string) Str::uuid(), 'name' => 'Ravi', 'email' => 'ravi@shop.test', 'phone' => '9876543210', 'order_id' => 'SO-1',
            'delivered_at' => now()->subHour()->timezone(config('app.display_timezone'))->format('Y-m-d\TH:i'), 'reason' => 'Cracked handle', ...$overrides,
        ];
    }

    private function staff(string $role, array $permissions): User
    {
        $role = Role::findOrCreate($role, 'web');
        $role->syncPermissions($permissions);

        return tap(User::factory()->create(['status' => 'active']))->assignRole($role);
    }

    private function admin(): User
    {
        return User::where('email', 'admin@sbc.com')->firstOrFail();
    }
}
