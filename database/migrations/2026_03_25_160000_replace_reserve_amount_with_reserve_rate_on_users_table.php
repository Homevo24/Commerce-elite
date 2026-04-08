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
            $table->dropColumn('reserve_amount');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('reserve_rate', 5, 2)->default(0)->after('savings_auto_enabled');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('reserve_rate');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('reserve_amount', 10, 2)->default(0)->after('savings_auto_enabled');
        });
    }
};
