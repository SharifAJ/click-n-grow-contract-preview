<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('path', 255)->unique();
            $table->json('sections')->nullable();
            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('cms_content_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('singular_label', 120);
            $table->string('plural_label', 120);
            $table->json('fields');
            $table->boolean('is_public')->default(false);
            $table->boolean('has_archive')->default(false);
            $table->timestamps();
        });

        Schema::create('cms_content_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_content_type_id')->constrained()->cascadeOnDelete();
            $table->string('title', 180);
            $table->string('slug', 200);
            $table->json('data')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['cms_content_type_id', 'slug']);
            $table->index(['cms_content_type_id', 'is_published', 'sort_order']);
        });

        Schema::create('cms_media_assets', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->string('alt_text', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('cms_menus', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('location', 30)->nullable()->unique();
            $table->timestamps();
        });

        Schema::create('cms_menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cms_menu_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('cms_menu_items')->cascadeOnDelete();
            $table->string('title', 120);
            $table->string('url', 500);
            $table->string('target', 20)->default('_self');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();

            $table->index(['cms_menu_id', 'parent_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_menu_items');
        Schema::dropIfExists('cms_menus');
        Schema::dropIfExists('cms_media_assets');
        Schema::dropIfExists('cms_content_entries');
        Schema::dropIfExists('cms_content_types');
        Schema::dropIfExists('cms_pages');
    }
};
