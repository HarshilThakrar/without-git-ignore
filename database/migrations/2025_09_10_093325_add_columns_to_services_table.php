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
        Schema::table('services', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('image');
            $table->text('short_description')->nullable()->after('description');
            $table->decimal('price', 10, 2)->nullable()->after('short_description');
            $table->string('duration')->nullable()->after('price');
            $table->boolean('is_featured')->default(false)->after('duration');
            $table->boolean('status')->default(true)->after('is_featured');
            $table->integer('sort_order')->default(0)->after('status');
            $table->string('slug')->unique()->after('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'icon',
                'short_description',
                'price',
                'duration',
                'is_featured',
                'status',
                'sort_order',
                'slug'
            ]);
        });
    }
};
