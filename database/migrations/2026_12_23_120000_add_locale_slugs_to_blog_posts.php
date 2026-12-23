<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Optional own slug per language. NULL = that language uses the main (French) `slug`,
// so every existing article keeps exactly the same URLs.
return new class extends Migration
{
    public function up(): void
    {
        foreach (['slug_en' => 'slug', 'slug_de' => 'slug_en', 'slug_ar' => 'slug_de'] as $column => $after) {
            if (! Schema::hasColumn('blog_posts', $column)) {
                Schema::table('blog_posts', function (Blueprint $table) use ($column, $after) {
                    $table->string($column)->nullable()->unique()->after($after);
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['slug_en', 'slug_de', 'slug_ar'] as $column) {
            Schema::table('blog_posts', function (Blueprint $table) use ($column) {
                $table->dropUnique("blog_posts_{$column}_unique");
                $table->dropColumn($column);
            });
        }
    }
};
