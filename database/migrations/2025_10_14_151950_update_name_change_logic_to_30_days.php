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
        // Remover los campos relacionados con empresa de la tabla users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name_changed');
            $table->dropColumn('name_changed_at');
        });

        // Agregar nuevos campos para lógica de 30 días
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_name_change')->nullable()->after('name');
        });

        // Remover campos innecesarios de empresas
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn(['nombre_anterior', 'nombre_changed', 'nombre_changed_at', 'allows_user_name_change']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restaurar campos anteriores en users
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('last_name_change');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('name_changed')->default(false)->after('name');
            $table->timestamp('name_changed_at')->nullable()->after('name_changed');
        });

        // Restaurar campos en empresas
        Schema::table('empresas', function (Blueprint $table) {
            $table->string('nombre_anterior')->nullable()->after('nombre');
            $table->boolean('nombre_changed')->default(false)->after('nombre_anterior');
            $table->timestamp('nombre_changed_at')->nullable()->after('nombre_changed');
            $table->boolean('allows_user_name_change')->default(false)->after('nombre_changed_at');
        });
    }
};
