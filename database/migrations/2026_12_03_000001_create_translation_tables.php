<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('category_translations')) {
            Schema::create('category_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('category_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('slug', 255)->nullable();
                $table->longText('content')->nullable();
                $table->string('title', 255)->nullable();
                $table->text('description')->nullable();
                $table->timestamps();

                $table->unique(['category_id', 'locale']);
                $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO category_translations (category_id, locale, name, slug, content, title, description, created_at, updated_at)
                SELECT id, 'vi', name, slug, content, title, description, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM categories
            ");
        }

        if (!Schema::hasTable('menu_translations')) {
            Schema::create('menu_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('menu_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('slug', 255)->nullable();
                $table->timestamps();

                $table->unique(['menu_id', 'locale']);
                $table->foreign('menu_id')->references('id')->on('menus')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO menu_translations (menu_id, locale, name, slug, created_at, updated_at)
                SELECT id, 'vi', name, slug, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM menus
            ");
        }

        if (!Schema::hasTable('post_translations')) {
            Schema::create('post_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('post_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('slug', 255)->nullable();
                $table->longText('detail')->nullable();
                $table->longText('content')->nullable();
                $table->string('address', 255)->nullable();
                $table->string('unit', 100)->nullable();
                $table->string('title', 255)->nullable();
                $table->text('description')->nullable();
                $table->timestamps();

                $table->unique(['post_id', 'locale']);
                $table->foreign('post_id')->references('id')->on('posts')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO post_translations (post_id, locale, name, slug, detail, content, address, unit, title, description, created_at, updated_at)
                SELECT id, 'vi', name, slug, detail, content, address, unit, title, description, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM posts
            ");
        }

        if (!Schema::hasTable('province_translations')) {
            Schema::create('province_translations', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('province_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('slug', 255)->nullable();
                $table->timestamps();

                $table->unique(['province_id', 'locale']);
                $table->foreign('province_id')->references('id')->on('provinces')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO province_translations (province_id, locale, name, slug, created_at, updated_at)
                SELECT id, 'vi', name, slug, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM provinces
            ");
        }

        if (!Schema::hasTable('section_translations')) {
            Schema::create('section_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('section_id');
                $table->string('locale', 10)->index();
                $table->string('tab', 255)->nullable();
                $table->string('heading', 255)->nullable();
                $table->longText('content')->nullable();
                $table->timestamps();

                $table->unique(['section_id', 'locale']);
                $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO section_translations (section_id, locale, tab, heading, content, created_at, updated_at)
                SELECT id, 'vi', tab, heading, content, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM sections
            ");
        }

        if (!Schema::hasTable('setting_translations')) {
            Schema::create('setting_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('setting_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('address', 255)->nullable();
                $table->string('title', 255)->nullable();
                $table->text('description')->nullable();
                $table->longText('footer')->nullable();
                $table->longText('header')->nullable();
                $table->longText('content_cart')->nullable();
                $table->longText('register')->nullable();
                $table->timestamps();

                $table->unique(['setting_id', 'locale']);
                $table->foreign('setting_id')->references('id')->on('settings')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO setting_translations (setting_id, locale, name, address, title, description, footer, header, content_cart, register, created_at, updated_at)
                SELECT id, 'vi', name, address, title, description, footer, header, content_cart, register, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM settings
            ");
        }

        if (!Schema::hasTable('slider_translations')) {
            Schema::create('slider_translations', function (Blueprint $table) {
                $table->id();
                $table->integer('slider_id');
                $table->string('locale', 10)->index();
                $table->string('name', 255)->nullable();
                $table->string('note', 255)->nullable();
                $table->longText('content')->nullable();
                $table->timestamps();

                $table->unique(['slider_id', 'locale']);
                $table->foreign('slider_id')->references('id')->on('sliders')->onDelete('cascade');
            });

            DB::statement("
                INSERT IGNORE INTO slider_translations (slider_id, locale, name, note, content, created_at, updated_at)
                SELECT id, 'vi', name, note, content, COALESCE(created_at, NOW()), COALESCE(updated_at, NOW())
                FROM sliders
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('slider_translations');
        Schema::dropIfExists('setting_translations');
        Schema::dropIfExists('section_translations');
        Schema::dropIfExists('province_translations');
        Schema::dropIfExists('post_translations');
        Schema::dropIfExists('menu_translations');
        Schema::dropIfExists('category_translations');
    }
};
