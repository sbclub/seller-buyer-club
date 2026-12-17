<?php

namespace Tests\Feature;

use App\Enums\BlogPostStatus;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\BlogTag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Public blog pages and the links between posts, categories and tags.
 */
class BlogFrontendTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_lists_only_published_posts(): void
    {
        $live = $this->makePost(['title' => 'Live article']);
        $this->makePost(['title' => 'Draft article', 'status' => BlogPostStatus::Draft, 'published_at' => null]);
        $this->makePost(['title' => 'Scheduled article', 'published_at' => now()->addDay()]);

        $this->get(route('blog.index'))
            ->assertOk()
            ->assertSee('Live article')
            ->assertSee($live->url(), false)
            ->assertDontSee('Draft article')
            ->assertDontSee('Scheduled article');
    }

    public function test_drafts_scheduled_and_deleted_posts_return_404(): void
    {
        $draft = $this->makePost(['status' => BlogPostStatus::Draft, 'published_at' => null]);
        $scheduled = $this->makePost(['published_at' => now()->addDay()]);
        $deleted = $this->makePost();
        $deleted->delete();

        $this->get(route('blog.show', $draft->slug))->assertNotFound();
        $this->get(route('blog.show', $scheduled->slug))->assertNotFound();
        $this->get(route('blog.show', $deleted->slug))->assertNotFound();
        $this->get(route('blog.show', 'does-not-exist'))->assertNotFound();
    }

    public function test_post_page_links_to_category_tags_related_and_adjacent_posts(): void
    {
        $category = BlogCategory::create(['name' => 'Sourcing Guides', 'slug' => 'sourcing-guides']);
        $tag = BlogTag::create(['name' => 'Cricket', 'slug' => 'cricket']);

        $older = $this->makePost(['title' => 'Older post', 'published_at' => now()->subDays(10)]);
        $post = $this->makePost([
            'title' => 'Main post',
            'blog_category_id' => $category->id,
            'published_at' => now()->subDays(5),
            'content' => '<h2>Section one</h2><p>Hello</p><h2>Section two</h2><p>World</p>',
        ]);
        $newer = $this->makePost(['title' => 'Newer post', 'published_at' => now()->subDay()]);
        $sameTag = $this->makePost(['title' => 'Same tag post', 'published_at' => now()->subDays(20)]);
        $sameCategory = $this->makePost(['title' => 'Same category post', 'blog_category_id' => $category->id, 'published_at' => now()->subDays(30)]);
        $picked = $this->makePost(['title' => 'Hand picked post', 'published_at' => now()->subDays(40)]);

        $post->tags()->attach($tag);
        $sameTag->tags()->attach($tag);
        $post->relatedPosts()->attach($picked->id, ['sort_order' => 0]);

        $response = $this->get($post->url())->assertOk();

        $response->assertSee('Main post')
            ->assertSee($category->url(), false)
            ->assertSee($tag->url(), false)
            ->assertSee(route('blog.index'), false)
            ->assertSee('<link rel="canonical" href="'.$post->url().'">', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee($older->url(), false)
            ->assertSee($newer->url(), false);

        // Related: hand-picked first, then shared tag, then same category.
        $related = $response->viewData('related');
        $this->assertSame(['Hand picked post', 'Same tag post', 'Same category post'], $related->pluck('title')->all());
        $this->assertSame($older->id, $response->viewData('adjacent')['previous']->id);
        $this->assertSame($newer->id, $response->viewData('adjacent')['next']->id);
    }

    public function test_related_posts_fall_back_to_latest_posts(): void
    {
        $post = $this->makePost(['title' => 'Lonely post']);
        $this->makePost(['title' => 'Something else']);

        $related = $this->get($post->url())->assertOk()->viewData('related');

        $this->assertSame(['Something else'], $related->pluck('title')->all());
    }

    public function test_hand_picked_related_posts_that_are_not_published_are_skipped(): void
    {
        $post = $this->makePost();
        $draft = $this->makePost(['title' => 'Unpublished pick', 'status' => BlogPostStatus::Draft, 'published_at' => null]);
        $post->relatedPosts()->attach($draft->id, ['sort_order' => 0]);

        $this->get($post->url())->assertOk()->assertDontSee('Unpublished pick');
    }

    public function test_category_and_tag_pages_filter_posts(): void
    {
        $guides = BlogCategory::create(['name' => 'Guides', 'slug' => 'guides']);
        $hidden = BlogCategory::create(['name' => 'Hidden', 'slug' => 'hidden', 'is_active' => false]);
        $tag = BlogTag::create(['name' => 'Export', 'slug' => 'export']);

        $inGuides = $this->makePost(['title' => 'Guide post', 'blog_category_id' => $guides->id]);
        $this->makePost(['title' => 'Other post']);
        $tagged = $this->makePost(['title' => 'Tagged post']);
        $tagged->tags()->attach($tag);

        // Other posts still appear in the sidebar's "Recent articles", so check the listed posts.
        $this->assertSame(['Guide post'], $this->get($guides->url())->assertOk()->viewData('posts')->pluck('title')->all());
        $this->assertSame(['Tagged post'], $this->get($tag->url())->assertOk()->viewData('posts')->pluck('title')->all());
        $this->get(route('blog.category', 'hidden'))->assertNotFound();
        $this->get(route('blog.category', 'missing'))->assertNotFound();
        $this->get(route('blog.tag', 'missing'))->assertNotFound();

        // Hidden categories aren't linked from post cards.
        $inGuides->update(['blog_category_id' => $hidden->id]);
        $this->get(route('blog.index'))->assertDontSee(route('blog.category', 'hidden'), false);
    }

    public function test_search_finds_posts_by_title_and_content(): void
    {
        $this->makePost(['title' => 'Football stitching', 'content' => '<p>Hand-stitched balls from Jalandhar.</p>']);
        $this->makePost(['title' => 'Yoga mats']);

        $response = $this->get(route('blog.index', ['q' => 'jalandhar']))->assertOk()->assertSee('noindex', false);
        $this->assertSame(['Football stitching'], $response->viewData('posts')->pluck('title')->all());

        $this->get(route('blog.index', ['q' => 'cricket']))->assertOk()->assertSee('No articles match');
    }

    public function test_featured_post_is_shown_once_and_not_repeated_in_the_grid(): void
    {
        $featured = $this->makePost(['title' => 'Big featured story', 'is_featured' => true]);
        $this->makePost(['title' => 'Regular story']);

        $response = $this->get(route('blog.index'))->assertOk();

        $this->assertSame($featured->id, $response->viewData('featured')->id);
        $this->assertNotContains($featured->id, $response->viewData('posts')->pluck('id')->all());
        $this->assertSame(1, substr_count($response->getContent(), 'Big featured story</a>'));
    }

    public function test_views_are_counted_once_per_session(): void
    {
        $post = $this->makePost();

        $this->get($post->url());
        $this->get($post->url());

        $this->assertSame(1, $post->fresh()->views_count);
    }

    public function test_blog_is_linked_from_the_navbar_footer_and_home_page(): void
    {
        $this->get(route('home'))->assertOk()->assertSee(route('blog.index'), false)->assertDontSee('Latest from the Blog');

        $post = $this->makePost(['title' => 'Home page article']);

        $this->get(route('home'))->assertOk()->assertSee('Latest from the Blog')->assertSee($post->url(), false);
    }

    public function test_posts_without_an_image_show_the_sbc_placeholder(): void
    {
        $this->makePost(['featured_image' => null]);

        $this->get(route('blog.index'))->assertOk()->assertSee('sbc-blog-placeholder', false);
    }

    private function makePost(array $attributes = []): BlogPost
    {
        static $n = 0;
        $n++;

        return BlogPost::create(array_merge([
            'title' => "Post {$n}",
            'slug' => "post-{$n}",
            'content' => '<p>Body text.</p>',
            'status' => BlogPostStatus::Published,
            'published_at' => now()->subHours($n),
        ], $attributes));
    }
}
