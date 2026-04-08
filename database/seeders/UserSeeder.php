<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'gael@commerceelite.bj'],
            [
                'name' => 'Gaël Léger',
                'shop_name' => 'Boutique Test Cotonou',
                'phone' => '+22997000000',
                'address' => 'Cotonou, Benin',
                'password' => Hash::make('password'),
                'currency' => 'FCFA',
                'savings_rate' => 15,
                'savings_frequency' => 'daily',
                'savings_base' => 'profit',
                'savings_auto_enabled' => true,
                'reserve_rate' => 5,
                'reserve_frequency' => 'daily',
            ]
        );
    }
}
