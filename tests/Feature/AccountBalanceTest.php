<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountBalanceTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function account(int $balance = 1000000): Account
    {
        return Account::create([
            'user_id' => $this->user->id,
            'name' => 'BCA',
            'type' => 'bank',
            'balance' => $balance,
        ]);
    }

    public function test_income_increases_account_balance()
    {
        $account = $this->account(1000000);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Gaji',
            'type' => 'income',
            'amount' => 500000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ])->assertRedirect();

        $this->assertEquals(1500000, $account->fresh()->balance);
    }

    public function test_expense_decreases_account_balance()
    {
        $account = $this->account(1000000);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 250000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ])->assertRedirect();

        $this->assertEquals(750000, $account->fresh()->balance);
    }

    public function test_account_id_is_persisted()
    {
        $account = $this->account();

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Gaji',
            'type' => 'income',
            'amount' => 100000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ]);

        $this->assertDatabaseHas('transactions', [
            'title' => 'Gaji',
            'account_id' => $account->id,
        ]);
    }

    public function test_deleting_transaction_reverses_balance()
    {
        $account = $this->account(1000000);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 250000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ]);
        $this->assertEquals(750000, $account->fresh()->balance);

        $transaction = Transaction::where('user_id', $this->user->id)->firstOrFail();

        $this->actingAs($this->user)->delete("/transactions/{$transaction->id}")
            ->assertRedirect();

        $this->assertEquals(1000000, $account->fresh()->balance);
    }

    public function test_updating_transaction_amount_adjusts_balance_correctly()
    {
        $account = $this->account(1000000);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 200000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ]);
        $this->assertEquals(800000, $account->fresh()->balance);

        $transaction = Transaction::where('user_id', $this->user->id)->firstOrFail();

        $this->actingAs($this->user)->put("/transactions/{$transaction->id}", [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 300000,
            'transaction_date' => '2026-05-20',
            'account_id' => $account->id,
        ])->assertRedirect();

        $this->assertEquals(700000, $account->fresh()->balance);
    }

    public function test_moving_transaction_to_another_account_adjusts_both()
    {
        $from = $this->account(1000000);
        $to = $this->account(500000);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 200000,
            'transaction_date' => '2026-05-20',
            'account_id' => $from->id,
        ]);
        $this->assertEquals(800000, $from->fresh()->balance);

        $transaction = Transaction::where('user_id', $this->user->id)->firstOrFail();

        $this->actingAs($this->user)->put("/transactions/{$transaction->id}", [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 200000,
            'transaction_date' => '2026-05-20',
            'account_id' => $to->id,
        ])->assertRedirect();

        $this->assertEquals(1000000, $from->fresh()->balance);
        $this->assertEquals(300000, $to->fresh()->balance);
    }

    public function test_category_id_is_resolved_from_category_name()
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makanan',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Makan Siang',
            'type' => 'expense',
            'category' => 'Makanan',
            'amount' => 50000,
            'transaction_date' => '2026-05-20',
        ]);

        $this->assertDatabaseHas('transactions', [
            'title' => 'Makan Siang',
            'category_id' => $category->id,
        ]);
    }

    public function test_cannot_use_other_users_account_when_creating_transaction()
    {
        $victim = User::factory()->create();
        $victimAccount = Account::create([
            'user_id' => $victim->id,
            'name' => 'Victim Bank',
            'type' => 'bank',
            'balance' => 1000000,
        ]);

        $response = $this->actingAs($this->user)->postJson('/transactions', [
            'title' => 'Serangan',
            'type' => 'income',
            'amount' => 500000,
            'transaction_date' => '2026-05-20',
            'account_id' => $victimAccount->id,
        ]);

        $response->assertStatus(422);
        $this->assertEquals(1000000, $victimAccount->fresh()->balance);
        $this->assertDatabaseMissing('transactions', ['title' => 'Serangan']);
    }

    public function test_cannot_move_transaction_to_other_users_account()
    {
        $ownAccount = $this->account(1000000);
        $victim = User::factory()->create();
        $victimAccount = Account::create([
            'user_id' => $victim->id,
            'name' => 'Victim Bank',
            'type' => 'bank',
            'balance' => 1000000,
        ]);

        $transaction = Transaction::create([
            'user_id' => $this->user->id,
            'account_id' => $ownAccount->id,
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 100000,
            'transaction_date' => '2026-05-20',
        ]);

        $response = $this->actingAs($this->user)->putJson("/transactions/{$transaction->id}", [
            'title' => 'Belanja',
            'type' => 'expense',
            'amount' => 100000,
            'transaction_date' => '2026-05-20',
            'account_id' => $victimAccount->id,
        ]);

        $response->assertStatus(422);
        $this->assertEquals(1000000, $victimAccount->fresh()->balance);
        $this->assertEquals($ownAccount->id, $transaction->fresh()->account_id);
    }
}
