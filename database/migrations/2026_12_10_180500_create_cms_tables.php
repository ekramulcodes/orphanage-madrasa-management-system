<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('slug', 150)->unique();
            $table->string('title_bn');
            $table->string('title_en');
            $table->longText('body_bn')->nullable();
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->string('meta_title_bn')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->text('meta_description_bn')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->string('og_image_path')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_system')->default(false);
            $table->timestamps();
        });

        Schema::create('cms_posts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('type', 24)->index(); // notice, news, event
            $table->string('slug', 180)->unique();
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('excerpt_bn')->nullable();
            $table->text('excerpt_en')->nullable();
            $table->longText('body_bn');
            $table->longText('body_en')->nullable();
            $table->longText('body_ar')->nullable();
            $table->string('featured_image_path')->nullable();
            $table->string('attachment_path')->nullable();
            $table->timestamp('event_starts_at')->nullable()->index();
            $table->timestamp('event_ends_at')->nullable();
            $table->string('event_location_bn')->nullable();
            $table->string('event_location_en')->nullable();
            $table->boolean('is_pinned')->default(false)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['type', 'is_published', 'published_at'], 'cms_posts_type_pub_idx');
        });

        Schema::create('cms_sliders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('subtitle_bn')->nullable();
            $table->text('subtitle_en')->nullable();
            $table->string('arabic_ayah')->nullable();
            $table->string('image_path')->nullable();
            $table->string('cta_label_bn', 100)->nullable();
            $table->string('cta_label_en', 100)->nullable();
            $table->string('cta_url')->nullable();
            $table->string('secondary_cta_label_bn', 100)->nullable();
            $table->string('secondary_cta_label_en', 100)->nullable();
            $table->string('secondary_cta_url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cms_menus', function (Blueprint $table): void {
            $table->id();
            $table->string('location', 64)->unique(); // header, footer_quick, footer_support
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('cms_menu_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cms_menu_id')->constrained('cms_menus')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('cms_menu_items')->cascadeOnDelete();
            $table->string('label_bn');
            $table->string('label_en');
            $table->string('url');
            $table->string('module_key', 64)->nullable()->index();
            $table->boolean('open_in_new_tab')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cms_gallery_albums', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('slug', 160)->unique();
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('description_bn')->nullable();
            $table->text('description_en')->nullable();
            $table->string('cover_image_path')->nullable();
            $table->boolean('child_safe_verified')->default(true);
            $table->boolean('is_published')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cms_gallery_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('album_id')->constrained('cms_gallery_albums')->cascadeOnDelete();
            $table->string('media_type', 16)->default('image'); // image, video
            $table->string('path_or_url');
            $table->string('caption_bn')->nullable();
            $table->string('caption_en')->nullable();
            $table->boolean('contains_children_faces')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('cms_downloads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('category', 64)->default('general')->index(); // prospectus, syllabus, audit, form, calendar
            $table->string('title_bn');
            $table->string('title_en');
            $table->text('description_bn')->nullable();
            $table->text('description_en')->nullable();
            $table->string('file_path');
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cms_faqs', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 64)->default('general')->index();
            $table->string('question_bn');
            $table->string('question_en');
            $table->text('answer_bn');
            $table->text('answer_en');
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cms_testimonials', function (Blueprint $table): void {
            $table->id();
            $table->string('author_name_bn');
            $table->string('author_name_en');
            $table->string('author_role_bn')->nullable();
            $table->string('author_role_en')->nullable();
            $table->text('quote_bn');
            $table->text('quote_en');
            $table->unsignedSmallInteger('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('name');
            $table->string('phone', 32)->nullable();
            $table->string('email')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('ip_address', 45)->nullable();
            $table->string('status', 24)->default('new')->index(); // new, read, replied, archived
            $table->text('admin_notes')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        Schema::create('zakat_nisab_rates', function (Blueprint $table): void {
            $table->id();
            // Stored in integer paisa per gram and per bhori (11.664g)
            $table->unsignedBigInteger('gold_price_per_gram_paisa');
            $table->unsignedBigInteger('silver_price_per_gram_paisa');
            $table->decimal('gold_nisab_grams', 8, 3)->default(87.480); // 7.5 tola / bhori
            $table->decimal('silver_nisab_grams', 8, 3)->default(612.360); // 52.5 tola / bhori
            $table->string('default_basis', 16)->default('silver'); // silver or gold
            $table->string('source_note_bn')->nullable();
            $table->string('source_note_en')->nullable();
            $table->timestamp('effective_at')->useCurrent()->index();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_nisab_rates');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('cms_testimonials');
        Schema::dropIfExists('cms_faqs');
        Schema::dropIfExists('cms_downloads');
        Schema::dropIfExists('cms_gallery_items');
        Schema::dropIfExists('cms_gallery_albums');
        Schema::dropIfExists('cms_menu_items');
        Schema::dropIfExists('cms_menus');
        Schema::dropIfExists('cms_sliders');
        Schema::dropIfExists('cms_posts');
        Schema::dropIfExists('cms_pages');
    }
};
