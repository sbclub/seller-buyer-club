<?php

namespace Tests\Feature;

use App\Models\HomePageSection;
use App\Models\User;
use App\Services\HomePageContentService;
use App\Support\HomePageSections;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

/**
 * Staff can change home page text and pictures, hide sections and go back to the original.
 */
class HomePageEditorTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
    }

    public function test_only_staff_with_the_permission_can_open_and_save(): void
    {
        $this->get(route('admin.home-page.index'))->assertRedirect(route('login'));

        $staff = User::factory()->create();
        $staff->givePermissionTo('dashboard.view');
        $this->actingAs($staff);
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee(route('admin.home-page.index'), false);
        $this->get(route('admin.home-page.index'))->assertForbidden();
        $this->save('sports', ['heading' => 'Changed'])->assertForbidden();
        $this->delete(route('admin.home-page.reset', 'sports'))->assertForbidden();

        $staff->givePermissionTo('home_page.update');
        $this->get(route('admin.dashboard'))->assertSee(route('admin.home-page.index'), false);
        $this->save('sports', ['heading' => 'Changed'])->assertSessionHasNoErrors()->assertRedirect(route('admin.home-page.edit', 'sports'));
        $this->get('/')->assertSee('Changed');
    }

    public function test_every_section_opens_and_saving_it_unchanged_keeps_the_original(): void
    {
        $before = $this->pageText();
        $this->actingAs($this->admin);
        $this->get(route('admin.home-page.index'))->assertOk()->assertSee('Main banner')->assertSee('Final banner');

        foreach (array_keys(HomePageSections::all()) as $section) {
            $this->get(route('admin.home-page.edit', $section))->assertOk()->assertSee(HomePageSections::all()[$section]['label']);
            $this->save($section)->assertSessionHasNoErrors();
            $this->assertNull(HomePageSection::where('section', $section)->firstOrFail()->content, $section);
        }

        auth()->logout();
        $this->assertSame($before, $this->pageText());
        $this->actingAs($this->admin)->get('/admin/home-page/unknown')->assertNotFound();
    }

    public function test_edited_text_appears_on_the_page_and_is_always_escaped(): void
    {
        $this->actingAs($this->admin);
        $this->save('hero', [
            'heading_start' => 'Buy',
            'words' => "hockey sticks\r\n\r\n  carrom boards  \r\n",
            'heading_end' => 'straight from *Meerut* <script>alert(1)</script>',
            'pill' => '',
        ])->assertSessionHasNoErrors();

        $this->assertSame(['hockey sticks', 'carrom boards'], HomePageSection::firstOrFail()->content['words']);
        $this->get('/')
            ->assertSee('Buy hockey sticks straight from Meerut')
            ->assertSee('straight from <em>Meerut</em> &lt;script&gt;', false)
            ->assertSee('<span>carrom boards</span><span>hockey sticks</span>', false)
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('class="ed-pill"', false);
        $this->get(route('admin.home-page.index'))->assertSee('Edited');
        $this->assertDatabaseHas('activity_log', ['subject_type' => HomePageSection::class, 'causer_id' => $this->admin->id]);
    }

    public function test_staff_can_upload_replace_and_remove_a_picture(): void
    {
        $this->actingAs($this->admin);
        $this->save('hero', ['image' => UploadedFile::fake()->image('workshop.jpg', 1000, 1150)])->assertSessionHasNoErrors();

        $first = HomePageSection::firstOrFail();
        Storage::disk('public')->assertExists($first->image);
        $this->assertSame('', $first->content['image_alt'], 'The old description does not describe the new picture.');
        $this->get(route('admin.home-page.edit', 'hero'))->assertSee('has no description yet');
        $this->get('/')->assertSee(storage_public_url($first->image), false)->assertDontSee('hero-workshop.svg', false);

        $this->save('hero', ['image' => UploadedFile::fake()->image('stitching.png', 1000, 1150), 'image_alt' => 'Stitching a football'])->assertSessionHasNoErrors();
        $second = HomePageSection::firstOrFail();
        Storage::disk('public')->assertMissing($first->image)->assertExists($second->image);
        $this->get('/')->assertSee('alt="Stitching a football"', false);

        $this->save('hero', ['remove_image' => '1'])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing($second->image);
        $this->assertFalse(HomePageSection::firstOrFail()->isEdited());
        $this->get('/')->assertSee('hero-workshop.svg', false)->assertSee('Illustration of a sports goods workshop');
    }

    public function test_unsuitable_input_is_refused_with_a_clear_reason(): void
    {
        $this->actingAs($this->admin);

        $this->save('hero', ['heading_start' => '', 'words' => "football\nextra long badminton rackets"])
            ->assertSessionHasErrors(['heading_start' => 'Please fill in “Headline: first word”.', 'words.1' => '“Headline: changing words, line 2” is too long. Use at most 16 characters.']);
        $this->save('hero', ['image' => UploadedFile::fake()->image('tiny.jpg', 300, 300)])
            ->assertSessionHasErrors(['image' => 'The picture is too small and would look blurred. Use one at least 600 × 700 pixels.']);
        $this->save('banner', ['image' => UploadedFile::fake()->createWithContent('drawing.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')])
            ->assertSessionHasErrors('image');
        $this->save('banner', ['image' => UploadedFile::fake()->image('big.jpg', 1600, 800)->size(5000)])
            ->assertSessionHasErrors(['image' => 'The picture must not be larger than 4 MB.']);
        $this->save('commitments', ['items.0.link_page' => ''])
            ->assertSessionHasErrors(['items.0.link_page' => 'Please fill in “Statement 1 – Link leads to”, or clear the other half of the link.']);
        $this->save('commitments', ['items.0.link_page' => 'admin.dashboard'])->assertSessionHasErrors('items.0.link_page');
        $this->save('process', ['steps.4' => ['title' => 'Fifth', 'text' => 'One too many']])->assertSessionHasErrors('steps');
        $this->save('faq', ['items' => []])->assertSessionHasErrors('items');

        $this->assertDatabaseCount('home_page_sections', 0);
        $this->assertSame([], Storage::disk('public')->allFiles('home-page'));
    }

    public function test_questions_can_be_added_removed_and_reordered(): void
    {
        $this->actingAs($this->admin);
        $this->save('faq', ['items' => [
            3 => ['question' => 'Second first?', 'answer' => "Line one\r\nLine two"],
            7 => ['question' => 'How long do I have?', 'answer' => 'Within {return_hours} hours.'],
        ]])->assertSessionHasNoErrors();

        config(['sbc.returns.report_window_hours' => 72]);
        $this->get('/')
            ->assertSeeInOrder(['Second first?', 'How long do I have?'])
            ->assertSee("Line one<br />\nLine two", false)
            ->assertSee('Within 72 hours.')
            ->assertDontSee('{return_hours}', false)
            ->assertDontSee('How are manufacturers verified?');
        $this->get(route('admin.home-page.edit', 'faq'))->assertSee('{return_hours}', false);
    }

    public function test_sections_can_be_hidden_but_the_main_banner_cannot(): void
    {
        $this->actingAs($this->admin);

        foreach (array_keys(HomePageSections::all()) as $section) {
            $this->save($section, ['is_visible' => '0'])->assertSessionHasNoErrors();
        }

        $this->get('/')->assertOk()
            ->assertSee('Source sports goods in bulk from Indian manufacturers.')
            ->assertSee('sbc-home--no-announce', false)
            ->assertDontSee('ed-announce__track', false)->assertDontSee('data-statement', false)->assertDontSee('id="solutions"', false)
            ->assertDontSee('id="process"', false)->assertDontSee('id="network"', false)->assertDontSee('id="sports"', false)
            ->assertDontSee('id="products"', false)->assertDontSee('id="manufacturers"', false)->assertDontSee('commitments-heading', false)
            ->assertDontSee('id="faq"', false)->assertDontSee('data-cta', false);
        $this->get(route('admin.home-page.index'))->assertSee('Hidden');
    }

    public function test_reset_brings_back_the_original_text_and_picture(): void
    {
        $before = $this->pageText();
        $this->actingAs($this->admin);
        $this->save('banner', ['heading' => 'Changed', 'is_visible' => '0', 'image' => UploadedFile::fake()->image('wide.jpg', 1600, 800)])->assertSessionHasNoErrors();
        $image = HomePageSection::firstOrFail()->image;

        $this->delete(route('admin.home-page.reset', 'banner'))->assertRedirect(route('admin.home-page.edit', 'banner'));

        $this->assertDatabaseCount('home_page_sections', 0);
        Storage::disk('public')->assertMissing($image);
        auth()->logout();
        $this->assertSame($before, $this->pageText());
    }

    public function test_home_page_opens_when_the_table_is_missing_and_the_migration_grants_the_permission(): void
    {
        Schema::drop('home_page_sections');
        $this->get('/')->assertOk()->assertSee('Source sports goods in bulk from Indian manufacturers.');

        Permission::where('name', 'home_page.update')->delete();
        (require database_path('migrations/2026_12_26_110000_create_home_page_sections_table.php'))->up();

        $this->assertTrue(User::findOrFail($this->admin->id)->can('home_page.update'));
        $this->actingAs(User::findOrFail($this->admin->id))->get(route('admin.home-page.index'))->assertOk();
    }

    /** Sends the whole form the way a browser does, with some fields changed (dot notation). */
    private function save(string $section, array $changes = []): TestResponse
    {
        $service = app(HomePageContentService::class);
        $form = array_map(
            fn ($value) => is_array($value) && is_string($value[0] ?? null) ? implode("\r\n", $value) : $value,
            $service->content($section, $service->find($section)),
        );
        array_walk_recursive($form, fn (&$text) => $text = str_replace("\n", "\r\n", str_replace("\r\n", "\n", (string) $text)));
        $form += ['is_visible' => '1'];

        foreach ($changes as $field => $value) {
            Arr::set($form, $field, $value);
        }

        return $this->put(route('admin.home-page.update', $section), $form);
    }

    private function pageText(): string
    {
        return preg_replace('/name="_token" value="[^"]+"|content="[A-Za-z0-9]{40}"/', '', $this->get('/')->assertOk()->getContent());
    }
}
