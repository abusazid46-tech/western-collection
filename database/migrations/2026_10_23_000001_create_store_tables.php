<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users Table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Sessions Table for secure database/file session driver
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // Categories Table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image_url')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Products Table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->nullable();
            $table->string('category')->default('Kurti');
            $table->decimal('price', 10, 2);
            $table->decimal('original_price', 10, 2)->nullable();
            $table->integer('discount_percent')->default(0);
            $table->string('badge')->nullable(); // "Best Seller", "New", "Trending"
            $table->string('image_url');
            $table->text('description')->nullable();
            $table->string('sizes')->default('M, L, XL, XXL');
            $table->boolean('in_stock')->default(true);
            $table->boolean('is_featured')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Hero Slides Table
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->default('NEW SEASON 2026');
            $table->string('title');
            $table->text('subtitle')->nullable();
            $table->string('image_url');
            $table->string('button_text')->default('Explore Collection');
            $table->string('button_url')->default('#collection');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Customer Inquiries / WhatsApp Orders Table
        Schema::create('order_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            $table->text('items_summary')->nullable(); // JSON or text summary
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->string('source')->default('whatsapp'); // "whatsapp" or "cart"
            $table->string('status')->default('New'); // "New", "Contacted", "Confirmed", "Shipped", "Completed"
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Store Settings Table
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('order_inquiries');
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
