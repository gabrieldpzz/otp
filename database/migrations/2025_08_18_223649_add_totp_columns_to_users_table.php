<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'totp_secret')) {
                $table->text('totp_secret')->nullable()->after('otp_verified_at');
            }
            if (!Schema::hasColumn('users', 'totp_enabled_at')) {
                $table->timestamp('totp_enabled_at')->nullable()->after('totp_secret');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'totp_secret')) {
                $table->dropColumn('totp_secret');
            }
            if (Schema::hasColumn('users', 'totp_enabled_at')) {
                $table->dropColumn('totp_enabled_at');
            }
        });
    }
};
