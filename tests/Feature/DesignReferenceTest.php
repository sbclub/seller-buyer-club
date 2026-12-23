<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\DesignReferenceController;
use App\Models\User;
use Database\Seeders\PermissionsSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The home page design concepts are viewable by admin staff only.
 */
class DesignReferenceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([PermissionsSeeder::class, SuperAdminSeeder::class]);
    }

    public function test_admin_can_open_the_overview_and_every_design(): void
    {
        $this->actingAs(User::where('email', 'admin@sbc.com')->firstOrFail());

        $overview = $this->get(route('admin.design-references'))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('Home page design references');

        foreach (array_keys(DesignReferenceController::PAGES) as $page) {
            $url = route('admin.design-references', $page);
            $overview->assertSee('href="'.$url.'"', false)->assertSee('src="'.$url.'"', false);
            $this->get($url)->assertOk()->assertDontSee('../public/', false);
        }

        $this->get(route('admin.design-references', 'enterprise-editorial'))
            ->assertSee(asset('assets/marketplace/images/hero-port-clear.png'), false);
        $this->get('/admin/design-references/unknown')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertSee(route('admin.design-references'), false);
    }

    public function test_the_public_and_suppliers_cannot_open_the_designs(): void
    {
        $this->get(route('admin.design-references'))->assertRedirect(route('login'));
        $this->get(route('admin.design-references', 'smart-sourcing'))->assertRedirect(route('login'));

        $supplier = User::factory()->create();
        $supplier->assignRole('Manufacturer');

        $this->actingAs($supplier)->get(route('admin.design-references'))->assertForbidden();
        $this->get(route('admin.design-references', 'smart-sourcing'))->assertForbidden();
    }
}
