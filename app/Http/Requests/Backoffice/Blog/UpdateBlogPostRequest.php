<?php

namespace App\Http\Requests\Backoffice\Blog;

use App\Models\BlogPost;

class UpdateBlogPostRequest extends StoreBlogPostRequest
{
    /** Image optional on update: the current one is kept. */
    protected function imageRule(): string
    {
        return 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096';
    }

    protected function currentPost(): ?BlogPost
    {
        return $this->route('post');
    }
}
