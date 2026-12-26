<?php

namespace Tests\Feature;

use App\Models\Buyer;
use App\Models\User;
use App\Notifications\AccountInvitation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

/** QA-05. */
class BuyerInvitationTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::where('email', 'admin@sbc.com')->firstOrFail());
        Notification::fake();
    }

    public function test_staff_and_supplier_accounts_are_not_offered_and_are_rejected(): void
    {
        $admin = User::where('email', 'admin@sbc.com')->firstOrFail();
        $supplier = $this->supplier()->user;
        $supplier->assignRole('Manufacturer');
        $free = User::factory()->create(['email' => 'free@shop.test', 'status' => 'active']);

        $this->get(route('admin.buyers.create'))->assertOk()->assertSee('free@shop.test')->assertDontSee('— admin@sbc.com')->assertDontSee($supplier->email);

        foreach ([$admin, $supplier] as $user) {
            $this->post(route('admin.buyers.store'), $this->data(['account_mode' => 'existing', 'user_id' => $user->id]))->assertSessionHasErrors('user_id');
        }
        $this->assertSame(0, Buyer::where('company_name', 'Shop One')->count());

        $this->post(route('admin.buyers.store'), $this->data(['account_mode' => 'existing', 'user_id' => $free->id]))->assertSessionHasNoErrors();
        $this->assertTrue($free->refresh()->hasRole('Buyer'));
        $this->post(route('admin.buyers.store'), $this->data(['account_mode' => 'existing', 'user_id' => $free->id]))->assertSessionHasErrors('user_id');
    }

    public function test_invited_buyer_chooses_a_password_and_can_sign_in(): void
    {
        $this->post(route('admin.buyers.store'), $this->data(['account_mode' => 'invite', 'account_name' => 'New Buyer', 'account_email' => 'new@shop.test']))->assertSessionHasNoErrors();
        $user = User::where('email', 'new@shop.test')->firstOrFail();
        $this->assertTrue($user->hasRole('Buyer'));

        $link = null;
        Notification::assertSentTo($user, AccountInvitation::class, function ($notification) use ($user, &$link) {
            $link = $notification->toMail($user)->actionUrl;

            return true;
        });

        $buyer = $user->buyer;
        $this->get(route('admin.buyers.show', $buyer))->assertOk()->assertSee('Send activation invitation');
        auth()->logout();

        $this->get($link)->assertOk();
        parse_str(parse_url($link, PHP_URL_QUERY) ?? '', $query);
        $token = $query['token'] ?? basename(parse_url($link, PHP_URL_PATH));
        $this->post(route('account.activate.store'), ['token' => $token, 'email' => 'new@shop.test', 'password' => 'Password@123', 'password_confirmation' => 'Password@123'])->assertSessionHasNoErrors();
        auth()->logout();

        $this->post('/login', ['email' => 'new@shop.test', 'password' => 'Password@123'])->assertRedirect(route('account'));
        $this->get(route('account'))->assertOk()->assertSee('Buyer account');
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    private function data(array $overrides): array
    {
        return [
            'company_name' => 'Shop One', 'status' => 'active', 'billing_address' => $this->addressData(),
            'contacts' => [['name' => 'Ravi', 'phone' => '9876543210', 'is_primary' => true]], ...$overrides,
        ];
    }
}
