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
        Schema::create('region_sentiments', function (Blueprint $table) {
            $table->id();
            $table->enum('region_type', ['country', 'city', 'district']);
            $table->unsignedBigInteger('region_id');
            $table->json('data'); // Анализ: темы обсуждений, настроения, опросы, активность (JSONB in PostgreSQL)
            $table->timestamp('last_analyzed_at')->nullable();
            $table->timestamps();
            
            $table->index(['region_type', 'region_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('region_sentiments');
    }
};
