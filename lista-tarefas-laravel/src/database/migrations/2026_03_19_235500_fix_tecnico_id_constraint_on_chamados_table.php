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
        Schema::table('chamados', function (Blueprint $table) {
            // Drop foreign key to users (assuming the name follows convention)
            $table->dropForeign(['tecnico_id']);
            
            // Add foreign key to tecnicos
            $table->foreign('tecnico_id')->references('id')->on('tecnicos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chamados', function (Blueprint $table) {
            $table->dropForeign(['tecnico_id']);
            $table->foreign('tecnico_id')->references('id')->on('users');
        });
    }
};