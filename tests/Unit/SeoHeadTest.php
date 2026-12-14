<?php

namespace Tests\Unit;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Mcamara\LaravelLocalization\LaravelLocalization;
use Tests\TestCase;

/**
 * frontoffice/partials/seo-head.blade.php: canonical + hreflang rules (no DB).
 *
 * - Every supported locale is an hreflang alternate by default.
 * - A view can restrict the alternates with @section('seo_locales', 'fr,en')
 *   (blog posts exist in FR/EN only; DE/AR would show the French text).
 * - ?page=1 canonicalises to the list itself; ?page=N (N>1) is kept; other query strings are dropped.
 */
class SeoHeadTest extends TestCase
{
    private function renderHead(string $url, string $locale, string $before = ''): string
    {
        $request = Request::create($url);
        $this->app->instance('request', $request);
        // The package keeps the request it was built with: rebuild it for this URL.
        $this->app->forgetInstance(LaravelLocalization::class);
        \Mcamara\LaravelLocalization\Facades\LaravelLocalization::clearResolvedInstances();
        app()->setLocale($locale);
        \Mcamara\LaravelLocalization\Facades\LaravelLocalization::setLocale($locale);

        return Blade::render($before."@include('frontoffice.partials.seo-head')");
    }

    private function alternates(string $html): array
    {
        preg_match_all('#hreflang="([^"]+)"\s+href="([^"]+)"#', $html, $m, PREG_SET_ORDER);

        return array_column($m, 2, 1);
    }

    public function test_all_locales_are_alternates_by_default(): void
    {
        $html = $this->renderHead('https://gls-sprachzentrum.ma/fr/exams/osd', 'fr');

        $this->assertSame(['fr', 'en', 'de', 'ar', 'x-default'], array_keys($this->alternates($html)));
        $this->assertStringContainsString('<link rel="canonical" href="https://gls-sprachzentrum.ma/fr/exams/osd">', $html);
    }

    public function test_view_can_limit_alternates_to_existing_translations(): void
    {
        $html = $this->renderHead(
            'https://gls-sprachzentrum.ma/fr/blog/some-post',
            'fr',
            "@section('seo_locales', 'fr,en')"
        );

        $alternates = $this->alternates($html);
        $this->assertSame(['fr', 'en', 'x-default'], array_keys($alternates));
        $this->assertSame('https://gls-sprachzentrum.ma/fr/blog/some-post', $alternates['x-default']);
        $this->assertStringContainsString('og:locale:alternate" content="en_US"', $html);
        $this->assertStringNotContainsString('og:locale:alternate" content="de_DE"', $html);
        $this->assertStringNotContainsString('og:locale:alternate" content="ar_MA"', $html);
    }

    public function test_page_one_canonicalises_to_the_list_and_other_pages_are_kept(): void
    {
        $first = $this->renderHead('https://gls-sprachzentrum.ma/en/studienkollegs?page=1&utm_source=x', 'en');
        $this->assertStringContainsString('<link rel="canonical" href="https://gls-sprachzentrum.ma/en/studienkollegs">', $first);

        $second = $this->renderHead('https://gls-sprachzentrum.ma/en/studienkollegs?page=2&ref=y', 'en');
        $this->assertStringContainsString('<link rel="canonical" href="https://gls-sprachzentrum.ma/en/studienkollegs?page=2">', $second);
    }
}
