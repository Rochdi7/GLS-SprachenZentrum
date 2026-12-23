<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Blog article form: 4 languages, slugs, HTML content. In-memory database only.
 */
class BlogEditorTest extends TestCase
{
    private BlogCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'responsecache.enabled' => false,
        ]);
        DB::purge('sqlite');
        $this->assertSame(':memory:', DB::connection()->getDatabaseName()); // never a real database

        foreach ([
            '2025_10_29_115420_create_blog_categories_table',
            '2025_10_29_115421_create_blog_posts_table',
            '2025_11_21_164504_create_media_table',
            '2026_12_21_120000_add_de_ar_to_blog_posts_and_categories',
            '2026_12_23_120000_add_locale_slugs_to_blog_posts',
        ] as $migration) {
            Artisan::call('migrate', ['--path' => "database/migrations/{$migration}.php", '--force' => true]);
        }

        Storage::fake('public');
        $this->withoutMiddleware([
            \App\Http\Middleware\Authenticate::class,
            \App\Http\Middleware\EnforceSingleSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Spatie\Permission\Middleware\PermissionMiddleware::class,
        ]);
        $this->category = BlogCategory::create(['name_fr' => 'Études', 'name_en' => 'Studies', 'is_active' => true]);
    }

    private function payload(array $data = []): array
    {
        return $data + [
            'category_id' => $this->category->id,
            'title_fr' => 'L’examen d’allemand à Rabat',
            'content_fr' => '<p>Bonjour</p>',
            'status' => 'draft',
        ];
    }

    private function store(array $data = [])
    {
        return $this->post(route('backoffice.blog.posts.store'), $this->payload($data) + [
            'image' => UploadedFile::fake()->create('a.png', 10, 'image/png'),
        ]);
    }

    private function makePost(array $data = []): BlogPost
    {
        return BlogPost::create($this->payload($data) + ['slug' => 'mon-article', 'title_en' => '', 'content_en' => '']);
    }

    public function test_slugs_are_cleaned_per_language(): void
    {
        $this->assertSame('l-examen-d-allemand-a-rabat', BlogPost::makeSlug('L’examen d’allemand à Rabat'));
        $this->assertSame('pruefung-fuer-anfaenger', BlogPost::makeSlug('Prüfung für Anfänger', 'de'));
        $this->assertSame('امتحان-اللغة-الألمانية-b1', BlogPost::makeSlug('امتحان اللغة الألمانية: B1؟', 'ar'));
        $this->assertSame('', BlogPost::makeSlug(null));
    }

    public function test_article_can_be_created_in_french_only(): void
    {
        $this->store()->assertSessionHasNoErrors()->assertRedirect(route('backoffice.blog.posts.index'));

        $post = BlogPost::sole();
        $this->assertSame('l-examen-d-allemand-a-rabat', $post->slug);
        $this->assertSame('', $post->title_en);
        $this->assertNull($post->slug_de);
        $this->assertSame('/de/blog/l-examen-d-allemand-a-rabat', $post->pathFor('de'));
    }

    public function test_each_language_keeps_its_own_title_content_and_slug(): void
    {
        $html = '<div class="table-responsive"><table class="table"><tr><th scope="row">B1</th></tr></table></div>';
        $this->store([
            'title_de' => 'Prüfung', 'content_de' => $html, 'slug_de' => 'Prüfung Rabat',
            'title_ar' => 'امتحان', 'content_ar' => '<p>مرحبا</p>', 'slug_ar' => 'امتحان الرباط',
            'slug_en' => 'l-examen-d-allemand-a-rabat',
        ])->assertSessionHasNoErrors();

        $post = BlogPost::sole();
        $this->assertSame($html, $post->content_de);
        $this->assertSame('pruefung-rabat', $post->slug_de);
        $this->assertSame('امتحان-الرباط', $post->slug_ar);
        $this->assertNull($post->slug_en, 'same as French: not stored');
    }

    public function test_slug_of_another_article_is_refused_in_any_language(): void
    {
        $this->makePost(['slug_de' => 'mein-artikel']);

        $this->store(['slug' => 'mein-artikel'])->assertSessionHasErrors('slug');
        $this->store(['slug_en' => 'mon-article'])->assertSessionHasErrors('slug_en');
        $this->assertSame(1, BlogPost::count());
    }

    public function test_same_title_twice_gets_a_numbered_slug(): void
    {
        $this->store();
        $this->store()->assertSessionHasNoErrors();
        $this->assertSame(['l-examen-d-allemand-a-rabat', 'l-examen-d-allemand-a-rabat-2'], BlogPost::orderBy('id')->pluck('slug')->all());
    }

    public function test_slug_always_fits_the_191_character_column(): void
    {
        $this->store(['title_fr' => str_repeat('mot ', 60)])->assertSessionHasNoErrors();
        $this->store(['title_fr' => str_repeat('mot ', 60)])->assertSessionHasNoErrors();
        $this->assertLessThanOrEqual(190, BlogPost::all()->max(fn ($p) => strlen($p->slug)));

        $this->store(['slug_de' => str_repeat('a', 191)])->assertSessionHasErrors('slug_de');
    }

    public function test_main_image_has_alt_caption_and_description_per_language(): void
    {
        $this->store([
            'status' => 'published', 'title_de' => 'Prüfung', 'content_de' => '<p>Hallo</p>',
            'image_alt_fr' => 'Étudiants à Rabat', 'image_caption_fr' => 'Nos étudiants', 'image_description_fr' => 'Photo </script> prise à Rabat',
            'image_alt_ar' => 'طلاب في الرباط',
        ])->assertSessionHasNoErrors();
        $post = BlogPost::sole();

        $form = view('backoffice.blog.posts._form', ['post' => $post, 'categories' => collect(), 'errors' => new \Illuminate\Support\ViewErrorBag])->render();
        $this->assertStringContainsString('value="Étudiants à Rabat"', $form);
        $this->assertStringContainsString('value="طلاب في الرباط"', $form);

        foreach (['fr' => 'Étudiants à Rabat', 'de' => 'Prüfung', 'ar' => 'طلاب في الرباط', 'en' => 'Étudiants à Rabat'] as $locale => $alt) {
            app()->setLocale($locale);
            $this->assertSame($alt, $post->image_alt, $locale);
        }
        app()->setLocale('de');
        $this->assertSame('', $post->displayImageText('caption'), 'no French caption on a translated page');

        // The public header lists the centres.
        \Illuminate\Support\Facades\Schema::create('sites', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
        });
        app()->setLocale('fr');
        $html = view('frontoffice.blog.blog-details', ['post' => $post, 'relatedPosts' => collect(), 'localeUrls' => null])->render();
        $this->assertStringContainsString('alt="Étudiants à Rabat"', $html);
        $this->assertStringContainsString('<p class="blog-image-caption">Nos étudiants</p>', $html);
        $this->assertSame(1, preg_match('#<script type="application/ld\+json">(\{[^<]*"ImageObject"[^<]*)</script>#', $html, $m));
        $this->assertSame('Photo </script> prise à Rabat', json_decode($m[1], true)['description']);

        // Editing without a new image keeps the image and updates its texts.
        $this->put(route('backoffice.blog.posts.update', $post), $this->payload(['image_alt_fr' => 'Nouveau']))->assertSessionHasNoErrors();
        $this->assertSame('Nouveau', $post->fresh()->imageText('alt', 'fr'));
    }

    public function test_online_slug_is_locked_but_an_empty_language_slug_can_be_added(): void
    {
        $post = $this->makePost(['status' => 'published']);
        $url = route('backoffice.blog.posts.update', $post);

        $this->put($url, $this->payload(['status' => 'published', 'slug' => 'autre', 'slug_de' => 'mein-artikel']))->assertSessionHasNoErrors();
        $this->assertSame(['mon-article', 'mein-artikel'], [$post->fresh()->slug, $post->fresh()->slug_de]);

        $this->put($url, $this->payload(['status' => 'published', 'slug_de' => 'anders']))->assertSessionHasNoErrors();
        $this->assertSame('mein-artikel', $post->fresh()->slug_de);
    }

    public function test_draft_slug_can_change(): void
    {
        $post = $this->makePost();
        $this->put(route('backoffice.blog.posts.update', $post), $this->payload(['slug' => 'nouveau']))->assertSessionHasNoErrors();
        $this->assertSame('nouveau', $post->fresh()->slug);
    }

    public function test_preview_is_cleaned_and_right_to_left_in_arabic(): void
    {
        $this->post(route('backoffice.blog.posts.preview'), [
            'locale' => 'ar', 'content' => '<p>مرحبا</p><script>alert(1)</script>',
        ])->assertOk()->assertSee('dir="rtl"', false)->assertSee('مرحبا')->assertDontSee('alert(1)', false);
    }

    public function test_guests_cannot_use_the_preview(): void
    {
        $route = app('router')->getRoutes()->getByName('backoffice.blog.posts.preview');
        $this->assertContains('auth', $route->gatherMiddleware());
        $this->assertContains('permission:blog_posts.create|blog_posts.edit', $route->gatherMiddleware());
    }
}
