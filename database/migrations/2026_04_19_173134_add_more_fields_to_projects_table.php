<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'building_height')) {
                $table->string('building_height')->nullable()->after('land_area');
            }
            if (!Schema::hasColumn('projects', 'number_of_units')) {
                $table->string('number_of_units')->nullable()->after('building_height');
            }
            if (!Schema::hasColumn('projects', 'unit_per_floor')) {
                $table->string('unit_per_floor')->nullable()->after('number_of_units');
            }
            if (!Schema::hasColumn('projects', 'bedroom_option')) {
                $table->string('bedroom_option')->nullable()->after('unit_per_floor');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'building_height',
                'number_of_units',
                'unit_per_floor',
                'bedroom_option'
            ]);
        });
    }
};
