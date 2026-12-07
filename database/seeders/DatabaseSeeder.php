<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Pengguna Demo',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        if ($user->wallets()->withoutGlobalScopes()->where('user_id', $user->id)->count() === 0) {
            Wallet::withoutGlobalScopes()->insert([
                [
                    'user_id' => $user->id,
                    'name' => 'Tunai',
                    'type' => 'cash',
                    'opening_balance' => 500000,
                    'color' => '#0f766e',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'user_id' => $user->id,
                    'name' => 'BCA',
                    'type' => 'bank',
                    'opening_balance' => 2500000,
                    'color' => '#1d4ed8',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
