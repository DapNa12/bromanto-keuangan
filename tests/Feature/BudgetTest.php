<?php

namespace Tests\Feature;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_create_budget()
    {
        $response = $this->actingAs($this->user)->postJson('/budgets', [
            'amount' => 5000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('budgets', [
            'user_id' => $this->user->id,
            'amount' => 5000000,
        ]);
    }

    public function test_can_list_budgets()
    {
        Budget::create([
            'user_id' => $this->user->id,
            'amount' => 3000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        $response = $this->actingAs($this->user)->getJson('/budgets?month=5&year=2026');

        $response->assertOk();
        $response->assertJsonFragment(['amount' => 3000000]);
    }

    public function test_can_delete_budget()
    {
        $budget = Budget::create([
            'user_id' => $this->user->id,
            'amount' => 1000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/budgets/{$budget->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('budgets', ['id' => $budget->id]);
    }

    public function test_cannot_assign_other_users_category_to_budget()
    {
        $victim = User::factory()->create();
        $victimCategory = Category::create([
            'user_id' => $victim->id,
            'name' => 'Rahasia',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        $response = $this->actingAs($this->user)->postJson('/budgets', [
            'category_id' => $victimCategory->id,
            'amount' => 1000000,
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('category_id');
    }

    public function test_rejects_excessively_long_budget_amount()
    {
        $response = $this->actingAs($this->user)->postJson('/budgets', [
            'amount' => '2000000000000000000000000000000',
            'period' => 'monthly',
            'month' => 5,
            'year' => 2026,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('amount');
    }
}
