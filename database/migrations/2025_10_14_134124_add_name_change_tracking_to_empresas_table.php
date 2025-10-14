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
        Schema::table('empresas', function (Blueprint $table) {
            $table->string('nombre_anterior')->nullable()->after('nombre');
            $table->boolean('nombre_changed')->default(false)->after('nombre_anterior');
            $table->timestamp('nombre_changed_at')->nullable()->after('nombre_changed');
            $table->boolean('allows_user_name_change')->default(false)->after('nombre_changed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            $table->dropColumn(['nombre_anterior', 'nombre_changed', 'nombre_changed_at', 'allows_user_name_change']);
        });
    }
};
