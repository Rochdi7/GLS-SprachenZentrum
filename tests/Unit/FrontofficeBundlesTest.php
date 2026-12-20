<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * The frontoffice CSS/JS bundles are committed build output. These tests fail when a source
 * file was edited without re-running: php scripts/build-frontoffice-bundles.php
 */
class FrontofficeBundlesTest extends TestCase
{
    private string $root;

    protected function setUp(): void
    {
        $this->root = dirname(__DIR__, 2);
        require_once $this->root.'/scripts/build-frontoffice-bundles.php';
    }

    public function test_committed_bundles_match_their_sources(): void
    {
        foreach (gls_frontoffice_build_bundles($this->root.'/public') as $bundle => $expected) {
            $path = $this->root.'/public/'.$bundle;
            $this->assertFileExists($path, "Missing bundle {$bundle}: run php scripts/build-frontoffice-bundles.php");
            $this->assertSame(
                $expected,
                str_replace("\r\n", "\n", file_get_contents($path)),
                "{$bundle} is out of date: run php scripts/build-frontoffice-bundles.php and commit the result"
            );
        }
    }

    public function test_bundled_files_are_not_also_loaded_one_by_one(): void
    {
        $views = '';
        foreach (glob($this->root.'/resources/views/frontoffice/{,*/,*/*/}*.blade.php', GLOB_BRACE) as $file) {
            // ignore Blade comments, which may mention file names
            $views .= preg_replace('/\{\{--.*?--\}\}/s', '', file_get_contents($file));
        }

        foreach (gls_frontoffice_bundle_definitions() as $bundle => $def) {
            foreach ($def['sources'] as $source) {
                if ($source === 'assets/css/frontoffice/style.bundle.css') {
                    continue; // source of site.bundle.css; no view references it any more either
                }
                $this->assertStringNotContainsString(
                    "asset('{$source}')",
                    $views,
                    "{$source} is inside {$bundle}; loading it separately would run/apply it twice"
                );
            }
        }
    }

    public function test_social_whatsapp_links_use_the_international_number(): void
    {
        foreach (glob($this->root.'/resources/views/frontoffice/{,*/,*/*/}*.blade.php', GLOB_BRACE) as $file) {
            $this->assertStringNotContainsString('phone=0', file_get_contents($file), "local-format WhatsApp number in {$file}");
        }
    }
}
