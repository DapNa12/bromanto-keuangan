<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Budget;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataResetTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_reset_requires_exact_confirmation_text()
    {
        Transaction::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->postJson('/reset-data', [
            'confirm_text' => 'reset',
            'scopes' => ['transactions'],
        ]);

        $response->assertStatus(422);
        $this->assertEquals(1, Transaction::where('user_id', $this->user->id)->count());
    }

    public function test_partial_reset_deletes_transactions_and_zeros_balances_only()
    {
        $account = Account::create([
            'user_id' => $this->user->id,
            'name' => 'BCA',
            'type' => 'bank',
            'balance' => 500000,
        ]);

        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makanan',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        Budget::create([
            'user_id' => $this->user->id,
            'category_id' => $category->id,
            'amount' => 1000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        Transaction::factory()->create([
            'user_id' => $this->user->id,
            'account_id' => $account->id,
        ]);

        $response = $this->actingAs($this->user)->post('/reset-data', [
            'confirm_text' => 'RESET',
            'scopes' => ['transactions', 'zero_balances'],
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertEquals(0, Transaction::where('user_id', $this->user->id)->count());
        $this->assertEquals(0, $account->fresh()->balance);
        $this->assertEquals(1, Budget::where('user_id', $this->user->id)->count());
        $this->assertEquals(1, Category::where('user_id', $this->user->id)->count());
    }

    public function test_full_reset_does_not_affect_other_users()
    {
        $other = User::factory()->create();

        Transaction::factory()->create(['user_id' => $this->user->id]);
        Transaction::factory()->create(['user_id' => $other->id]);

        Account::create(['user_id' => $this->user->id, 'name' => 'Mine', 'type' => 'cash', 'balance' => 100]);
        Account::create(['user_id' => $other->id, 'name' => 'Theirs', 'type' => 'cash', 'balance' => 999]);

        Category::create(['user_id' => $this->user->id, 'name' => 'Cat1', 'type' => 'expense', 'color' => '#fff']);
        Category::create(['user_id' => $other->id, 'name' => 'Cat2', 'type' => 'expense', 'color' => '#000']);

        Budget::create(['user_id' => $this->user->id, 'amount' => 1000, 'period' => 'yearly', 'year' => 2026]);
        Budget::create(['user_id' => $other->id, 'amount' => 2000, 'period' => 'yearly', 'year' => 2026]);

        RecurringTransaction::create([
            'user_id' => $this->user->id,
            'title' => 'Mine',
            'type' => 'expense',
            'amount' => 100,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);
        RecurringTransaction::create([
            'user_id' => $other->id,
            'title' => 'Theirs',
            'type' => 'expense',
            'amount' => 200,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);

        $response = $this->actingAs($this->user)->postJson('/reset-data', [
            'confirm_text' => 'RESET',
            'scopes' => ['transactions', 'budgets', 'recurring', 'accounts', 'categories'],
        ]);

        $response->assertOk()->assertJsonPath('success', true);

        $this->assertEquals(0, Transaction::where('user_id', $this->user->id)->count());
        $this->assertEquals(0, Account::where('user_id', $this->user->id)->count());
        $this->assertEquals(0, Category::where('user_id', $this->user->id)->count());
        $this->assertEquals(0, Budget::where('user_id', $this->user->id)->count());
        $this->assertEquals(0, RecurringTransaction::where('user_id', $this->user->id)->count());

        $this->assertEquals(1, Transaction::where('user_id', $other->id)->count());
        $this->assertEquals(1, Account::where('user_id', $other->id)->count());
        $this->assertEquals(1, Category::where('user_id', $other->id)->count());
        $this->assertEquals(1, Budget::where('user_id', $other->id)->count());
        $this->assertEquals(1, RecurringTransaction::where('user_id', $other->id)->count());
    }
}
