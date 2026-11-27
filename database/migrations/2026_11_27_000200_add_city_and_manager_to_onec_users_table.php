<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('onec_users', function (Blueprint $table) {
            // Удаление города или менеджера из справочника не удаляет клиента.
            $table->foreignId('city_id')->nullable()->after('firebase_token')
                ->constrained('cities')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->after('city_id')
                ->constrained('managers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('onec_users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('manager_id');
            $table->dropConstrainedForeignId('city_id');
        });
    }
};
