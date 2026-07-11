<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('press_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('press_media_categories')->cascadeOnDelete();
            $table->string('image');
            $table->string('title');
            $table->longText('description');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('press_media');
    }
};
