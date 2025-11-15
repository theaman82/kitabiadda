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
        Schema::create('book_variants', function (Blueprint $table) {
          $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->enum('condition', ['new', 'old'])->default('new');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->foreignId('sold_by')->constrained(table: 'users')->onDelete('cascade');
            $table->string('sku')->unique();
            $table->decimal('mrp', 10, 2)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_variants');
    }
};
