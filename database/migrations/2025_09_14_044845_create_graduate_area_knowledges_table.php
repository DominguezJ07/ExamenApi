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
        Schema::create('graduate_area_knowledges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('graduates_id')->constrained('graduates')->onDelete('cascade');
            $table->foreignId('knowledge_areas_id')->constrained('knowledge_areas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('graduate_area_knowledges');
    }
};
