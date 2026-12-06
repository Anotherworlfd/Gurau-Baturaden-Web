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
            $table->string('category', 30)->index();
            $table->string('name');
            $table->unsignedInteger('price');
            $table->string('unit_label', 30)->default('pax');
            $table->string('capacity', 50)->nullable();
            $table->decimal('rating', 2, 1)->default(4.8);
            $table->string('short_description')->nullable();
            $table->text('description');
            $table->json('includes')->nullable();
            $table->string('image_path');
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
