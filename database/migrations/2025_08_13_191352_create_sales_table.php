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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->double('actual_price', 10, 2); // 10 digits total, 2 decimal places
            $table->integer('qty');
            $table->double('sub_total', 10, 2);
            $table->double('taxes', 10, 2);
            $table->string('status')->default('pending');
            $table->timestamps(); // creates created_at and updated_at
            
            // Index for better performance on queries
            $table->index('product_id');
            $table->index('status');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
