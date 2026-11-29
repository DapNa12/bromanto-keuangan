<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetSpentTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_spent_counts_transactions_with_matching_category_id()
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makanan',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        $budget = Budget::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'amount' => 1000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        Transaction::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Makan Siang',
            'type' => 'expense',
            'category' => 'Makanan',
            'amount' => 250000,
            'transaction_date' => '2026-05-10',
        ]);

        Transaction::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Makan Malam',
            'type' => 'expense',
            'category' => 'Makanan',
            'amount' => 150000,
            'transaction_date' => '2026-05-15',
        ]);

        $this->assertEquals(400000, $budget->fresh()->spent);
        $this->assertEquals(40.0, $budget->fresh()->percentage);
    }

    public function test_spent_ignores_income_and_other_categories()
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Transport',
            'type' => 'expense',
            'color' => '#f59e0b',
        ]);
        $other = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Belanja',
            'type' => 'expense',
            'color' => '#ec4899',
        ]);

        $budget = Budget::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'amount' => 500000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        Transaction::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Bensin',
            'type' => 'expense',
            'category' => 'Transport',
            'amount' => 100000,
            'transaction_date' => '2026-05-05',
        ]);

        Transaction::create([
            'user_id' => $this->user->id,
            'category_id' => $other->id,
            'title' => 'Baju',
            'type' => 'expense',
            'category' => 'Belanja',
            'amount' => 999999,
            'transaction_date' => '2026-05-06',
        ]);

        Transaction::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'title' => 'Gaji',
            'type' => 'income',
            'category' => 'Transport',
            'amount' => 5000000,
            'transaction_date' => '2026-05-07',
        ]);

        $this->assertEquals(100000, $budget->fresh()->spent);
    }
}
