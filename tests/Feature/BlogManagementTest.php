<?php

namespace Tests\Feature;

use App\Enums\BlogPostStatus;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use App\Models\User;
use Database\Seeders\PermissionsSeeder;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Admin side of the blog: posts, categories, permissions and content safety.
 */
class BlogManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([PermissionsSeeder::class, SuperAdminSeeder::class]);
        $this->admin = User::where('email', 'admin@sbc.com')->firstOrFail();
        Storage::fake('public');
    }

    public function test_admin_pages_load(): void
    {
        $category = BlogCategory::create(['name' => 'Guides', 'slug' => 'guides']);
        $post = $this->makePost(['blog_category_id' => $category->id]);

        $this->actingAs($this->admin);

        $this->get(route('admin.blog-posts.index'))->assertOk()->assertSee($post->title);
        $this->get(route('admin.blog-posts.create'))->assertOk()->assertSee('Link to another article', false);
        $this->get(route('admin.blog-posts.edit', $post))->assertOk()->assertSee($post->title);
        $this->get(route('admin.blog-posts.show', $post))->assertOk();
        $this->get(route('admin.blog-categories.index'))->assertOk()->assertSee('Guides');
        $this->get(route('admin.blog-categories.create'))->assertOk();
        $this->get(route('admin.blog-categories.edit', $category))->assertOk();
        $this->get(route('admin.blog-categories.show', $category))->assertOk()->assertSee($post->title);
        $this->get(route('admin.dashboard'))->assertOk()->assertSee(route('admin.blog-posts.index'), false);
    }

    public function test_admin_can_publish_a_post_with_category_tags_image_and_related_posts(): void
    {
        $category = BlogCategory::create(['name' => 'Sourcing Guides', 'slug' => 'sourcing-guides']);
        $other = $this->makePost(['title' => 'MOQ basics']);

        $this->actingAs($this->admin)
            ->post(route('admin.blog-posts.store'), [
                'title' => 'How to Choose a Cricket Bat Manufacturer',
                'content' => '<h1>Start here</h1><p>Check the <a href="/blog/moq-basics">MOQ guide</a> first.</p>',
                'status' => 'published',
                'blog_category_id' => $category->id,
                'tags' => 'Cricket, sourcing , cricket,  MOQ ',
                'is_featured' => '1',
                'featured_image' => UploadedFile::fake()->image('cover.jpg', 1200, 630),
                'featured_image_alt' => 'Cricket bats in a factory',
                'related_post_ids' => [$other->id],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $post = BlogPost::where('title', 'How to Choose a Cricket Bat Manufacturer')->firstOrFail();

        $this->assertSame('how-to-choose-a-cricket-bat-manufacturer', $post->slug);
        $this->assertSame(BlogPostStatus::Published, $post->status);
        $this->assertTrue($post->isLive());
        $this->assertNotNull($post->published_at);
        $this->assertTrue($post->is_featured);
        $this->assertSame($this->admin->id, $post->author_id);
        $this->assertSame($category->id, $post->blog_category_id);
        $this->assertSame(['cricket', 'moq', 'sourcing'], $post->tags->pluck('slug')->sort()->values()->all());
        $this->assertSame([$other->id], $post->relatedPosts->pluck('id')->all());
        Storage::disk('public')->assertExists($post->featured_image);
        // h1 is turned into h2 (the page title is the only h1) and the internal link is kept.
        $this->assertStringContainsString('<h2>Start here</h2>', $post->content);
        $this->assertStringContainsString('href="/blog/moq-basics"', $post->content);
    }

    public function test_content_is_sanitized_on_save(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Unsafe content',
                'status' => 'draft',
                'content' => '<p onclick="steal()" style="color:red">Hello <script>alert(1)</script><a href="javascript:alert(1)">bad</a> <a href="https://example.com" target="_blank">ok</a></p><iframe src="https://evil.test"></iframe><img src="data:image/png;base64,AAA" onerror="x()">',
            ])
            ->assertSessionHasNoErrors();

        $content = BlogPost::where('title', 'Unsafe content')->value('content');

        $this->assertStringNotContainsString('<script', $content);
        $this->assertStringNotContainsString('alert(1)', $content);
        $this->assertStringNotContainsString('onclick', $content);
        $this->assertStringNotContainsString('style=', $content);
        $this->assertStringNotContainsString('<iframe', $content);
        $this->assertStringNotContainsString('data:image', $content);
        $this->assertStringContainsString('<a href="https://example.com" target="_blank" rel="noopener noreferrer">ok</a>', $content);
    }

    public function test_validation_messages_are_clear(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.blog-posts.create'))
            ->post(route('admin.blog-posts.store'), [
                'title' => '',
                'content' => '<p><br></p>',
                'status' => 'live',
                'featured_image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('admin.blog-posts.create'))
            ->assertSessionHasErrors([
                'title' => 'Please enter the post title.',
                'content' => 'Please write the article content.',
            ])
            ->assertSessionHasErrors([
                'status' => 'Please choose a valid status.',
                'featured_image' => 'The featured image must be a JPG, PNG or WEBP file.',
            ]);
    }

    public function test_slug_must_be_unique_and_is_generated_when_left_blank(): void
    {
        $this->makePost(['title' => 'Export Checklist', 'slug' => 'export-checklist']);

        $this->actingAs($this->admin)
            ->post(route('admin.blog-posts.store'), ['title' => 'Another', 'slug' => 'export-checklist', 'content' => '<p>Text</p>', 'status' => 'draft'])
            ->assertSessionHasErrors(['slug' => 'Another post already uses this URL slug. Choose a different one or leave it blank to generate one.']);

        $this->actingAs($this->admin)
            ->post(route('admin.blog-posts.store'), ['title' => 'Export Checklist', 'content' => '<p>Text</p>', 'status' => 'draft'])
            ->assertSessionHasNoErrors();

        $this->assertTrue(BlogPost::where('slug', 'export-checklist-2')->exists());
    }

    public function test_a_post_cannot_be_related_to_itself(): void
    {
        $post = $this->makePost();

        $this->actingAs($this->admin)
            ->put(route('admin.blog-posts.update', $post), $this->postPayload($post, ['related_post_ids' => [$post->id]]))
            ->assertSessionHasErrors('related_post_ids.0');
    }

    public function test_updating_without_a_new_image_keeps_the_current_one_and_remove_deletes_it(): void
    {
        $this->actingAs($this->admin)->post(route('admin.blog-posts.store'), [
            'title' => 'With image', 'content' => '<p>Text</p>', 'status' => 'draft',
            'featured_image' => UploadedFile::fake()->image('cover.png'),
        ]);
        $post = BlogPost::where('title', 'With image')->firstOrFail();
        $image = $post->featured_image;

        $this->put(route('admin.blog-posts.update', $post), $this->postPayload($post, ['title' => 'With image (edited)']))
            ->assertSessionHasNoErrors();
        $this->assertSame($image, $post->fresh()->featured_image);
        Storage::disk('public')->assertExists($image);

        $this->put(route('admin.blog-posts.update', $post), $this->postPayload($post, ['remove_featured_image' => '1']))
            ->assertSessionHasNoErrors();
        $this->assertNull($post->fresh()->featured_image);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_publishing_with_a_future_date_schedules_the_post(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.blog-posts.store'), [
                'title' => 'Next month', 'content' => '<p>Soon</p>', 'status' => 'published',
                'published_at' => now(config('app.display_timezone'))->addDays(10)->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', fn ($message) => str_contains($message, 'will go live on'));

        $post = BlogPost::where('title', 'Next month')->firstOrFail();
        $this->assertTrue($post->isScheduled());
        $this->assertFalse($post->isLive());
        $this->assertSame('Scheduled', $post->statusBadge()['label']);
    }

    public function test_admin_can_delete_a_post(): void
    {
        $post = $this->makePost();

        $this->actingAs($this->admin)
            ->delete(route('admin.blog-posts.destroy', $post))
            ->assertRedirect(route('admin.blog-posts.index'));

        $this->assertSoftDeleted($post);
    }

    public function test_category_crud_and_delete_is_blocked_while_it_has_posts(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.blog-categories.store'), ['name' => 'Market Updates', 'is_active' => '1', 'sort_order' => 2])
            ->assertSessionHasNoErrors();

        $category = BlogCategory::where('slug', 'market-updates')->firstOrFail();

        $this->put(route('admin.blog-categories.update', $category), ['name' => 'Market News', 'slug' => 'market-news', 'is_active' => '0'])
            ->assertSessionHasNoErrors();
        $this->assertSame('market-news', $category->fresh()->slug);
        $this->assertFalse($category->fresh()->is_active);

        $this->post(route('admin.blog-categories.store'), ['name' => 'Copy', 'slug' => 'market-news'])
            ->assertSessionHasErrors('slug');

        $this->makePost(['blog_category_id' => $category->id]);

        $this->from(route('admin.blog-categories.index'))
            ->delete(route('admin.blog-categories.destroy', $category))
            ->assertSessionHasErrors('category');
        $this->assertNotSoftDeleted($category);

        BlogPost::query()->update(['blog_category_id' => null]);

        $this->delete(route('admin.blog-categories.destroy', $category))->assertSessionHasNoErrors();
        $this->assertSoftDeleted($category);
    }

    public function test_users_without_blog_permissions_are_refused(): void
    {
        $user = User::factory()->create();
        $post = $this->makePost();

        $this->actingAs($user);
        $this->get(route('admin.blog-posts.index'))->assertForbidden();
        $this->get(route('admin.blog-posts.create'))->assertForbidden();
        $this->post(route('admin.blog-posts.store'), ['title' => 'x', 'content' => '<p>x</p>', 'status' => 'draft'])->assertForbidden();
        $this->delete(route('admin.blog-posts.destroy', $post))->assertForbidden();
        $this->get(route('admin.blog-categories.index'))->assertForbidden();

        $user->givePermissionTo('blog_post.view');
        $this->get(route('admin.blog-posts.index'))->assertOk()->assertDontSee(route('admin.blog-posts.create'), false);
    }

    private function makePost(array $attributes = []): BlogPost
    {
        static $n = 0;
        $n++;

        return BlogPost::create(array_merge([
            'title' => "Sample post {$n}",
            'slug' => "sample-post-{$n}",
            'content' => '<p>Body text for the sample post.</p>',
            'status' => BlogPostStatus::Published,
            'published_at' => now()->subDays($n),
        ], $attributes));
    }

    private function postPayload(BlogPost $post, array $overrides = []): array
    {
        return array_merge([
            'title' => $post->title,
            'slug' => $post->slug,
            'content' => $post->content,
            'status' => $post->status->value,
        ], $overrides);
    }
}
