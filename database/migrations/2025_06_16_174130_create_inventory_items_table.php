<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['A/V', 'General', 'Power']);
            $table->enum('type', ['Cable', 'Device', 'Accessory']);
            $table->enum('location', ['Box A', 'Box B', 'Box C']);
            $table->integer('amount')->default(1);
            $table->text('description')->nullable();
            $table->string('picture')->nullable();
            $table->json('linked_items')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
