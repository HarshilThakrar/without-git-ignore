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
        Schema::create('kpis', function (Blueprint $table) {
    $table->id();
    $table->unsignedBigInteger('task_id');
    $table->string('title');
    $table->text('description')->nullable();
    $table->integer('target_score'); // e.g., 100
    $table->timestamps();

    $table->foreign('task_id')->references('id')->on('tasks')->onDelete('cascade');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('k_p_is');
    }
};
