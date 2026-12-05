<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_dashboard_requires_authentication()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_dashboard_shows_transactions()
    {
        Transaction::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Test Transaction',
            'type' => 'expense',
            'amount' => 50000,
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Test Transaction');
    }

    public function test_can_create_transaction()
    {
        $response = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'New Transaction',
            'type' => 'income',
            'category' => 'Gaji',
            'amount' => 5000000,
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', [
            'title' => 'New Transaction',
            'amount' => 5000000,
        ]);
    }

    public function test_can_update_transaction()
    {
        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->put("/transactions/{$transaction->id}", [
            'title' => 'Updated Title',
            'type' => 'expense',
            'amount' => 75000,
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_can_delete_transaction()
    {
        $transaction = Transaction::factory()->create([
            'user_id' => $this->user->id,
        ]);

        $response = $this->actingAs($this->user)->delete("/transactions/{$transaction->id}");

        $response->assertRedirect();
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }

    public function test_cannot_access_others_transactions()
    {
        $otherUser = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->put("/transactions/{$transaction->id}", [
            'title' => 'Hacked',
            'type' => 'expense',
            'amount' => 1,
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertStatus(404);
    }

    public function test_cannot_delete_others_transactions()
    {
        $otherUser = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->delete("/transactions/{$transaction->id}");

        $response->assertStatus(404);
    }

    public function test_transaction_validation()
    {
        $response = $this->actingAs($this->user)->post('/transactions', [
            'title' => '',
            'type' => 'invalid',
            'amount' => 'not-a-number',
            'transaction_date' => '',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['title', 'type', 'amount', 'transaction_date']);
    }

    public function test_dashboard_escapes_xss_payload_in_category()
    {
        Transaction::factory()->create([
            'user_id' => $this->user->id,
            'type' => 'expense',
            'category' => '</script><script>alert(1)</script>',
            'amount' => 10000,
        ]);

        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertDontSee('</script><script>alert(1)</script>', false);
    }

    public function test_can_create_transaction_with_own_category_id()
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makanan',
            'type' => 'expense',
            'color' => '#10b981',
        ]);

        $response = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Makan Siang',
            'type' => 'expense',
            'category' => 'Makanan',
            'category_id' => $category->id,
            'amount' => 35000,
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'title' => 'Makan Siang',
            'category_id' => $category->id,
        ]);
    }

    public function test_cannot_create_transaction_with_other_users_category_id()
    {
        $other = User::factory()->create();
        $otherCategory = Category::create([
            'user_id' => $other->id,
            'name' => 'Rahasia',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        $response = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Serangan Kategori',
            'type' => 'expense',
            'category_id' => $otherCategory->id,
            'amount' => 50000,
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertSessionHasErrors('category_id');
        $this->assertDatabaseMissing('transactions', [
            'title' => 'Serangan Kategori',
        ]);
    }

    public function test_rejects_excessively_long_transaction_amount()
    {
        $response = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Overflow Test',
            'type' => 'income',
            'amount' => '2000000000000000000000000000000',
            'transaction_date' => '2026-05-20',
        ]);

        $response->assertSessionHasErrors('amount');
        $this->assertDatabaseMissing('transactions', ['title' => 'Overflow Test']);
    }

    public function test_rejects_amount_above_15_digits_and_accepts_max_15_digits()
    {
        $over = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Too Big',
            'type' => 'income',
            'amount' => '1000000000000000',
            'transaction_date' => '2026-05-20',
        ]);
        $over->assertSessionHasErrors('amount');

        $ok = $this->actingAs($this->user)->post('/transactions', [
            'title' => 'Max Valid',
            'type' => 'income',
            'amount' => '999999999999999',
            'transaction_date' => '2026-05-20',
        ]);
        $ok->assertRedirect();
        $ok->assertSessionHasNoErrors();
        $this->assertDatabaseHas('transactions', [
            'user_id' => $this->user->id,
            'title' => 'Max Valid',
            'amount' => 999999999999999,
        ]);
    }

    public function test_dashboard_includes_privacy_hide_toggle_and_overflow_guards()
    {
        $response = $this->actingAs($this->user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('id="privacyToggleBtn"', false);
        $response->assertSee('sensitive-mask', false);
        $response->assertSee('amount-wrap', false);
        $response->assertSee('maxlength="15"', false);
    }
}
