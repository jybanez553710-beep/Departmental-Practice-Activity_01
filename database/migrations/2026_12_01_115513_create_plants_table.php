<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            // This creates the foreign key requirement linking to the user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('name');
            $table->string('category'); 
            $table->decimal('unit_price', 8, 2); // Numeric and nonnegative
            $table->text('description')->nullable();
            $table->enum('stock_status', ['in stock', 'out of stock']);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};