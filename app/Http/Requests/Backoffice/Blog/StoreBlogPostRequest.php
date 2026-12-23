<?php

namespace App\Http\Requests\Backoffice\Blog;

use App\Models\BlogPost;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreBlogPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Slugs are cleaned before validation, so the uniqueness check sees the final value. */
    protected function prepareForValidation(): void
    {
        $slugs = [];
        foreach (BlogPost::SLUG_COLUMNS as $locale => $column) {
            $slugs[$column] = BlogPost::makeSlug($this->input($column), $locale) ?: null;
        }

        $this->merge($slugs);
    }

    public function rules(): array
    {
        $rules = [
            // Category
            'category_id' => 'required|exists:blog_categories,id',

            // French is the base language: the other languages fall back to it when empty.
            'title_fr'   => 'required|string|max:255',
            'title_en'   => 'nullable|string|max:255',
            'title_de'   => 'nullable|string|max:255',
            'title_ar'   => 'nullable|string|max:255',

            'content_fr' => 'required|string',
            'content_en' => 'nullable|string',
            'content_de' => 'nullable|string',
            'content_ar' => 'nullable|string',

            // Other fields
            'reading_time' => 'nullable|integer|min:1|max:60',
            'featured'     => 'nullable|boolean',
            'status'       => 'required|in:draft,published',

            'image'        => $this->imageRule(),
        ];

        foreach (array_keys(BlogPost::SLUG_COLUMNS) as $locale) {
            $rules["image_alt_{$locale}"] = 'nullable|string|max:200';
            $rules["image_caption_{$locale}"] = 'nullable|string|max:300';
            $rules["image_description_{$locale}"] = 'nullable|string|max:1000';
        }

        foreach (BlogPost::SLUG_COLUMNS as $column) {
            $rules[$column] = ['nullable', 'string', 'max:190', $this->slugIsFree($column)];
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = [];
        foreach (['fr' => 'français', 'en' => 'anglais', 'de' => 'allemand', 'ar' => 'arabe'] as $locale => $name) {
            $attributes["title_{$locale}"] = "titre ({$name})";
            $attributes["image_alt_{$locale}"] = "texte alternatif de l’image ({$name})";
            $attributes["image_caption_{$locale}"] = "légende de l’image ({$name})";
            $attributes["image_description_{$locale}"] = "description de l’image ({$name})";
            $attributes["content_{$locale}"] = "contenu ({$name})";
            $attributes[BlogPost::SLUG_COLUMNS[$locale]] = "slug ({$name})";
        }

        return $attributes;
    }

    /** Image required on create. */
    protected function imageRule(): string
    {
        return 'required|image|mimes:jpg,jpeg,png,webp|max:4096';
    }

    protected function currentPost(): ?BlogPost
    {
        return null;
    }

    /** A slug must not be used by another article, in any language. */
    private function slugIsFree(string $column): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($column) {
            $current = $this->currentPost();

            // Locked slug of a published article: the submitted value is ignored anyway.
            if ($current?->isSlugLocked($column)) {
                return;
            }

            if (BlogPost::slugTaken((string) $value, $current?->id)) {
                $fail("Le slug « {$value} » est déjà utilisé par un autre article.");
            }
        };
    }
}
