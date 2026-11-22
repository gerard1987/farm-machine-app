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
        Schema::create('product_boxes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_machine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('order');
            $table->timestamps();

            $table->unique(['farm_machine_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_boxes');
    }
};
