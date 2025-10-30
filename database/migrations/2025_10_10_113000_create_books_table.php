<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sold_by')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->string('edition')->nullable();
            $table->foreignId('publisher_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('language')->nullable();
            $table->string('total_pages')->nullable();
            $table->string('isbn')->nullable();
            $table->string('description')->nullable();
            $table->string('mrp')->nullable();
            $table->string('price');
            $table->enum('condition', ['new', 'old',])->nullable();
            $table->string('sku')->nullable();
            $table->string('quantity');
            $table->string('height')->nullable();
            $table->string('width')->nullable();
            $table->string('weight')->nullable();
             $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
