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
        Schema::table('pages', function (Blueprint $table) {
            $table->string('status')->default('published')->after('is_active'); // draft, published
            $table->integer('sort_order')->default(0)->after('status');
            $table->boolean('show_in_nav')->default(true)->after('sort_order');
            $table->string('og_image')->nullable()->after('show_in_nav');
            $table->string('canonical_url')->nullable()->after('og_image');
            $table->string('featured_image')->nullable()->after('canonical_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['status', 'sort_order', 'show_in_nav', 'og_image', 'canonical_url', 'featured_image']);
        });
    }


};
