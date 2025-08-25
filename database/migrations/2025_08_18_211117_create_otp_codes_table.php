<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Si NO existe, la creamos completa
        if (!Schema::hasTable('otp_codes')) {
            Schema::create('otp_codes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('code', 6);
                $table->timestamp('expires_at');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamps();
            });
            return;
        }

        // Si SÍ existe, nos aseguramos de que tenga las columnas necesarias
        Schema::table('otp_codes', function (Blueprint $table) {
            if (!Schema::hasColumn('otp_codes', 'user_id')) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            }
            if (!Schema::hasColumn('otp_codes', 'code')) {
                $table->string('code', 6);
            }
            if (!Schema::hasColumn('otp_codes', 'expires_at')) {
                $table->timestamp('expires_at');
            }
            if (!Schema::hasColumn('otp_codes', 'attempts')) {
                $table->unsignedTinyInteger('attempts')->default(0);
            }
        });
    }

    public function down(): void
    {
        // Solo dropea si existe
        if (Schema::hasTable('otp_codes')) {
            Schema::drop('otp_codes');
        }
    }
};
