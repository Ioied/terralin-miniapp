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
        Schema::create('region_states', function (Blueprint $table) {
            $table->id();
            $table->enum('region_type', ['country', 'city', 'district']);
            $table->unsignedBigInteger('region_id');
            $table->unsignedBigInteger('parent_id')->nullable(); // Для иерархии
            $table->json('data'); // Параметры региона (политика, экономика, экология, социальная сфера) (JSONB in PostgreSQL)
            $table->integer('version')->default(1);
            $table->timestamps();
            
            $table->index(['region_type', 'region_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('region_states');
    }
};
