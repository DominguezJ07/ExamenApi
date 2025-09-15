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
        Schema::create('company_graduates', function (Blueprint $table) {
            $table->id();
            $table->String('esactual');
            $table->String('areaEmpresa');
            $table->foreignId('graduates_id')->constrained('graduates')->onDelete('cascade');
            $table->foreignId('companies_id')->constrained('companies')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_graduates');
    }
};
