<?php
// Publishes the "Goethe, ÖSD ou telc" article in FR / EN / DE / AR. Safe to run again: it updates the same post.
// Usage, from the Laravel root:  php articles/publish/publish.php [draft] [--image]
//   draft    publish as draft instead of published
//   --image  replace the main image too (by default the existing image is kept, so its URL does not change)
// Needs the migration 2026_12_21_120000_add_de_ar_to_blog_posts_and_categories (php artisan migrate --force).
$root = getcwd();
if (! is_file("$root/artisan")) { fwrite(STDERR, "Run this from the Laravel root (the folder with artisan).\n"); exit(1); }
require "$root/vendor/autoload.php";
$app = require "$root/bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$args  = array_slice($argv, 1);
$slug  = 'goethe-osd-telc-quel-examen-allemand-maroc';
$image = __DIR__.'/goethe-osd-telc-examen-allemand-maroc.webp';

if (! Schema::hasColumn('blog_posts', 'content_de') || ! Schema::hasColumn('blog_posts', 'content_ar')) {
    fwrite(STDERR, "DE/AR columns missing: run  php artisan migrate --force  first.\n"); exit(1);
}

$titles = [
    'fr' => 'Goethe, ÖSD ou telc : quel examen d’allemand au Maroc ?',
    'en' => 'Goethe, ÖSD or telc: which German exam in Morocco?',
    'de' => 'Goethe, ÖSD oder telc: Welche Deutschprüfung in Marokko?',
    'ar' => 'Goethe أو ÖSD أو telc: أي امتحان للغة الألمانية تختار في المغرب؟',
];
$content = [];
foreach (array_keys($titles) as $l) {
    $content[$l] = @file_get_contents(__DIR__."/content_{$l}.html");
    if (! $content[$l]) { fwrite(STDERR, "content_{$l}.html is missing next to this script.\n"); exit(1); }
}
if (! is_file($image)) { fwrite(STDERR, "The image is missing next to this script.\n"); exit(1); }

$category = App\Models\BlogCategory::where('slug', 'etudes-carriere')->first() ?? App\Models\BlogCategory::where('is_active', 1)->first();
if (! $category) { fwrite(STDERR, "No active blog category found.\n"); exit(1); }

// Category name in DE / AR, only where still empty (never overwrites a name set in the backoffice).
if ($category->slug === 'etudes-carriere') {
    $names = ['name_de' => 'Studium & Karriere', 'name_ar' => 'الدراسة والمسار المهني'];
    foreach ($names as $col => $value) {
        if (Schema::hasColumn('blog_categories', $col) && blank($category->{$col})) {
            $category->{$col} = $value;
        }
    }
    $category->save();
}

$post = DB::transaction(function () use ($slug, $titles, $content, $category, $args) {
    return App\Models\BlogPost::updateOrCreate(['slug' => $slug], [
        'category_id'  => $category->id,
        'title_fr'     => $titles['fr'],
        'title_en'     => $titles['en'],
        'title_de'     => $titles['de'],
        'title_ar'     => $titles['ar'],
        'content_fr'   => $content['fr'],
        'content_en'   => $content['en'],
        'content_de'   => $content['de'],
        'content_ar'   => $content['ar'],
        'reading_time' => 7,
        'featured'     => false,
        'status'       => in_array('draft', $args, true) ? 'draft' : 'published',
    ]);
});

if (! $post->getFirstMedia('blog_images') || in_array('--image', $args, true)) {
    $post->addMedia($image)->preservingOriginal()->toMediaCollection('blog_images'); // singleFile: replaces the old one
}

$post->load('media'); // refresh after a possible addMedia
$base = rtrim(config('app.url'), '/');
echo "Post #{$post->id} {$post->status}\n";
foreach (array_keys($titles) as $l) {
    echo "{$base}/{$l}/blog/{$slug}\n";
}
echo 'Image: ', $post->getFirstMedia('blog_images')->getPath(), "\n";
