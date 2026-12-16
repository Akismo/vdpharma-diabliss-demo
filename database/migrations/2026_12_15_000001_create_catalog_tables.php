<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('subtitle')->nullable();
            $table->text('short_description');
            $table->longText('description');
            $table->text('usage_notes')->nullable();
            $table->text('composition_summary')->nullable();

            $table->unsignedInteger('net_weight_grams');
            $table->string('packaging_type')->default('pouch');
            $table->string('packaging_label')->nullable();
            $table->unsignedSmallInteger('units_per_pack')->nullable();
            $table->unsignedSmallInteger('unit_weight_grams')->nullable();

            $table->unsignedInteger('price_amount')->nullable();
            $table->char('currency', 3)->default('XOF');
            $table->string('price_status')->default('pending');
            $table->string('availability_status')->default('on_request');

            $table->string('origin')->nullable();
            $table->text('nutrition_source_note')->nullable();
            $table->text('product_warning')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('is_published')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('published_at')->nullable();

            $table->string('model_3d_path')->nullable();
            $table->string('model_3d_status')->default('none');
            $table->boolean('viewer_enabled')->default(false);
            $table->string('model_poster_path')->nullable();

            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
            $table->index('availability_status');
            $table->index('price_status');
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('alt_text');
            $table->string('view_type')->default('front');
            $table->boolean('is_primary')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['product_id', 'sort_order']);
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->text('source_note')->nullable();
            $table->boolean('is_confirmed')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_ingredient', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->unique(['product_id', 'ingredient_id']);
        });

        Schema::create('product_nutrition_facts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('value_per_100')->nullable();
            $table->string('value_per_portion')->nullable();
            $table->string('portion_label')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_nutrition_facts');
        Schema::dropIfExists('product_ingredient');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
