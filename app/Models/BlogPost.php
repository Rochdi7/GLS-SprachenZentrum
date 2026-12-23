<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class BlogPost extends Model implements HasMedia
{
    use InteractsWithMedia;

    /** Slug column of each language. `slug` is the French one and the fallback of the others. */
    public const SLUG_COLUMNS = [
        'fr' => 'slug',
        'en' => 'slug_en',
        'de' => 'slug_de',
        'ar' => 'slug_ar',
    ];

    protected $fillable = [
        'category_id',

        'title_fr',
        'title_en',
        'title_de',
        'title_ar',

        'slug',
        'slug_en',
        'slug_de',
        'slug_ar',

        'content_fr',
        'content_en',
        'content_de',
        'content_ar',

        'reading_time',
        'featured',
        'status',
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title_fr . '-' . uniqid());
            }
        });
    }

    /**
     * Clean a slug (or make one from a title). Arabic letters are kept for the Arabic URL.
     */
    public static function makeSlug(?string $text, string $locale = 'fr'): string
    {
        // "d’allemand" must give "d-allemand", not "dallemand"
        $text = str_replace(["'", '’', '‘', 'ʼ', '`'], ' ', (string) $text);

        if ($locale === 'ar') {
            $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{0640}]/u', '', mb_strtolower($text)); // vowel marks, tatweel

            return trim(preg_replace('/[^\p{Arabic}a-z0-9]+/u', '-', str_replace(['؟', '،', '؛'], ' ', $text)), '-');
        }

        return Str::slug($text, '-', $locale === 'de' ? 'de' : 'en');
    }

    /** Is this slug used by another article, in any language? */
    public static function slugTaken(string $slug, ?int $exceptId = null): bool
    {
        return static::query()
            ->when($exceptId, fn ($q) => $q->whereKeyNot($exceptId))
            ->where(fn ($q) => $q->whereAny(array_values(self::SLUG_COLUMNS), $slug))
            ->exists();
    }

    public static function uniqueSlug(string $slug, ?int $exceptId = null): string
    {
        $slug = $slug !== '' ? rtrim(Str::limit($slug, 180, ''), '-') : 'article';
        $candidate = $slug;
        for ($i = 2; static::slugTaken($candidate, $exceptId); $i++) {
            $candidate = "{$slug}-{$i}";
        }

        return $candidate;
    }

    /**
     * A slug that is already online never changes: it would break backlinks and Google results.
     * An empty language slug can still be filled in (the old URL then redirects to it).
     */
    public function isSlugLocked(string $column): bool
    {
        return $this->exists
            && $this->getOriginal('status') === 'published'
            && filled($this->getOriginal($column));
    }

    public function slugFor(string $locale): string
    {
        $column = self::SLUG_COLUMNS[$locale] ?? 'slug';

        return (string) ($this->{$column} ?: $this->slug);
    }

    /** Slug of the current language: route('blog.show', $post->url_slug) */
    public function getUrlSlugAttribute(): string
    {
        return $this->slugFor(app()->getLocale());
    }

    public function hasOwnLocaleSlug(): bool
    {
        return filled($this->slug_en) || filled($this->slug_de) || filled($this->slug_ar);
    }

    /** Public path of the article in one language, e.g. /de/blog/mein-artikel */
    public function pathFor(string $locale): string
    {
        return "/{$locale}/blog/".rawurlencode($this->slugFor($locale));
    }

    /** Texts of the main image, one set per language (stored on the media itself). */
    public const IMAGE_TEXTS = ['alt', 'caption', 'description'];

    /** Text exactly as saved for one language ('' when empty). */
    public function imageText(string $key, string $locale): string
    {
        return (string) $this->getFirstMedia('blog_images')?->getCustomProperty("texts.{$locale}.{$key}", '');
    }

    /**
     * Text to show on the page. A page that falls back to the French article uses the French text;
     * a translated page never shows a French caption.
     */
    public function displayImageText(string $key): string
    {
        $locale = app()->getLocale();
        $translated = filled($this->{"title_{$locale}"}) && filled($this->{"content_{$locale}"});

        return $this->imageText($key, $locale) ?: ($translated ? '' : $this->imageText($key, 'fr'));
    }

    /** Never empty: the article title is used when no alt text was written. */
    public function getImageAltAttribute(): string
    {
        return $this->displayImageText('alt') ?: (string) $this->title;
    }

    /**
     * MEDIA LIBRARY
     */
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('blog_images')->singleFile();
    }

    /**
     * 🔥 Accessor multilangue pour le titre
     */
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        $field = "title_{$locale}";

        return $this->$field ?: $this->title_fr;
    }

    /**
     * 🔥 Accessor multilangue pour le contenu
     */
    public function getContentAttribute()
    {
        $locale = app()->getLocale();
        $field = "content_{$locale}";

        return $this->$field ?: $this->content_fr;
    }
}
