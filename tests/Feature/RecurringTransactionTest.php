<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecurringTransactionTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_create_recurring_transaction()
    {
        $response = $this->actingAs($this->user)->postJson('/recurring-transactions', [
            'title' => 'Gaji Bulanan',
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 10000000,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('recurring_transactions', [
            'title' => 'Gaji Bulanan',
            'amount' => 10000000,
        ]);
    }

    public function test_can_list_recurring_transactions()
    {
        RecurringTransaction::create([
            'user_id' => $this->user->id,
            'title' => 'Sewa Kos',
            'type' => 'expense',
            'amount' => 1500000,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);

        $response = $this->actingAs($this->user)->getJson('/recurring-transactions');

        $response->assertOk();
        $response->assertJsonFragment(['title' => 'Sewa Kos']);
    }

    public function test_processing_recurring_transaction_updates_account_balance_and_category()
    {
        $account = Account::create([
            'user_id' => $this->user->id,
            'name' => 'BCA',
            'type' => 'bank',
            'balance' => 2000000,
        ]);

        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Kos',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        RecurringTransaction::create([
            'user_id' => $this->user->id,
            'account_id' => $account->id,
            'title' => 'Sewa Kos',
            'type' => 'expense',
            'category' => 'Kos',
            'amount' => 1500000,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => now()->toDateString(),
        ]);

        $this->artisan('recurring:process')->assertExitCode(0);

        $this->assertEquals(500000, $account->fresh()->balance);
        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'account_id' => $account->id,
            'category_id' => $category->id,
            'title' => 'Sewa Kos',
            'amount' => 1500000,
        ]);
    }

    public function test_cannot_assign_other_users_account_to_recurring()
    {
        $other = User::factory()->create();
        $otherAccount = Account::create([
            'user_id' => $other->id,
            'name' => 'Other Bank',
            'type' => 'bank',
            'balance' => 1000000,
        ]);

        $response = $this->actingAs($this->user)->postJson('/recurring-transactions', [
            'account_id' => $otherAccount->id,
            'title' => 'Test',
            'type' => 'expense',
            'amount' => 50000,
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);

        $response->assertStatus(422);
    }

    public function test_rejects_excessively_long_recurring_amount()
    {
        $response = $this->actingAs($this->user)->postJson('/recurring-transactions', [
            'title' => 'Overflow Recurring',
            'type' => 'expense',
            'amount' => '2000000000000000000000000000000',
            'frequency' => 'monthly',
            'interval_value' => 1,
            'next_date' => '2026-06-01',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('amount');
    }
}
