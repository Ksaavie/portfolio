<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timeline_items', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // bijv. 'Start', 'UI & UX', 'Nu'
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('period')->nullable(); // bijv. '2024', '2024–2025'
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timeline_items');
    }
};


