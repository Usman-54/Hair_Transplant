
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_posts')) {
            return;
        }

        Schema::table('blog_posts', function (Blueprint $table) {
            if (!Schema::hasColumn('blog_posts', 'title')) {
                $table->string('title')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'slug')) {
                $table->string('slug')->nullable()->unique();
            }

            if (!Schema::hasColumn('blog_posts', 'category')) {
                $table->string('category')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'excerpt')) {
                $table->string('excerpt', 500)->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'content')) {
                $table->longText('content')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'cover_image')) {
                $table->string('cover_image')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'author')) {
                $table->string('author')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'seo_title')) {
                $table->string('seo_title')->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'seo_description')) {
                $table->string('seo_description', 500)->nullable();
            }

            if (!Schema::hasColumn('blog_posts', 'is_published')) {
                $table->boolean('is_published')->default(false);
            }

            if (!Schema::hasColumn('blog_posts', 'published_at')) {
                $table->timestamp('published_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Intentionally leave existing blog data and columns untouched.
    }
};
