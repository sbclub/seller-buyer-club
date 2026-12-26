<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProductInquiry;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\Concerns\BuildsCatalogue;
use Tests\TestCase;

/** QA-01, QA-04, QA-14, QA-22, QA-24, QA-25, QA-26. */
class NavigationAndAccountTest extends TestCase
{
    use BuildsCatalogue, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guests_see_sign_in_and_join_while_members_see_their_account_and_sign_out(): void
    {
        $this->get('/')->assertSee('Sign in')->assertSee('Request a Quote')->assertDontSee('Sign out');

        $buyer = User::factory()->create();
        $this->actingAs($buyer)->get('/')->assertSee('My account')->assertSee('Sign out')->assertDontSee('>Sign in<', false);

        $this->actingAs($this->admin())->get('/')->assertSee('Admin panel')->assertSee(route('admin.dashboard'), false);
    }

    public function test_login_page_sends_signed_in_people_to_the_right_dashboard(): void
    {
        $this->actingAs($this->admin())->get('/login')->assertRedirect(route('admin.dashboard'));
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect(route('account'));
    }

    public function test_signing_in_opens_the_right_dashboard(): void
    {
        $user = User::factory()->create(['password' => 'Password@123', 'status' => 'active']);

        $this->post('/login', ['email' => $user->email, 'password' => 'Password@123'])->assertRedirect(route('account'));
        $this->get(route('account'))->assertOk()->assertSee($user->name);
    }

    public function test_account_shows_only_the_members_own_requests(): void
    {
        $product = $this->product();
        [$mine, $other] = User::factory()->count(2)->create();
        foreach ([[$mine, 'INQ-MINE'], [$other, 'INQ-OTHER']] as [$user, $number]) {
            ProductInquiry::create([
                'product_id' => $product->id, 'manufacturer_id' => $product->manufacturer_id, 'user_id' => $user->id,
                'inquiry_number' => $number, 'contact_name' => 'A', 'contact_email' => $user->email,
                'contact_phone' => '9876543210', 'subject' => 'Bats', 'message' => 'Hello', 'status' => 'open',
            ]);
        }

        $this->actingAs($mine)->get(route('account'))->assertOk()->assertSee('INQ-MINE')->assertDontSee('INQ-OTHER');
    }

    public function test_members_can_change_their_details_and_password(): void
    {
        $user = User::factory()->create(['password' => 'Password@123']);
        $this->actingAs($user);

        $this->put(route('account.profile.update'), ['name' => 'New Name', 'phone' => '0000000000'])->assertSessionHasErrors('phone');
        $this->put(route('account.profile.update'), ['name' => 'New Name', 'phone' => '98765 43210'])->assertSessionHasNoErrors();
        $this->assertSame('New Name', $user->refresh()->name);

        $this->put(route('account.password.update'), ['current_password' => 'wrong', 'password' => 'Another@123', 'password_confirmation' => 'Another@123'])
            ->assertSessionHasErrors('current_password');
        $this->put(route('account.password.update'), ['current_password' => 'Password@123', 'password' => 'Another@123', 'password_confirmation' => 'Another@123'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('Another@123', $user->refresh()->password));
    }

    public function test_every_admin_menu_link_opens_for_a_super_admin(): void
    {
        $this->actingAs($this->admin());
        $html = $this->get(route('admin.dashboard'))->assertOk()->getContent();
        $sidebar = str($html)->between('<aside class="admin-sidebar"', '</aside>')->toString();

        $this->assertDoesNotMatchRegularExpression('/href="#"/', $html);
        preg_match_all('/href="(http[^"]+)"/', $sidebar, $links);
        $this->assertGreaterThan(20, count($links[1]));

        foreach (array_unique($links[1]) as $url) {
            $this->get(html_entity_decode($url))->assertOk();
        }
    }

    public function test_admin_menu_hides_sections_a_role_cannot_open(): void
    {
        $role = Role::create(['name' => 'Returns Desk', 'guard_name' => 'web']);
        $role->givePermissionTo(['return_request.view', 'return_request.update']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user);
        $this->get('/login')->assertRedirect(route('admin.return-requests.index'));
        $this->get(route('admin.return-requests.index'))->assertOk()
            ->assertSee(route('admin.return-requests.index'), false)
            ->assertDontSee(route('admin.products.index'), false)
            ->assertDontSee(route('admin.users.index'), false);
        $this->get(route('admin.products.index'))->assertForbidden();
    }

    public function test_public_links_lead_to_real_pages(): void
    {
        $cricket = Category::where('slug', 'cricket')->firstOrFail();

        $html = $this->get('/')->assertOk()
            ->assertSee(route('pages.about'), false)
            ->assertSee(route('pages.contact'), false)
            ->assertSee(e(route('products.index', ['category_id' => $cricket->id])), false)
            ->assertDontSee('#about')
            ->getContent();

        $footer = str($html)->after('<footer')->toString();
        $this->assertStringNotContainsString('href="#"', $footer);

        config(['sbc.social.linkedin.url' => 'https://www.linkedin.com/company/example']);
        $this->get('/')->assertSee('https://www.linkedin.com/company/example', false)->assertSee('SBC on LinkedIn');
    }

    public function test_home_page_without_listings_offers_a_sourcing_request_and_no_percentages(): void
    {
        \App\Models\Product::query()->delete();
        \App\Models\Manufacturer::query()->delete();

        $this->get('/')->assertOk()
            ->assertSee('Source sports goods in bulk from Indian manufacturers.')
            ->assertSee('Search sports goods')
            ->assertSee('Tell SBC what you need')
            ->assertDontSee('100%')
            ->assertDontSee('data-count', false)
            ->assertDontSee('/ unit');
    }

    public function test_home_page_counts_only_what_guests_can_open(): void
    {
        \App\Models\Product::query()->delete();
        \App\Models\Manufacturer::query()->delete();
        $bats = Category::where('slug', 'cricket')->firstOrFail()->children()->firstOrFail();
        $product = $this->product(['category_id' => $bats->id]);
        $this->product(['category_id' => $bats->id, 'manufacturer_id' => $product->manufacturer_id, 'status' => 'draft']);

        $this->get('/')->assertSee('<b data-count="1">1</b><span>Verified manufacturer</span>', false)
            ->assertSee('<b data-count="1">1</b><span>Approved product</span>', false)
            ->assertSee('<b data-count="1">1</b><span>Sport with products</span>', false);
    }

    public function test_home_page_counts_each_state_once(): void
    {
        \App\Models\Manufacturer::query()->delete();
        $this->supplier()->addresses()->update(['state' => 'Punjab']);
        $this->supplier()->addresses()->update(['state' => ' punjab']);
        $this->supplier()->addresses()->update(['state' => 'Haryana']);
        $this->supplier(['approval_status' => 'pending'])->addresses()->update(['state' => 'Kerala']);

        $this->get('/')->assertSee('<b data-count="2">2</b><span>States with manufacturers</span>', false);
    }

    public function test_home_page_volume_price_comes_from_a_real_price_list(): void
    {
        \App\Models\Product::query()->delete();
        $flat = $this->product(['name' => 'Flat price ball']);
        $flat->pricingTiers()->create(['min_quantity' => 1, 'price' => 100]);
        $this->get('/')->assertOk()->assertDontSee('/ unit')->assertSee('Volume pricing');

        $tiered = $this->product(['name' => 'Tiered price bat']);
        $tiered->pricingTiers()->create(['min_quantity' => 10, 'max_quantity' => 99, 'price' => 900]);
        $tiered->pricingTiers()->create(['min_quantity' => 100, 'price' => 605.5]);

        // 605.50 against 900 is 32.7% less; the page rounds down.
        $this->get('/')->assertSee('₹605.50 / unit')->assertSee('100+ units')->assertSee('save 32%');
    }

    public function test_empty_blog_does_not_link_to_itself_and_live_chat_is_gone(): void
    {
        $this->get(route('blog.index'))->assertOk()->assertDontSee('View all articles');
        $this->get(route('pages.contact'))->assertOk()
            ->assertDontSee('Live Chat')->assertDontSee('24/7')
            ->assertSee('Returns & exchanges')
            ->assertSee(config('sbc.support.teams.returns.hours'));
    }

    public function test_unrelated_stock_photos_are_no_longer_used(): void
    {
        $this->get('/')->assertOk()->assertSee('images/sports/', false)->assertDontSee('images/hero-', false)->assertDontSee('images/step-', false)->assertDontSee('images/feature-', false);
        foreach (['workshop', 'discover', 'verify', 'connect', 'pricing', 'security', 'catalog', 'network', 'support'] as $name) {
            $this->assertFileExists(public_path("assets/marketplace/images/sports/{$name}.svg"));
        }
    }

    private function admin(): User
    {
        return User::where('email', 'admin@sbc.com')->firstOrFail();
    }
}
