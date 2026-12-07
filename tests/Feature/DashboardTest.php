<?php

use App\Livewire\Dashboard;
use App\Models\Budget;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

it('renders dashboard within 6 queries and excludes transfers and adjustments from monthly summary', function () {
    $user = User::factory()->create();
    $cash = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 1000000, 'color' => '#0f766e',
    ]);
    $bank = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'BCA', 'type' => 'bank', 'opening_balance' => 2000000, 'color' => '#1d4ed8',
    ]);

    $incomeCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'income')->where('is_system', false)->firstOrFail();
    $expenseCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'expense')->where('is_system', false)->firstOrFail();
    $systemCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('is_system', true)->firstOrFail();

    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'income', 'amount' => 500000, 'date' => '2026-12-05',
        'wallet_id' => $bank->id, 'category_id' => $incomeCat->id,
    ]);
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'expense', 'amount' => 150000, 'date' => '2026-12-06',
        'wallet_id' => $cash->id, 'category_id' => $expenseCat->id,
    ]);
    // Transfer & Penyesuaian must NOT be counted in monthly summary
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'transfer', 'amount' => 300000, 'date' => '2026-12-06',
        'wallet_id' => $bank->id, 'to_wallet_id' => $cash->id,
    ]);
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'expense', 'amount' => 50000, 'date' => '2026-12-07',
        'wallet_id' => $cash->id, 'category_id' => $systemCat->id,
    ]);

    Budget::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'category_id' => $expenseCat->id, 'month' => '2026-12', 'amount' => 200000,
    ]);

    $this->actingAs($user);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $component = Livewire::test(Dashboard::class, ['month' => '2026-12']);

    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    expect(count($queries))->toBeLessThanOrEqual(6);

    $component
        ->assertViewHas('totalBalance', 3300000) // 1M + 2M + 500k - 150k - 50k
        ->assertViewHas('monthlyIncome', 500000)
        ->assertViewHas('monthlyExpense', 150000)
        ->assertViewHas('monthlyDiff', 350000);
});

it('allows unverified user to view dashboard with verification banner', function () {
    $unverified = User::factory()->unverified()->create();

    $this->actingAs($unverified)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Email Anda belum diverifikasi');
});
