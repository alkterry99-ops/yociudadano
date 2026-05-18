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
        Schema::create('mensual_charts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensual_id')->constrained('mensuales')->cascadeOnDelete();
            $table->string('title');
            $table->enum('chart_type', ['bar', 'line', 'pie', 'doughnut'])->default('bar');
            $table->json('labels');       // ["Ene","Feb","Mar"]
            $table->json('datasets');     // [{"label":"Serie","values":[1,2,3],"color":"#E85D04"}]
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensual_charts');
    }
};
