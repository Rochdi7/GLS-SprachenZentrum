<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Spatie\ResponseCache\Facades\ResponseCache;
use App\Http\Requests\Backoffice\Blog\StoreBlogPostRequest;
use App\Http\Requests\Backoffice\Blog\UpdateBlogPostRequest;

class BlogPostController extends Controller
{
    public function index()
    {
        $posts = BlogPost::with('category')->latest()->get();
        return view('backoffice.blog.posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = BlogCategory::orderBy('position')->get();

        return view('backoffice.blog.posts.create', compact('categories'));
    }

    public function store(StoreBlogPostRequest $request)
    {
        $post = BlogPost::create($this->attributesFrom($request));

        // Upload main image
        if ($request->hasFile('image')) {
            $post->addMediaFromRequest('image')
                 ->toMediaCollection('blog_images');
        }

        $this->saveImageTexts($request, $post);
        $this->forgetPublicPages($this->publicPaths($post));

        return redirect()
            ->route('backoffice.blog.posts.index')
            ->with('success', 'Article créé avec succès.');
    }

    public function edit(BlogPost $post)
    {
        $categories = BlogCategory::orderBy('position')->get();

        return view('backoffice.blog.posts.edit', compact('post', 'categories'));
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $post)
    {
        $oldPaths = $this->publicPaths($post);

        $post->update($this->attributesFrom($request, $post));

        // Replace image
        if ($request->hasFile('image')) {
            $post->clearMediaCollection('blog_images');

            $post->addMediaFromRequest('image')
                 ->toMediaCollection('blog_images');
        }

        $this->saveImageTexts($request, $post);
        $this->forgetPublicPages([...$oldPaths, ...$this->publicPaths($post)]);

        return redirect()
            ->route('backoffice.blog.posts.index')
            ->with('success', 'Article mis à jour avec succès.');
    }

    public function destroy(BlogPost $post)
    {
        $paths = $this->publicPaths($post);

        $post->clearMediaCollection('blog_images');
        $post->delete();

        $this->forgetPublicPages($paths);

        return redirect()
            ->back()
            ->with('success', 'Article supprimé avec succès.');
    }

    /**
     * Preview of one language, exactly as the public page will clean it (nothing is saved).
     */
    public function preview(Request $request)
    {
        $data = $request->validate([
            'locale'  => 'required|in:fr,en,de,ar',
            'title'   => 'nullable|string|max:255',
            'content' => 'nullable|string',
        ]);

        return response()->view('backoffice.blog.posts.preview', [
            'locale' => $data['locale'],
            'title'  => $data['title'] ?? '',
            'html'   => HtmlSanitizer::richText($data['content'] ?? ''),
        ]);
    }

    private function attributesFrom(StoreBlogPostRequest $request, ?BlogPost $post = null): array
    {
        $attributes = [
            'category_id'  => $request->category_id,
            'reading_time' => $request->reading_time ?? 3,
            'featured'     => $request->boolean('featured'),
            'status'       => $request->status,
        ];

        foreach (BlogPost::SLUG_COLUMNS as $locale => $column) {
            // title_en / content_en are NOT NULL in the database: '' = not translated.
            $empty = in_array($locale, ['fr', 'en'], true) ? '' : null;
            $attributes["title_{$locale}"] = $request->input("title_{$locale}") ?? $empty;
            $attributes["content_{$locale}"] = $request->input("content_{$locale}") ?? $empty;

            if (! $post?->isSlugLocked($column)) {
                $attributes[$column] = $request->input($column);
            }
        }

        // French slug left empty: keep the current one, or make it from the title.
        if (array_key_exists('slug', $attributes) && blank($attributes['slug'])) {
            $attributes['slug'] = $post?->slug
                ?: BlogPost::uniqueSlug(BlogPost::makeSlug($request->title_fr), $post?->id);
        }

        // Same slug as French: nothing to store, the language already falls back to it.
        $mainSlug = $attributes['slug'] ?? $post?->slug;
        foreach (['en', 'de', 'ar'] as $locale) {
            $column = BlogPost::SLUG_COLUMNS[$locale];
            if (array_key_exists($column, $attributes) && $attributes[$column] === $mainSlug) {
                $attributes[$column] = null;
            }
        }

        return $attributes;
    }

    /** Alt, caption and description of the main image, in each language. */
    private function saveImageTexts(StoreBlogPostRequest $request, BlogPost $post): void
    {
        $media = $post->load('media')->getFirstMedia('blog_images');
        if (! $media) {
            return;
        }

        $texts = [];
        foreach (array_keys(BlogPost::SLUG_COLUMNS) as $locale) {
            foreach (BlogPost::IMAGE_TEXTS as $key) {
                $texts[$locale][$key] = trim((string) $request->input("image_{$key}_{$locale}"));
            }
        }

        $media->setCustomProperty('texts', $texts)->save();
    }

    /** @return array<int,string> every public URL path of the article */
    private function publicPaths(BlogPost $post): array
    {
        $slugs = array_filter(array_map(fn ($column) => $post->{$column}, BlogPost::SLUG_COLUMNS));
        $paths = [];
        foreach (array_keys(BlogPost::SLUG_COLUMNS) as $locale) {
            foreach ($slugs as $slug) {
                $paths[] = "/{$locale}/blog/".rawurlencode($slug);
            }
        }

        return $paths;
    }

    /**
     * Public pages are cached for 24 h: drop only the blog list and this article, so a change is
     * visible at once. (Not ResponseCache::clear(): it would empty the whole application cache.)
     */
    private function forgetPublicPages(array $paths): void
    {
        foreach (array_keys(BlogPost::SLUG_COLUMNS) as $locale) {
            $paths[] = "/{$locale}/blog";
        }

        // '' = visitors; logged-in users have their own cached copy.
        foreach (['', (string) auth()->id()] as $suffix) {
            ResponseCache::selectCachedItems()
                ->usingSuffix($suffix)
                ->forUrls(array_values(array_unique($paths)))
                ->forget();
        }
    }
}
