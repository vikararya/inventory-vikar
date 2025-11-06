<?php

// database/migrations/2025_01_01_000003_create_product_location_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_location', function (Blueprint $table) {
            $table->id(); // penting agar bisa direfer oleh Mutasi
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('location_id')->constrained()->cascadeOnDelete();
            $table->integer('stok')->default(0);
            $table->timestamps();

            $table->unique(['product_id','location_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_location');
    }
};
