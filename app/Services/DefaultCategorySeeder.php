<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;

class DefaultCategorySeeder
{
    public static function seedForUser(User $user): void
    {
        $now = now();

        $defaults = [
            // Expense
            ['name' => 'Makan', 'type' => 'expense', 'icon' => 'utensils', 'is_system' => false],
            ['name' => 'Transportasi', 'type' => 'expense', 'icon' => 'car', 'is_system' => false],
            ['name' => 'Belanja', 'type' => 'expense', 'icon' => 'shopping-bag', 'is_system' => false],
            ['name' => 'Tagihan', 'type' => 'expense', 'icon' => 'receipt', 'is_system' => false],
            ['name' => 'Hiburan', 'type' => 'expense', 'icon' => 'film', 'is_system' => false],
            ['name' => 'Kesehatan', 'type' => 'expense', 'icon' => 'heart-pulse', 'is_system' => false],
            ['name' => 'Pendidikan', 'type' => 'expense', 'icon' => 'graduation-cap', 'is_system' => false],
            ['name' => 'Lainnya', 'type' => 'expense', 'icon' => 'ellipsis', 'is_system' => false],

            // Income
            ['name' => 'Gaji', 'type' => 'income', 'icon' => 'banknote', 'is_system' => false],
            ['name' => 'Bonus', 'type' => 'income', 'icon' => 'gift', 'is_system' => false],
            ['name' => 'Hasil Usaha', 'type' => 'income', 'icon' => 'store', 'is_system' => false],
            ['name' => 'Lainnya', 'type' => 'income', 'icon' => 'ellipsis', 'is_system' => false],

            // System
            ['name' => 'Penyesuaian', 'type' => 'expense', 'icon' => 'sliders-horizontal', 'is_system' => true],
        ];

        $rows = array_map(fn (array $item) => [
            ...$item,
            'user_id' => $user->id,
            'created_at' => $now,
            'updated_at' => $now,
        ], $defaults);

        Category::withoutGlobalScopes()->insertOrIgnore($rows);
    }
}
