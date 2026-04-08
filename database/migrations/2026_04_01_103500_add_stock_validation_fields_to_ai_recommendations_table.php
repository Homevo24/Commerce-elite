<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_recommendations', function (Blueprint $table) {
            $table->decimal('stock_at_validation', 12, 2)->nullable()->after('status');
            $table->dateTime('validated_at')->nullable()->after('stock_at_validation');
        });
    }

    public function down(): void
    {
        Schema::table('ai_recommendations', function (Blueprint $table) {
            $table->dropColumn(['stock_at_validation', 'validated_at']);
        });
    }
};
