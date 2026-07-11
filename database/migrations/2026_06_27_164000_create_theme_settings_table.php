<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('theme_settings', function (Blueprint $table) {
            $table->id();
            $table->string('active_theme')->default('default');
            $table->string('primary_color')->default('#b78b38');
            $table->string('secondary_color')->default('#111827');
            $table->string('accent_color')->default('#f5f0e8');
            $table->string('font_family')->default('Inter');
            $table->string('header_style')->nullable();
            $table->string('footer_style')->nullable();
            $table->string('button_radius')->default('6px');
            $table->string('map_marker_style')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('theme_settings');
    }
};
