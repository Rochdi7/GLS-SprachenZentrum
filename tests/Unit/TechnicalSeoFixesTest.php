<?php

namespace Tests\Unit;

use App\Http\Controllers\Frontoffice\GroupController;
use App\Models\Site;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

/**
 * Technical SEO fixes of 2026-12 (docs/seo/gls-technical-seo-fixes-2026-12/).
 * No MySQL: the centre-redirect test uses a throwaway in-memory SQLite connection.
 */
class TechnicalSeoFixesTest extends TestCase
{
    /** Fallback images rendered only when a DB media file is absent (documented as open, not broken live). */
    private const KNOWN_MISSING_FALLBACKS = [
        'assets/images/placeholder.webp',
        'assets/images/placeholder-campus.webp',
        'assets/images/studienkollegs/default-logo.svg',
    ];

    private function frontofficeViews(): array
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views/frontoffice')));
        $out = [resource_path('views/errors/layout.blade.php')];
        foreach ($files as $f) {
            if (str_ends_with($f->getFilename(), '.blade.php')) {
                $out[] = $f->getPathname();
            }
        }

        return $out;
    }

    public function test_frontoffice_views_only_reference_existing_static_assets(): void
    {
        $missing = [];
        foreach ($this->frontofficeViews() as $file) {
            preg_match_all("#asset\(\s*'([^'$]+)'\s*\)#", file_get_contents($file), $m);
            foreach ($m[1] as $path) {
                $path = ltrim(strtok($path, '?'), '/');
                if (! in_array($path, self::KNOWN_MISSING_FALLBACKS, true) && ! is_file(public_path($path))) {
                    $missing[] = $path.' <- '.basename($file);
                }
            }
        }

        $this->assertSame([], $missing, 'Views reference public files that do not exist (404 on the live site).');
    }

    public function test_frontoffice_views_have_no_unlocalized_root_relative_links(): void
    {
        // href="/exams/osd" on a /en page 301-redirected to a language chosen by cookie/Accept-Language.
        $found = [];
        foreach ($this->frontofficeViews() as $file) {
            if (preg_match_all('#href=["\']/[a-zA-Z][^"\']*["\']#', file_get_contents($file), $m)) {
                $found[basename($file)] = $m[0];
            }
        }

        $this->assertSame([], $found);
    }

    public function test_blog_images_collection_is_served_publicly_by_the_media_route(): void
    {
        $routes = file_get_contents(base_path('routes/web.php'));

        $this->assertStringContainsString("'blog_images'", $routes, 'Blog list images (collection blog_images) must not 403 for visitors.');
        $this->assertStringContainsString('is_file($media->getPath())', $routes, 'A missing media file must answer 404, not 500.');
    }

    public function test_legacy_centre_slug_redirects_permanently_and_unknown_slug_404s(): void
    {
        config(['database.connections.seo_test' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
        $previous = config('database.default');
        config(['database.default' => 'seo_test']);
        DB::purge('seo_test');

        try {
            Schema::create('sites', function (Blueprint $t) {
                $t->id();
                $t->string('name')->nullable();
                $t->string('slug');
                $t->string('city')->nullable();
                $t->boolean('is_active')->default(true);
                $t->timestamps();
            });
            Site::query()->insert(['name' => 'Rabat', 'slug' => 'gls-rabat', 'city' => 'Rabat']);

            $response = (new GroupController)->show('rabat');
            $this->assertSame(301, $response->getStatusCode());
            $this->assertStringEndsWith('/sites/gls-rabat', $response->headers->get('Location'));

            foreach (['tanger', 'gls-tanger'] as $slug) {
                try {
                    (new GroupController)->show($slug);
                    $this->fail("/sites/{$slug} must 404");
                } catch (NotFoundHttpException) {
                    $this->addToAssertionCount(1);
                }
            }
        } finally {
            config(['database.default' => $previous]);
            DB::purge('seo_test');
        }
    }

    public function test_html_responses_start_with_the_doctype(): void
    {
        $mw = new \App\Http\Middleware\TrimLeadingHtmlWhitespace;
        $req = \Illuminate\Http\Request::create('/fr');

        $html = $mw->handle($req, fn () => response("\xEF\xBB\xBF\n\n  \n<!doctype html><html></html>", 200, ['Content-Type' => 'text/html; charset=UTF-8']));
        $this->assertSame('<!doctype html><html></html>', $html->getContent());

        $json = $mw->handle($req, fn () => response("\n {\"a\":1}", 200, ['Content-Type' => 'application/json']));
        $this->assertSame("\n {\"a\":1}", $json->getContent(), 'non-HTML responses are left untouched');
    }

    public function test_view_files_have_no_bom_and_success_titles_are_distinct(): void
    {
        foreach (glob(resource_path('views/frontoffice/{,*/}*.blade.php'), GLOB_BRACE) as $file) {
            $this->assertFalse(str_starts_with(file_get_contents($file), "\xEF\xBB\xBF"), "BOM in {$file}");
        }

        foreach (['fr', 'en', 'de', 'ar'] as $locale) {
            $titles = array_map(
                fn ($f) => (require resource_path("lang/{$locale}/templates/{$f}.php"))['messages']['success_title'],
                ['gls-form', 'group-apply-modals', 'consultation-form']
            );
            $this->assertCount(3, array_unique($titles), "duplicate success headings in {$locale}");
        }
    }
}
