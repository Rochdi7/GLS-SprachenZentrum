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
}
