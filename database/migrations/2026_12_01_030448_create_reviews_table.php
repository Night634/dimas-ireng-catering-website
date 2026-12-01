<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->string('author_name');
            $table->string('event_context')->nullable(); // Misal: "Syukuran Keluarga • 60 Pax"
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('quote');
            $table->boolean('is_visible')->default(true); // Bisa dimoderasi admin nanti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};