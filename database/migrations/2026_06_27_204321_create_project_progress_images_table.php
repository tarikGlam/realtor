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
        Schema::create('project_progress_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_progress_update_id')->constrained()->cascadeOnDelete();
            $table->string('image');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->nullable()->default(0);
            $table->timestamps();
        });
        
        // Also check if progress_percentage needs to be added to project_progress_updates table
        Schema::table('project_progress_updates', function (Blueprint $table) {
            if (!Schema::hasColumn('project_progress_updates', 'progress_percentage')) {
                $table->integer('progress_percentage')->nullable()->after('date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_progress_updates', function (Blueprint $table) {
            if (Schema::hasColumn('project_progress_updates', 'progress_percentage')) {
                $table->dropColumn('progress_percentage');
            }
        });
        Schema::dropIfExists('project_progress_images');
    }


};
