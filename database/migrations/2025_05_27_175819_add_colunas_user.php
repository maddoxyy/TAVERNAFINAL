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
        Schema::table('users', function (Blueprint $table) {
            // Verifica se a coluna não existe antes de adicionar
            if (!Schema::hasColumn('users', 'codigo')) {
                $table->text('codigo')->nullable()->default('1001');
            }
            
            if (!Schema::hasColumn('users', 'validado')) {
                $table->text('validado')->nullable()->default('N');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Remove apenas se as colunas existirem
            if (Schema::hasColumn('users', 'codigo')) {
                $table->dropColumn('codigo');
            }
            
            if (Schema::hasColumn('users', 'validado')) {
                $table->dropColumn('validado');
            }
        });
    }
};