<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'gallery_images')) {
                $table->text('gallery_images')->nullable();
            }
            if (!Schema::hasColumn('products', 'fabric')) {
                $table->string('fabric')->nullable()->default('Pure Cotton');
            }
            if (!Schema::hasColumn('products', 'color')) {
                $table->string('color')->nullable()->default('Multicolor');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['gallery_images', 'fabric', 'color']);
        });
    }
};
