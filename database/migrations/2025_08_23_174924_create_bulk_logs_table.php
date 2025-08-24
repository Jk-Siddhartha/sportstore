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
        Schema::create('bulk_logs', function (Blueprint $table) {
            $table->id(); // Auto increment primary key
            $table->string('section'); // Section name/category
            $table->longText('input'); // JSON data as string (large capacity)
            $table->longText('result'); // JSON data as string (large capacity)
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bulk_logs');
    }
};
