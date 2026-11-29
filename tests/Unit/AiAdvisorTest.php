<?php

namespace Tests\Unit;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class AiAdvisorTest extends TestCase
{
    use RefreshDatabase;

    public function test_fallback_analysis_without_api_key()
    {
        $user = User::factory()->create();

        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 10000000,
        ]);

        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'expense',
            'amount' => 5000000,
        ]);

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertJsonStructure(['success', 'response']);
        $this->assertStringContainsString('FINANCIAL HEALTH SCORE', $response->json('response'));
    }

    public function test_ai_advisor_no_transactions()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertJsonStructure(['success', 'response']);
    }

    public function test_api_error_does_not_leak_internal_details()
    {
        Config::set('services.gemini.key', 'test-key');

        Log::spy();

        Http::fake([
            '*' => Http::response([
                'error' => ['message' => 'SECRET-INTERNAL-DETAIL'],
            ], 500),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertDontSee('SECRET-INTERNAL-DETAIL');
        $this->assertStringContainsString('analisis fallback', $response->json('response'));

        Log::shouldHaveReceived('warning');
    }

    public function test_connection_exception_does_not_leak_internal_details()
    {
        Config::set('services.gemini.key', 'test-key');

        Log::spy();

        Http::fake(function () {
            throw new ConnectionException('SECRET-CONNECTION-MSG');
        });

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertDontSee('SECRET-CONNECTION-MSG');
        $this->assertStringContainsString('Gagal menghubungi layanan AI', $response->json('response'));
        $this->assertStringContainsString('FINANCIAL HEALTH SCORE', $response->json('response'));

        Log::shouldHaveReceived('error');
    }

    public function test_local_mode_returns_rich_metrics_and_mom_trend()
    {
        $user = User::factory()->create();

        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'income',
            'amount' => 10000000,
            'transaction_date' => now()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'expense',
            'category' => 'Makanan',
            'amount' => 1000000,
            'transaction_date' => now()->subMonthNoOverflow()->startOfMonth()->toDateString(),
        ]);

        Transaction::factory()->create([
            'user_id' => $user->id,
            'type' => 'expense',
            'category' => 'Makanan',
            'amount' => 800000,
            'transaction_date' => now()->startOfMonth()->toDateString(),
        ]);

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertJsonPath('mode', 'local');
        $response->assertJsonPath('metrics.expense_change_pct', -20);
        $response->assertJsonPath('metrics.top_category.name', 'Makanan');
        $this->assertGreaterThan(0, $response->json('metrics.health_score'));
    }

    public function test_gemini_mode_returns_ai_response_when_key_is_set()
    {
        Config::set('services.gemini.key', 'valid-test-key');
        Config::set('services.gemini.model', 'gemini-2.5-flash');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => '📊 **FINANCIAL HEALTH SCORE: 85/100** — Mantap!'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/ai-advisor');

        $response->assertOk();
        $response->assertJsonPath('mode', 'gemini');
        $response->assertJsonPath('model', 'gemini-2.5-flash');
        $this->assertStringContainsString('Mantap!', $response->json('response'));
    }
}
