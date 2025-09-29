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
        Schema::create('organization_engagement_areas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id');
            $table->unsignedBigInteger('engagement_area_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('organization_id')->references('id')->on('organizations')->onDelete('cascade');
            $table->foreign('engagement_area_id')->references('id')->on('engagement_areas')->onDelete('cascade');
            
            // Unique constraint to prevent duplicate relationships
            $table->unique(['organization_id', 'engagement_area_id'], 'org_engagement_area_unique');
            
            // Indexes for better performance
            $table->index('organization_id');
            $table->index('engagement_area_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('organization_engagement_areas');
    }
};