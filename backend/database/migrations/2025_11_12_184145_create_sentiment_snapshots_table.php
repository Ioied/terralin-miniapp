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
        Schema::create('sentiment_snapshots', function (Blueprint $table) {
            $table->id();
            $table->enum('region_type', ['country', 'city', 'district']);
            $table->unsignedBigInteger('region_id');
            $table->json('data'); // Снимок настроений (JSONB in PostgreSQL)
            $table->date('snapshot_date');
            $table->timestamps();
            
            $table->index(['region_type', 'region_id', 'snapshot_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sentiment_snapshots');
    }
};
