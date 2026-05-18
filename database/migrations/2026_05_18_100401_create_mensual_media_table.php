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
        Schema::create('mensual_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mensual_id')->constrained('mensuales')->cascadeOnDelete();
            $table->enum('type', ['photo', 'video']);
            $table->string('file')->nullable();       // stored path for photos
            $table->string('url')->nullable();        // for videos (YouTube/Vimeo/mp4)
            $table->string('caption')->nullable();
            $table->string('title')->nullable();
            $table->unsignedSmallInteger('order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensual_media');
    }
};
