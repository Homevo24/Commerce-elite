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
            $table->string('shop_name')->default('')->after('name');
            $table->string('phone')->nullable()->after('shop_name');
            $table->text('address')->nullable()->after('phone');
            $table->enum('currency', ['FCFA', 'EUR', 'USD'])->default('FCFA')->after('address');
            $table->decimal('savings_rate', 5, 2)->default(0)->after('currency');
            $table->enum('savings_frequency', ['daily', 'weekly', 'monthly'])->default('daily')->after('savings_rate');
            $table->enum('savings_base', ['profit', 'revenue'])->default('profit')->after('savings_frequency');
            $table->boolean('savings_auto_enabled')->default(true)->after('savings_base');
            $table->decimal('reserve_amount', 10, 2)->default(0)->after('savings_auto_enabled');
            $table->enum('reserve_frequency', ['daily', 'weekly', 'monthly'])->default('daily')->after('reserve_amount');
            $table->decimal('monthly_objective', 10, 2)->nullable()->after('reserve_frequency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'shop_name',
                'phone',
                'address',
                'currency',
                'savings_rate',
                'savings_frequency',
                'savings_base',
                'savings_auto_enabled',
                'reserve_amount',
                'reserve_frequency',
                'monthly_objective',
            ]);
        });
    }
};
