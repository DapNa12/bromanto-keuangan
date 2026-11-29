<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        $categories = [
            ['name' => 'Makanan', 'type' => 'expense', 'color' => '#f43f5e'],
            ['name' => 'Transport', 'type' => 'expense', 'color' => '#f59e0b'],
            ['name' => 'Tagihan', 'type' => 'expense', 'color' => '#8b5cf6'],
            ['name' => 'Belanja', 'type' => 'expense', 'color' => '#ec4899'],
            ['name' => 'Hiburan', 'type' => 'expense', 'color' => '#14b8a6'],
            ['name' => 'Kesehatan', 'type' => 'expense', 'color' => '#f97316'],
            ['name' => 'Gaji', 'type' => 'income', 'color' => '#10b981'],
            ['name' => 'Freelance', 'type' => 'income', 'color' => '#6366f1'],
        ];

        foreach ($categories as $cat) {
            Category::create(array_merge($cat, ['user_id' => $user->id]));
        }

        $accounts = [
            ['name' => 'BCA', 'type' => 'bank', 'balance' => 5000000],
            ['name' => 'Cash', 'type' => 'cash', 'balance' => 500000],
            ['name' => 'GoPay', 'type' => 'e-wallet', 'balance' => 200000],
        ];

        foreach ($accounts as $acc) {
            Account::create(array_merge($acc, ['user_id' => $user->id]));
        }

        Transaction::factory(30)->create([
            'user_id' => $user->id,
        ]);
    }
}
