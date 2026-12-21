<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Blog in 4 languages: posts and categories get optional German + Arabic columns.
// Empty = not translated: the page falls back to French and stays noindex for that locale.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('blog_posts', 'title_de')) {
                $table->string('title_de')->nullable()->after('title_en');
            }
            if (! Schema::hasColumn('blog_posts', 'title_ar')) {
                $table->string('title_ar')->nullable()->after('title_de');
            }
            if (! Schema::hasColumn('blog_posts', 'content_de')) {
                $table->longText('content_de')->nullable()->after('content_en');
            }
            if (! Schema::hasColumn('blog_posts', 'content_ar')) {
                $table->longText('content_ar')->nullable()->after('content_de');
            }
        });

        Schema::table('blog_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('blog_categories', 'name_de')) {
                $table->string('name_de', 150)->nullable()->after('name_en');
            }
            if (! Schema::hasColumn('blog_categories', 'name_ar')) {
                $table->string('name_ar', 150)->nullable()->after('name_de');
            }
        });
    }

    public function down(): void
    {
        Schema::table('blog_posts', function (Blueprint $table) {
            $table->dropColumn(['title_de', 'title_ar', 'content_de', 'content_ar']);
        });
        Schema::table('blog_categories', function (Blueprint $table) {
            $table->dropColumn(['name_de', 'name_ar']);
        });
    }
};
