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
        Schema::create('mensual_downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensual_id')->constrained('mensuales')->cascadeOnDelete();
            $table->string('label');
            $table->string('file')->nullable();       // uploaded file path
            $table->string('url')->nullable();        // external link
            $table->enum('icon', ['pdf', 'doc', 'xls', 'img', 'link', 'zip'])->default('link');
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensual_downloads');
    }
};
