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
        Schema::create('addresses', function (Blueprint $table) {
          $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('full_name', 100); 
            $table->string('contact', 20); 
            $table->string('alt_contact', 20)->nullable(); 
            $table->string('pincode', 10); 
            $table->string('landmark', 100)->nullable(); 
            $table->string('street', 100);
            $table->string('area', 100)->nullable(); 
            $table->string('city', 50);
            $table->string('state', 50);
            $table->string('address_type'); 
            $table->boolean('status')->default(false); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
