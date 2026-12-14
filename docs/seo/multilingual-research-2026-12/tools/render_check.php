<?php
// Usage: php render.php <project_root> <locale> <path1,path2,...> <out.json>
// Renders each /<locale><path> through the Laravel HTTP kernel (one locale per process:
// mcamara registers the locale prefix on the first request) and extracts SEO fields.
[$_, $root, $locale, $paths, $out] = $argv;
require $root.'/vendor/autoload.php';
putenv('RESPONSE_CACHE_ENABLED=false'); $_ENV['RESPONSE_CACHE_ENABLED']='false'; $_SERVER['RESPONSE_CACHE_ENABLED']='false';
$app = require $root.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
putenv('RESPONSE_CACHE_ENABLED=false'); $_ENV['RESPONSE_CACHE_ENABLED'] = 'false';
$res = [];
foreach (explode(',', $paths) as $p) {
    $uri = '/'.$locale.($p === '/' ? '' : $p);
    $req = Illuminate\Http\Request::create('https://gls-sprachzentrum.ma'.$uri, 'GET', [], [], [], ['HTTPS' => 'on', 'HTTP_HOST' => 'gls-sprachzentrum.ma']);
    try {
        $r = $kernel->handle($req);
    } catch (Throwable $e) {
        $res[$uri] = ['status' => 'EXC', 'error' => $e->getMessage()];
        continue;
    }
    $html = (string) $r->getContent();
    $d = ['status' => $r->getStatusCode()];
    if (preg_match('#<title>(.*?)</title>#s', $html, $m)) $d['title'] = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5);
    if (preg_match('#<meta name="description" content="([^"]*)"#', $html, $m)) $d['description'] = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5);
    if (preg_match('#<meta name="robots" content="([^"]*)"#', $html, $m)) $d['robots'] = $m[1];
    if (preg_match('#<link rel="canonical" href="([^"]*)"#', $html, $m)) $d['canonical'] = $m[1];
    preg_match_all('#hreflang="([^"]+)"\s+href="([^"]+)"#', $html, $m, PREG_SET_ORDER);
    $d['hreflang'] = array_map(fn ($x) => $x[1], $m);
    preg_match_all('#<h1[^>]*>(.*?)</h1>#s', $html, $m);
    $d['h1'] = array_map(fn ($h) => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('#</span>\s*<span#', '</span> <span', $h)), ENT_QUOTES | ENT_HTML5))), $m[1]);
    preg_match_all('#<h2[^>]*>(.*?)</h2>#s', $html, $m);
    $d['h2'] = array_map(fn ($h) => trim(preg_replace('/\s+/', ' ', strip_tags($h))), $m[1]);
    $d['has_courses_deadlink'] = str_contains($html, 'href="/courses"');
    $d['jsonld'] = substr_count($html, 'application/ld+json');
    preg_match_all('#<img\b[^>]*\balt="\s*"#', $html, $m);
    $d['img_empty_alt'] = count($m[0]);
    $res[$uri] = $d;
    $kernel->terminate($req, $r);
}
file_put_contents($out, json_encode($res, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
echo count($res)." rendered\n";
