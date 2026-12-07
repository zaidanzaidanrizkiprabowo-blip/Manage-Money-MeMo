<?php

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;

it('calculates wallet balance using opening + income - expense - transfer_out + transfer_in', function () {
    $user = User::factory()->create();
    $cash = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 100000, 'color' => '#0f766e',
    ]);
    $bank = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Bank', 'type' => 'bank', 'opening_balance' => 500000, 'color' => '#1d4ed8',
    ]);

    $incomeCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'income')->where('is_system', false)->first();
    $expenseCat = Category::withoutGlobalScopes()->where('user_id', $user->id)->where('type', 'expense')->where('is_system', false)->first();

    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'income', 'amount' => 250000, 'date' => '2026-12-01',
        'wallet_id' => $cash->id, 'category_id' => $incomeCat->id,
    ]);
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'expense', 'amount' => 50000, 'date' => '2026-12-02',
        'wallet_id' => $cash->id, 'category_id' => $expenseCat->id,
    ]);
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'transfer', 'amount' => 75000, 'date' => '2026-12-03',
        'wallet_id' => $cash->id, 'to_wallet_id' => $bank->id,
    ]);
    Transaction::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'type' => 'transfer', 'amount' => 25000, 'date' => '2026-12-04',
        'wallet_id' => $bank->id, 'to_wallet_id' => $cash->id,
    ]);

    // 100000 + 250000 - 50000 - 75000 + 25000 = 250000
    expect($cash->calculateBalance())->toBe(250000)
        // 500000 + 75000 - 25000 = 550000
        ->and($bank->calculateBalance())->toBe(550000);
});

it('adjusts wallet balance using system Penyesuaian category', function () {
    $user = User::factory()->create();
    $wallet = Wallet::withoutGlobalScopes()->create([
        'user_id' => $user->id, 'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 100000, 'color' => '#0f766e',
    ]);

    $this->actingAs($user)
        ->post(route('wallets.adjust', $wallet), ['actual_balance' => 85000])
        ->assertRedirect(route('wallets.index'));

    $tx = Transaction::withoutGlobalScopes()->where('wallet_id', $wallet->id)->first();

    expect($tx)->not->toBeNull()
        ->and($tx->type)->toBe('expense')
        ->and($tx->amount)->toBe(15000)
        ->and($tx->category->is_system)->toBeTrue()
        ->and($wallet->calculateBalance())->toBe(85000);
});

it('prevents deleting a wallet with transactions and returns 404 for other user wallet', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();
    $walletA = Wallet::withoutGlobalScopes()->create([
        'user_id' => $userA->id, 'name' => 'BCA', 'type' => 'bank', 'opening_balance' => 100000, 'color' => '#1d4ed8',
    ]);
    $expenseCat = Category::withoutGlobalScopes()->where('user_id', $userA->id)->where('type', 'expense')->where('is_system', false)->first();

    Transaction::withoutGlobalScopes()->create([
        'user_id' => $userA->id, 'type' => 'expense', 'amount' => 10000, 'date' => '2026-12-01',
        'wallet_id' => $walletA->id, 'category_id' => $expenseCat->id,
    ]);

    $this->actingAs($userA)
        ->delete(route('wallets.destroy', $walletA))
        ->assertSessionHasErrors('wallet');

    $this->actingAs($userB)
        ->get(route('wallets.edit', $walletA))
        ->assertNotFound();
});

it('blocks unverified user from creating wallet', function () {
    $unverified = User::factory()->unverified()->create();

    $this->actingAs($unverified)
        ->get(route('wallets.index'))
        ->assertOk();

    $this->actingAs($unverified)
        ->post(route('wallets.store'), [
            'name' => 'Tunai', 'type' => 'cash', 'opening_balance' => 0, 'color' => '#0f766e',
        ])
        ->assertRedirect(route('verification.notice'));
});
