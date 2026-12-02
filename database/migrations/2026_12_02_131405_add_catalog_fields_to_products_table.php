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
        Schema::table('products', function (Blueprint $table) {
            $table->string('category_filter', 60)->nullable()->after('name');
            $table->string('category_label', 120)->nullable()->after('category_filter');
            $table->string('top_badge', 120)->nullable()->after('category_label');
            $table->string('rating', 40)->nullable()->after('top_badge');
            $table->json('attributes')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'category_filter',
                'category_label',
                'top_badge',
                'rating',
                'attributes',
            ]);
        });
    }
};
