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
        if (!Schema::hasColumn('press_media', 'link')) {
            Schema::table('press_media', function (Blueprint $table) {
                $table->string('link')->nullable()->after('category_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('press_media', function (Blueprint $table) {
            $table->dropColumn('link');
        });
    }
};
