<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_create_account()
    {
        $response = $this->actingAs($this->user)->postJson('/accounts', [
            'name' => 'BCA',
            'type' => 'bank',
            'balance' => 5000000,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('accounts', [
            'name' => 'BCA',
            'balance' => 5000000,
        ]);
    }

    public function test_can_list_accounts()
    {
        Account::create([
            'user_id' => $this->user->id,
            'name' => 'Cash',
            'type' => 'cash',
            'balance' => 500000,
        ]);

        $response = $this->actingAs($this->user)->getJson('/accounts');

        $response->assertOk();
        $response->assertJsonFragment(['name' => 'Cash']);
    }

    public function test_can_delete_account()
    {
        $account = Account::create([
            'user_id' => $this->user->id,
            'name' => 'GoPay',
            'type' => 'e-wallet',
            'balance' => 100000,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/accounts/{$account->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('accounts', ['id' => $account->id]);
    }

    public function test_rejects_excessively_long_account_balance()
    {
        $response = $this->actingAs($this->user)->postJson('/accounts', [
            'name' => 'Test Overflow',
            'type' => 'bank',
            'balance' => '2000000000000000000000000000000',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('balance');
    }
}
