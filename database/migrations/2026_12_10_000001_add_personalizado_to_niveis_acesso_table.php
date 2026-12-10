<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Marca os níveis criados pelo administrador na tela de usuários.
     * Níveis personalizados têm menu e acesso definidos só pelas permissões.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('niveis_acesso', 'personalizado')) {
            Schema::table('niveis_acesso', function (Blueprint $table) {
                $table->boolean('personalizado')->default(false)->after('ativo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('niveis_acesso', 'personalizado')) {
            Schema::table('niveis_acesso', function (Blueprint $table) {
                $table->dropColumn('personalizado');
            });
        }
    }
};
