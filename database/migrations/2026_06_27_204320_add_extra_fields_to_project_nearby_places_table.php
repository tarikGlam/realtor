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
        Schema::table('project_nearby_places', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('name');
            $table->string('travel_time')->nullable()->after('distance');
            $table->string('website')->nullable()->after('travel_time');
            $table->string('phone')->nullable()->after('website');
            $table->text('map_link')->nullable()->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_nearby_places', function (Blueprint $table) {
            $table->dropColumn(['icon', 'travel_time', 'website', 'phone', 'map_link']);
        });
    }


};
