<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Balance;
use App\Services\BalanceService;
use Tests\TestCase;
use RuntimeException;
use Illuminate\Foundation\Testing\RefreshDatabase;


class BalanceServiceTest extends TestCase {
    use RefreshDatabase;
    public function test_credit_increases_balance(): void
    {
        $user = User::factory()->create();
        Balance::factory()->for($user)->create(['amount' => 100]);

        app(BalanceService::class)->processByLogin($user->login, 'credit', 50, 'test');

        $this->assertDatabaseHas('balances', ['user_id' => $user->id, 'amount' => 150]);
    }

    public function test_debit_fails_when_insufficient_funds(): void
    {
        $user = User::factory()->create();
        Balance::factory()->for($user)->create(['amount' => '10.00']);

        $this->expectException(RuntimeException::class);
        app(BalanceService::class)->processByLogin($user->login, 'debit', 100, 'test');
    }

    public function test_balance_unchanged_after_failed_debit(): void
    {
        $user = User::factory()->create();
        Balance::factory()->for($user)->create(['amount' => '10.00']);

        try {
            app(BalanceService::class)->processByLogin($user->login, 'debit', 100, 'test');
        } catch (RuntimeException) {}

        $this->assertDatabaseHas('balances', ['user_id' => $user->id, 'amount' => '10.00']);
    }
}
