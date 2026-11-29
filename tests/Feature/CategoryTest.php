<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_list_categories()
    {
        Category::create([
            'user_id' => $this->user->id,
            'name' => 'Makanan',
            'type' => 'expense',
            'color' => '#f43f5e',
        ]);

        $response = $this->actingAs($this->user)->getJson('/categories');

        $response->assertOk();
        $response->assertJsonFragment(['name' => 'Makanan']);
    }

    public function test_can_create_category()
    {
        $response = $this->actingAs($this->user)->postJson('/categories', [
            'name' => 'Transport',
            'type' => 'expense',
            'color' => '#f59e0b',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('categories', ['name' => 'Transport']);
    }

    public function test_can_delete_category()
    {
        $category = Category::create([
            'user_id' => $this->user->id,
            'name' => 'Test',
            'type' => 'expense',
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/categories/{$category->id}");

        $response->assertOk();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
