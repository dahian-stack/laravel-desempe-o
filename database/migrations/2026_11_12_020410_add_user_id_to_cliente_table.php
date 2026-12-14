<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // La tabla cliente pertenece al esquema legado de MEDIAPRO.
        // En las pruebas SQLite puede no existir.
        if (!Schema::hasTable('cliente')) {
            return;
        }

        if (Schema::hasColumn('cliente', 'user_id')) {
            return;
        }

        Schema::table('cliente', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->unique()
                ->after('ID_Cliente');
        });
    }

    public function down(): void
    {
        if (
            !Schema::hasTable('cliente') ||
            !Schema::hasColumn('cliente', 'user_id')
        ) {
            return;
        }

        Schema::table('cliente', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
