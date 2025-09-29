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
        Schema::table('resource_files', function (Blueprint $table) {
            // Add resource_id column
            $table->unsignedBigInteger('resource_id')->after('id')->nullable();
            
            // Add foreign key constraint
            $table->foreign('resource_id')->references('id')->on('resources')->onDelete('cascade');
            
            // Add index for better performance
            $table->index('resource_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_files', function (Blueprint $table) {
            // Drop foreign key constraint first
            $table->dropForeign(['resource_id']);
            
            // Drop the column
            $table->dropColumn('resource_id');
        });
    }
};
