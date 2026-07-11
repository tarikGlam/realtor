<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('status', ['upcoming', 'ongoing', 'completed'])->default('upcoming');
            $table->string('type')->nullable();
            $table->string('location')->nullable();
            $table->string('address')->nullable();
            $table->string('land_area')->nullable();
            $table->string('elevator')->nullable();
            $table->string('stair')->nullable();
            $table->string('consultant')->nullable();
            $table->string('video')->nullable();
            $table->text('details')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('floor_plan')->nullable();
            $table->string('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
