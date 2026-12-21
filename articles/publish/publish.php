<?php
// Publishes the "Goethe, ÖSD ou telc" article. Safe to run twice: it updates the same post.
// Usage, from the Laravel root:  php /path/to/publish.php [draft]
$root = getcwd();
if (! is_file("$root/artisan")) { fwrite(STDERR, "Run this from the Laravel root (the folder with artisan).\n"); exit(1); }
require "$root/vendor/autoload.php";
$app = require "$root/bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$slug  = 'goethe-osd-telc-quel-examen-allemand-maroc';
$image = __DIR__.'/goethe-osd-telc-examen-allemand-maroc.webp';
$html  = file_get_contents(__DIR__.'/content_fr.html');
if (! $html || ! is_file($image)) { fwrite(STDERR, "content_fr.html or the image is missing next to this script.\n"); exit(1); }

$category = App\Models\BlogCategory::where('slug', 'etudes-carriere')->first() ?? App\Models\BlogCategory::where('is_active', 1)->first();
if (! $category) { fwrite(STDERR, "No active blog category found.\n"); exit(1); }

$post = Illuminate\Support\Facades\DB::transaction(function () use ($slug, $html, $category, $argv) {
    return App\Models\BlogPost::updateOrCreate(['slug' => $slug], [
        'category_id'  => $category->id,
        'title_fr'     => "Goethe, ÖSD ou telc : quel examen d’allemand au Maroc ?",
        'title_en'     => '',   // French only: /en stays noindex until translated
        'content_fr'   => $html,
        'content_en'   => '',
        'reading_time' => 7,
        'featured'     => false,
        'status'       => ($argv[1] ?? '') === 'draft' ? 'draft' : 'published',
    ]);
});
$post->addMedia($image)->preservingOriginal()->toMediaCollection('blog_images'); // singleFile: replaces the old one

echo "Post #{$post->id} {$post->status}\n", rtrim(config('app.url'), '/')."/fr/blog/{$slug}\n", $post->getFirstMedia('blog_images')->getPath(), "\n";
