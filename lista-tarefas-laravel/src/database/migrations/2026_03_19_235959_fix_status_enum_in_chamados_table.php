<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alterar enum status
        // DB::statement funciona para MySQL/MariaDB
        DB::statement("ALTER TABLE chamados MODIFY COLUMN status ENUM('aberto', 'em_atendimento', 'resolvido', 'fechado') NOT NULL DEFAULT 'aberto'");
        
        // Atualizar dados existentes se houver
        DB::table('chamados')->where('status', 'em_progresso')->update(['status' => 'em_atendimento']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         DB::statement("ALTER TABLE chamados MODIFY COLUMN status ENUM('aberto', 'em_progresso', 'resolvido', 'fechado') NOT NULL DEFAULT 'aberto'");
         
         DB::table('chamados')->where('status', 'em_atendimento')->update(['status' => 'em_progresso']);
    }
};