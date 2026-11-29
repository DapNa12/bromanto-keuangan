<?php

namespace Database\Factories;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    protected $model = Transaction::class;

    public function definition()
    {
        $types = ['income', 'expense'];
        $type = $this->faker->randomElement($types);
        $categories = ['Makanan', 'Transport', 'Gaji', 'Tagihan', 'Belanja', 'Hiburan', 'Kesehatan', 'Pendidikan'];

        return [
            'user_id' => User::factory(),
            'title' => $type === 'income'
                ? $this->faker->randomElement(['Gaji Bulanan', 'Freelance', 'Bonus', 'Investasi', 'Hadiah'])
                : $this->faker->randomElement(['Belanja Bulanan', 'Makan Siang', 'Bensin', 'Listrik', 'Pulsa', 'Nonton', 'BPJS']),
            'type' => $type,
            'category' => $this->faker->randomElement($categories),
            'amount' => $type === 'income'
                ? $this->faker->numberBetween(100000, 10000000)
                : $this->faker->numberBetween(5000, 2000000),
            'transaction_date' => $this->faker->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
        ];
    }
}
